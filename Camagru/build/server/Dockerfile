FROM php:8.1-apache

# Copy custom PHP and Apache configuration files
COPY ./php.ini /usr/local/etc/php/php.ini
COPY ./apache.conf /etc/apache2/sites-enabled/000-default.conf

# Install necessary packages and tools
RUN apt-get update && apt-get install -y curl

# Download and set up the PHP extension installer script
ADD --chmod=0755 https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/

# Install the GD PHP extension
RUN install-php-extensions gd

# Install mhsendmail for MailHog integration
RUN curl -L https://github.com/mailhog/mhsendmail/releases/download/v0.2.0/mhsendmail_linux_amd64 \
    -o /usr/local/bin/mhsendmail \
    && chmod +x /usr/local/bin/mhsendmail

# Install PHP extensions for MySQL
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Configure PHP to use mhsendmail for sending emails via MailHog
RUN echo 'sendmail_path = "/usr/local/bin/mhsendmail --smtp-addr=mailhog:1025"' \
    > /usr/local/etc/php/conf.d/mailhog.ini

# Enable Apache mod_rewrite for URL rewriting
RUN a2enmod rewrite

# Copy and register the entrypoint script
COPY ./entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
