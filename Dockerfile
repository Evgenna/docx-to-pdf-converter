FROM php:8.2-cli

RUN apt-get update && apt-get install -y --no-install-recommends \
    libreoffice-writer \
    && apt-get clean

WORKDIR /app
COPY src /app

# запускаем PHP сервер + LibreOffice listener
CMD ["php", "-S", "0.0.0.0:8080", "index.php"]