package main

import (
	"bytes"
	"encoding/json"
	"fmt"
	"io"
	"log"
	"net/http"
	"os"
	"strconv"
	"strings"
	"time"
)

type PendingResponse struct {
	Success  bool             `json:"success"`
	Messages []OutboxMessage  `json:"messages"`
}

type OutboxMessage struct {
	ID      int64  `json:"id"`
	Phone   string `json:"phone"`
	Message string `json:"message"`
	Type    string `json:"type"`
}

type AckRequest struct {
	ID         int64  `json:"id"`
	Success    bool   `json:"success"`
	ExternalID string `json:"external_id,omitempty"`
	Error      string `json:"error,omitempty"`
}

type Config struct {
	AppURL       string
	BridgeToken  string
	GowaURL      string
	GowaUser     string
	GowaPass     string
	GowaDeviceID string
	PollInterval time.Duration
}

func envOrDefault(key, def string) string {
	if v := strings.TrimSpace(os.Getenv(key)); v != "" {
		return v
	}
	return def
}

func loadConfig() Config {
	sec, err := strconv.Atoi(envOrDefault("POLL_INTERVAL_SECONDS", "2"))
	if err != nil || sec < 1 {
		sec = 2
	}
	return Config{
		AppURL:       strings.TrimRight(envOrDefault("APP_URL", "https://app.repuestofijo.com"), "/"),
		BridgeToken:  strings.TrimSpace(os.Getenv("BRIDGE_TOKEN")),
		GowaURL:      strings.TrimRight(envOrDefault("GOWA_URL", "http://127.0.0.1:3000"), "/"),
		GowaUser:     envOrDefault("GOWA_USER", "admin"),
		GowaPass:     strings.TrimSpace(os.Getenv("GOWA_PASS")),
		GowaDeviceID: strings.TrimSpace(os.Getenv("GOWA_DEVICE_ID")),
		PollInterval: time.Duration(sec) * time.Second,
	}
}

func checkGowaDeviceOnline(client *http.Client, cfg Config) bool {
	req, err := http.NewRequest("GET", cfg.GowaURL+"/devices", nil)
	if err != nil {
		return false
	}
	req.SetBasicAuth(cfg.GowaUser, cfg.GowaPass)

	resp, err := client.Do(req)
	if err != nil {
		return false
	}
	defer resp.Body.Close()
	if resp.StatusCode < 200 || resp.StatusCode >= 300 {
		return false
	}

	var parsed struct {
		Results struct {
			Data []struct {
				ID    string `json:"id"`
				State string `json:"state"`
			} `json:"data"`
		} `json:"results"`
	}
	if err := json.NewDecoder(resp.Body).Decode(&parsed); err != nil {
		return false
	}
	for _, d := range parsed.Results.Data {
		if d.State == "logged_in" && (cfg.GowaDeviceID == "" || d.ID == cfg.GowaDeviceID) {
			return true
		}
	}
	return false
}

func fetchPending(client *http.Client, cfg Config, deviceOnline bool) ([]OutboxMessage, error) {
	onlineFlag := "0"
	if deviceOnline {
		onlineFlag = "1"
	}
	url := fmt.Sprintf("%s/api/nas-bridge/pending?device_online=%s", cfg.AppURL, onlineFlag)
	req, err := http.NewRequest("GET", url, nil)
	if err != nil {
		return nil, err
	}
	req.Header.Set("Authorization", "Bearer "+cfg.BridgeToken)
	req.Header.Set("Accept", "application/json")

	resp, err := client.Do(req)
	if err != nil {
		return nil, err
	}
	defer resp.Body.Close()

	body, _ := io.ReadAll(resp.Body)
	if resp.StatusCode != http.StatusOK {
		return nil, fmt.Errorf("HTTP %d: %s", resp.StatusCode, string(body))
	}

	var data PendingResponse
	if err := json.Unmarshal(body, &data); err != nil {
		return nil, err
	}
	return data.Messages, nil
}

func sendViaGowa(client *http.Client, cfg Config, msg OutboxMessage) (string, error) {
	payload := map[string]string{
		"phone":   msg.Phone,
		"message": msg.Message,
	}
	jsonBytes, _ := json.Marshal(payload)

	req, err := http.NewRequest("POST", cfg.GowaURL+"/send/message", bytes.NewReader(jsonBytes))
	if err != nil {
		return "", err
	}
	req.SetBasicAuth(cfg.GowaUser, cfg.GowaPass)
	req.Header.Set("Content-Type", "application/json")
	if cfg.GowaDeviceID != "" {
		req.Header.Set("X-Device-Id", cfg.GowaDeviceID)
	}

	resp, err := client.Do(req)
	if err != nil {
		return "", err
	}
	defer resp.Body.Close()

	body, _ := io.ReadAll(resp.Body)
	if resp.StatusCode < 200 || resp.StatusCode >= 300 {
		return "", fmt.Errorf("gowa HTTP %d: %s", resp.StatusCode, string(body))
	}

	var gowaResp struct {
		Results struct {
			MessageID string `json:"message_id"`
		} `json:"results"`
	}
	_ = json.Unmarshal(body, &gowaResp)
	return gowaResp.Results.MessageID, nil
}

func sendAck(client *http.Client, cfg Config, ack AckRequest) {
	jsonBytes, _ := json.Marshal(ack)
	req, err := http.NewRequest("POST", cfg.AppURL+"/api/nas-bridge/ack", bytes.NewReader(jsonBytes))
	if err != nil {
		log.Printf("[ACK ERROR] #%d: %v", ack.ID, err)
		return
	}
	req.Header.Set("Authorization", "Bearer "+cfg.BridgeToken)
	req.Header.Set("Content-Type", "application/json")
	req.Header.Set("Accept", "application/json")

	resp, err := client.Do(req)
	if err != nil {
		log.Printf("[ACK ERROR] #%d: %v", ack.ID, err)
		return
	}
	defer resp.Body.Close()
}

func main() {
	cfg := loadConfig()
	if cfg.BridgeToken == "" {
		log.Fatal("BRIDGE_TOKEN es obligatorio")
	}

	client := &http.Client{Timeout: 15 * time.Second}
	log.Printf("NAS Bridge iniciado | App: %s | Gowa: %s | Intervalo: %v", cfg.AppURL, cfg.GowaURL, cfg.PollInterval)

	for {
		online := checkGowaDeviceOnline(client, cfg)
		messages, err := fetchPending(client, cfg, online)
		if err != nil {
			log.Printf("[POLL ERROR] %v", err)
		} else {
			for _, msg := range messages {
				extID, sendErr := sendViaGowa(client, cfg, msg)
				if sendErr != nil {
					log.Printf("[SEND FAIL] #%d (%s): %v", msg.ID, msg.Phone, sendErr)
					sendAck(client, cfg, AckRequest{ID: msg.ID, Success: false, Error: sendErr.Error()})
				} else {
					log.Printf("[SENT] #%d -> %s (extID=%s)", msg.ID, msg.Phone, extID)
					sendAck(client, cfg, AckRequest{ID: msg.ID, Success: true, ExternalID: extID})
				}
			}
		}

		time.Sleep(cfg.PollInterval)
	}
}
