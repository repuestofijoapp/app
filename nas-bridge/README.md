# Puente Pull NAS QNAP TS-431KX <-> app.repuestofijo.com

Este servicio corre dentro del mismo QNAP TS-431KX (junto al contenedor `whatsapp-api` de `gowa`) y conecta el NAS por HTTPS saliente sin abrir puertos ni depender de Cloudflare.

## 1. Compilar binario estático ARMv7 desde Windows PowerShell
```powershell
cd nas-bridge
$env:CGO_ENABLED="0"
$env:GOOS="linux"
$env:GOARCH="arm"
$env:GOARM="7"
go build -o nas-bridge .
```

## 2. Despliegue en el NAS (`/share/Container/nas-bridge/`)
Copia `nas-bridge` (el binario compilado), `Dockerfile` y el mismo `cacert.pem` que ya tienes en `/share/Container/whatsapp-api/cacert.pem` a `/share/Container/nas-bridge/`.

```bash
cd /share/Container/nas-bridge
docker build -t repuestofijo-nas-bridge .
docker run -d \
  --name repuestofijo-nas-bridge \
  --restart unless-stopped \
  --network host \
  -e APP_URL="https://app.repuestofijo.com" \
  -e BRIDGE_TOKEN="EL_MISMO_NAS_WA_BRIDGE_TOKEN_DE_LARAVEL" \
  -e GOWA_URL="http://127.0.0.1:3000" \
  -e GOWA_USER="admin" \
  -e GOWA_PASS="TU_CLAVE_GOWA" \
  -e GOWA_DEVICE_ID="69293be7-edfe-4230-a684-01421a22997c" \
  -e POLL_INTERVAL_SECONDS="2" \
  repuestofijo-nas-bridge
```

## 3. Webhook entrante (en `gowa-ui` o Docker `whatsapp-api`)
Configura en tu contenedor `whatsapp-api` la URL del webhook de mensajes entrantes hacia:
- URL: `https://app.repuestofijo.com/webhooks/nas-whatsapp`
- Secret: el valor de `NAS_WA_WEBHOOK_SECRET` de tu `.env` en producción.
