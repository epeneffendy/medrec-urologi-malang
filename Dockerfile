FROM php:8.2-apache

# ---- Base image = Debian 12 (bookworm), repositori masih aktif ----
# Catatan penting: aplikasi ini adalah PHP 5.6 legacy yang memakai fungsi
# mysql_* (dihapus di PHP 7). Namun server database adalah MySQL 9.5 dengan
# auth caching_sha2_password + collation utf8mb4_0900_ai_ci yang TIDAK bisa
# di-handshake oleh PHP 5.6. Karena itu kita naikkan ke PHP 8.2 dan memetakan
# mysql_* -> mysqli lewat lapisan kompatibilitas (includes/mysql_compat.php).

RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends \
        libpng-dev \
        libjpeg62-turbo-dev \
        libfreetype6-dev \
        libzip-dev \
        zlib1g-dev \
        unzip \
        libonig-dev \
    ; \
    rm -rf /var/lib/apt/lists/*

# ---- Ekstensi PHP yang dibutuhkan aplikasi ----
#   mysqli  : lapisan koneksi DB (target shim mysql_*)
#   gd      : imagecreatefrom* / thumbnail / resize foto radiologi
#   zip     : export arsip / PDF
#   mbstring: TCPDF & manipulasi string
RUN set -eux; \
    docker-php-ext-configure gd --with-freetype --with-jpeg; \
    docker-php-ext-install -j"$(nproc)" mysqli gd zip mbstring opcache

# ---- Konfigurasi runtime + auto-prepend shim mysql_* ----
# auto_prepend_file memuat includes/mysql_compat.php di SETIAP request sehingga
# seluruh pemanggilan mysql_* di kode legacy dialihkan ke mysqli.
RUN set -eux; \
    { \
        echo '[PHP]'; \
        echo 'short_open_tag = On'; \
        echo 'max_execution_time = 0'; \
        echo 'memory_limit = 256M'; \
        echo 'post_max_size = 32M'; \
        echo 'upload_max_filesize = 32M'; \
        echo 'max_file_uploads = 40'; \
        echo 'date.timezone = Asia/Jakarta'; \
        echo 'expose_php = Off'; \
        echo 'display_errors = Off'; \
        echo 'log_errors = On'; \
        echo 'error_reporting = E_ALL & ~E_DEPRECATED & ~E_NOTICE'; \
        echo 'error_log = /var/log/php_errors.log'; \
        echo 'session.save_handler = files'; \
        echo 'session.save_path = /var/lib/php/sessions'; \
        echo 'upload_tmp_dir = /var/lib/php/sessions'; \
        echo 'auto_prepend_file = /var/www/html/includes/mysql_compat.php'; \
    } > /usr/local/etc/php/conf.d/zz-medrec.ini

# ---- Apache document root (default /var/www/html) ----
ENV APACHE_DOCUMENT_ROOT=/var/www/html
COPY . /var/www/html/

# php.ini project adalah konfigurasi PHP 5.6 lama (session.save_path lama,
# extension=mcrypt.so) dan TIDAK boleh dipakai maupun terekspos di web root.
# Hapus agar SAPI Apache tidak memuatnya sebagai konfigurasi utama.
RUN set -eux; \
    rm -f /var/www/html/php.ini; \
    rm -f /var/www/html/__phpinfo.php

# Direktori upload & session bisa ditulis www-data
RUN set -eux; \
    mkdir -p /var/www/html/uploads /var/www/html/assets/img/tmp /var/lib/php/sessions; \
    touch /var/log/php_errors.log; \
    chown -R www-data:www-data /var/www/html /var/lib/php/sessions /var/log/php_errors.log; \
    chmod -R 775 /var/www/html/uploads /var/lib/php/sessions; \
    chmod 664 /var/log/php_errors.log

RUN a2enmod rewrite proxy proxy_http

# ---- Reverse proxy: /upload/ -> file server di 10.10.123.145:8083 ----
# Aplikasi menampilkan gambar sebagai path relatif upload/radiologi/<file> dan
# upload/keadaan/<file>. Folder upload (79 GB / ~397 rb file) ada di server 145
# dan TIDAK muat di disk host ini, jadi dibaca via HTTP (read-only) lewat proxy.
RUN set -eux; \
    printf '%s\n' \
        'ProxyRequests Off' \
        '<Proxy *>' \
        '    Require all granted' \
        '</Proxy>' \
        'ProxyPreserveHost Off' \
        'ProxyPass /upload/ http://10.10.123.145:8083/upload/' \
        'ProxyPassReverse /upload/ http://10.10.123.145:8083/upload/' \
        > /etc/apache2/conf-enabled/zz-medrec-upload-proxy.conf

EXPOSE 80
