# Sail base image + CRLF düzeltmesi (OrbStack/macOS uyumluluk)
FROM sail-8.4/app
RUN sed -i 's/\r$//' /usr/local/bin/start-container
