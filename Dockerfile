FROM php:8.2-apache

# Instala as extensões necessárias para conexão com o MySQL
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Copia os arquivos do projeto para o diretório padrão do Apache
COPY . /var/www/html/

# Garante permissões adequadas
RUN chown -R www-data:www-data /var/www/html