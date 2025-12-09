FROM php:8.2-cli

# Установка системных зависимостей
RUN apt-get update && apt-get install -y \
    libonig-dev \
    libzip-dev \
    zip \
    unzip \
    git \
    curl \
    && rm -rf /var/lib/apt/lists/*

# Установка Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Установка необходимых расширений PHP
RUN docker-php-ext-install mbstring zip

WORKDIR /app

# Копирование файлов проекта
COPY composer.json ./
RUN composer install --no-scripts --no-autoloader || true

COPY . .

RUN composer dump-autoload --optimize

CMD ["php", "-v"]

