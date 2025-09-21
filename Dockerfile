# Este Dockerfile es para construir la imagen de la aplicación completa
FROM nginx:alpine

# Copiar configuración de nginx
COPY nginx.conf /etc/nginx/conf.d/default.conf

# Instalar PHP-FPM y extensiones
RUN apk add --no-cache \
    php81 \
    php81-fpm \
    php81-pdo \
    php81-pdo_mysql \
    php81-mysqli

# Crear directorio para la aplicación
RUN mkdir -p /var/www/html

# Copiar archivos de la aplicación
COPY src/ /var/www/html/

# Exponer puerto
EXPOSE 80

# Script de inicio
COPY start.sh /start.sh
RUN chmod +x /start.sh

CMD ["/start.sh"]