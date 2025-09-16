# Gunakan FrankenPHP sebagai base image
FROM dunglas/frankenphp:1.9.1-php8.3.25-bookworm

# Set working directory
WORKDIR /app

# Install system dependencies (tetap)
RUN apt-get update -y
RUN apt-get install -y --no-install-recommends
RUN apt-get install -y git
RUN apt-get install -y openssh-client
RUN apt-get install -y mariadb-client
RUN apt-get install -y libpng-dev
RUN apt-get install -y libjpeg-dev
RUN apt-get install -y libonig-dev
RUN apt-get install -y libxml2-dev
RUN apt-get install -y zip
RUN apt-get install -y unzip
RUN apt-get install -y libzip-dev
RUN apt-get install -y curl
RUN apt-get install -y libicu-dev

# Konfigurasi & install ekstensi PHP (tetap)
RUN docker-php-ext-install pdo_mysql
RUN docker-php-ext-install mbstring
RUN docker-php-ext-install exif
RUN docker-php-ext-install pcntl
RUN docker-php-ext-install bcmath
RUN docker-php-ext-install zip
RUN docker-php-ext-configure gd --with-jpeg
RUN docker-php-ext-install gd
RUN docker-php-ext-configure intl
RUN docker-php-ext-install intl

# --- install php-redis extension ---
RUN set -eux; \
    apt-get install -y --no-install-recommends $PHPIZE_DEPS;
RUN pecl install redis;
RUN docker-php-ext-enable redis;
RUN apt-get purge -y --auto-remove $PHPIZE_DEPS;

RUN rm -rf /var/lib/apt/lists/*

# Konfigurasi SSH untuk clone private repo (tetap)
RUN --mount=type=ssh mkdir -p /root/.ssh && \
    ssh-keyscan gitlab.com >> /root/.ssh/known_hosts

# Clone repo Laravel (tetap)
RUN rm -rf ./public
RUN --mount=type=ssh git clone git@gitlab.com:edwinrtoha/latsar-sitiw.git ./

# Install Composer (tetap)
COPY --from=composer:2.5 /usr/bin/composer /usr/bin/composer

# Install dependencies Laravel (tetap)
RUN composer install

# Atur permission untuk www-data (tetap)
RUN chown -R www-data:www-data /app

# ====== PERUBAHAN UNTUK CADDY/FRANKENPHP ======

# Copy Caddyfile (samakan path file di project-mu)
# Misal kamu simpan Caddyfile di docker/Caddyfile
COPY docker/Caddyfile /etc/caddy/Caddyfile

# Env umum untuk Caddy/FrankenPHP
ENV SERVER_NAME=:80
ENV FRANKENPHP_CONFIG=""

# Expose port 80 (tetap)
EXPOSE 80

# Healthcheck sederhana (opsional tapi berguna)
HEALTHCHECK --interval=30s --timeout=3s --retries=5 CMD curl -f http://localhost/healthz || exit 1

# Jalankan FrankenPHP (Caddy) dengan Caddyfile — GANTI dari artisan serve
CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile", "--adapter", "caddyfile"]
