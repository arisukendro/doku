FROM php:8.5-apache

# ==========================
# PHP + Ghostscript Dependencies
# ==========================
RUN apt-get update && apt-get install -y \
    ghostscript \
    libicu-dev \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    libonig-dev \
    libzip-dev zip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install \
        gd intl mysqli pdo pdo_mysql mbstring zip \
    && a2enmod rewrite

# ==========================
# Python + Face Recognition Dependencies
# ==========================
RUN apt-get update && apt-get install -y \
    python3 python3-venv python3-dev \
    build-essential \
    cmake \
    pkg-config \
    liblapack-dev \
    libopenblas-dev \
   libboost-all-dev \
    libx11-dev \
    libgtk-3-dev

# ==========================
# Create & Use Virtual Environment
# ==========================
RUN python3 -m venv /opt/faceenv \
    && /opt/faceenv/bin/pip install --upgrade pip setuptools wheel \
    && /opt/faceenv/bin/pip install numpy face_recognition

# ==========================
# ENV for Python scripts
# ==========================
ENV PATH="/opt/faceenv/bin:$PATH"

# ==========================
# Entrypoint & Execution
# ==========================
COPY docker-config/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]

