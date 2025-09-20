# ========== 1) BASE IMAGE + PHP EXTENSIONS (build sekali, ke-cache) ==========
FROM dunglas/frankenphp:1.9.1-php8.3.25-bookworm AS base-php
WORKDIR /app

# Install system deps (gabung jadi 1 RUN biar layer sedikit)
RUN set -eux
RUN apt-get update -y;
RUN apt-get install -y --no-install-recommends
RUN apt-get install -y --no-install-recommends git
RUN apt-get install -y --no-install-recommends openssh-client
RUN apt-get install -y --no-install-recommends mariadb-client
RUN apt-get install -y --no-install-recommends libpng-dev
RUN apt-get install -y --no-install-recommends libjpeg-dev
RUN apt-get install -y --no-install-recommends libonig-dev
RUN apt-get install -y --no-install-recommends libxml2-dev
RUN apt-get install -y --no-install-recommends zip
RUN apt-get install -y --no-install-recommends unzip
RUN apt-get install -y --no-install-recommends libzip-dev
RUN apt-get install -y --no-install-recommends curl
RUN apt-get install -y --no-install-recommends libicu-dev
RUN rm -rf /var/lib/apt/lists/*

# PHP extensions
RUN set -eux
RUN docker-php-ext-install pdo_mysql
RUN docker-php-ext-install mbstring
RUN docker-php-ext-install exif
RUN docker-php-ext-install pcntl
RUN docker-php-ext-install bcmath
RUN docker-php-ext-install zip
RUN docker-php-ext-configure gd --with-jpeg;
RUN docker-php-ext-install gd
RUN docker-php-ext-configure intl
RUN docker-php-ext-install intl

# Redis extension (PECL) — gunakan $PHPIZE_DEPS lalu bersihkan
RUN set -eux
RUN apt-get update -y
RUN apt-get install -y --no-install-recommends $PHPIZE_DEPS;
RUN pecl install redis
RUN docker-php-ext-enable redis;
RUN apt-get purge -y --auto-remove $PHPIZE_DEPS;
RUN rm -rf /var/lib/apt/lists/*

# Composer sekali saja di base
COPY --from=composer:2.5 /usr/bin/composer /usr/bin/composer


# ========== 2) BUILDER: CLONE + COMPOSER INSTALL (sering berubah) ==========
FROM base-php AS builder
WORKDIR /src

# === cache-buster ARG
ARG GIT_REFRESH=static

# jalankan SELALU saat build (karena echo $GIT_REFRESH mengubah cache key)
RUN --mount=type=ssh bash -lc 'echo "$GIT_REFRESH" >/dev/null && rm -rf .git ./* && git clone --depth=1 git@gitlab.com:edwinrtoha/latsar-sitiw.git ./'

# Clone repo Laravel (tetap)
RUN rm -rf ./public
RUN --mount=type=ssh git clone git@gitlab.com:edwinrtoha/latsar-sitiw.git ./
# COPY . ./

# Install Composer (tetap)
COPY --from=composer:2.5 /usr/bin/composer /usr/bin/composer

# Install dependencies Laravel (tetap)
RUN composer install

# Atur permission untuk www-data (tetap)
RUN chown -R www-data:www-data /app

# ========== 3) RUNTIME: SALIN HASIL BUILDER + JALANKAN FRANKENPHP ==========
FROM base-php AS runtime
WORKDIR /app

# Copy source + vendor dari builder
COPY --chown=www-data:www-data --from=builder /src /app

# Caddyfile
COPY docker/Caddyfile /etc/caddy/Caddyfile

# Env untuk Caddy/FrankenPHP
ENV SERVER_NAME=:80
ENV FRANKENPHP_CONFIG=""

EXPOSE 80

# Healthcheck sederhana (pastikan route /healthz tersedia di app kamu)
HEALTHCHECK --interval=30s --timeout=3s --retries=5 CMD curl -fsS http://localhost/healthz || exit 1

# Jalankan FrankenPHP (Caddy)
CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile", "--adapter", "caddyfile"]
