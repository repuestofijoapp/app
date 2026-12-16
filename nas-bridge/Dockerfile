FROM scratch
COPY nas-bridge /nas-bridge
COPY cacert.pem /etc/ssl/certs/ca-certificates.crt
COPY cacert.pem /etc/ssl/cert.pem
ENTRYPOINT ["/nas-bridge"]
