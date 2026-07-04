# Dockerfile untuk deploy Sistem Kuesioner UAT ke Railway
FROM php:8.2-apache

# Install ekstensi PHP yang dibutuhkan (mysqli untuk koneksi database)
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Aktifkan mod_rewrite Apache (untuk .htaccess)
RUN a2enmod rewrite

# Set folder kerja Apache
WORKDIR /var/www/html

# Salin seluruh file project ke dalam container
COPY . /var/www/html/

# Install Composer (untuk PhpSpreadsheet & Dompdf)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Install dependency PHP (PhpSpreadsheet, Dompdf) via Composer
RUN composer install --no-dev --optimize-autoloader --no-interaction || true

# Izin akses folder (opsional, untuk keamanan file upload di masa depan)
RUN chown -R www-data:www-data /var/www/html

# Salin dan siapkan entrypoint script untuk mengatur port dinamis dari Railway
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

EXPOSE 80

ENTRYPOINT ["docker-entrypoint.sh"]
