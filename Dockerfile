FROM php:8.5-cli

WORKDIR /var/www/html

# Install dependency sistem, Node.js (untuk build aset Vite/Tailwind), dan ekstensi PHP
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    curl \
    libzip-dev \
    libsqlite3-dev \
    libonig-dev \
    libxml2-dev \
    && curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && docker-php-ext-install pdo pdo_sqlite pdo_mysql mbstring xml zip \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copy seluruh kode proyek
COPY . .

# Install dependensi PHP
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Build aset frontend jika ada package.json
RUN if [ -f package.json ]; then \
      apt-get update && apt-get install -y nodejs npm && rm -rf /var/lib/apt/lists/* && \
      npm ci && npm run build; \
    fi

# Siapkan folder permission & file SQLite default jika dibutuhkan
RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache database \
    && touch database/database.sqlite \
    && chmod -R 775 storage bootstrap/cache database

COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh && chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 8000

ENTRYPOINT ["entrypoint.sh"]