# Dockerfile
FROM php:8.6-apache-bookworm

# 1. Instala dependências do sistema e habilita módulos do Apache
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    unzip \
    libzip-dev \
    libonig-dev \
    && docker-php-ext-install -j$(nproc) \
        mysqli \
        pdo_mysql \
        zip \
        mbstring \
    && a2enmod rewrite \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# 2. Configura o DocumentRoot para /public (padrão de frameworks como Laravel/Symfony)
ENV APACHE_DOCUMENT_ROOT /var/www/html/backend/config
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# 3. Define o diretório de trabalho
WORKDIR /var/www/html

# 4. Copia o código da aplicação (útil para produção; em dev o bind mount sobrescreve)
COPY --chown=www-data:www-data . /var/www/html

# 5. Ajusta permissões
RUN chown -R www-data:www-data /var/www/html \
    && find /var/www/html -type d -exec chmod 755 {} \; \
    && find /var/www/html -type f -exec chmod 644 {} \;

# 6. Healthcheck (opcional, mas recomendado)
HEALTHCHECK --interval=30s --timeout=10s --start-period=30s --retries=3 \
    CMD curl -f http://localhost/ || exit 1

EXPOSE 80