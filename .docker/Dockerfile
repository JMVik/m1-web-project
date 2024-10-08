FROM php:8.2-apache

# Update system
RUN apt-get update && apt-get upgrade -y && rm /etc/apt/preferences.d/no-debian-php && apt-get install --yes git libzip-dev zip

# Install composer
ENV COMPOSER_HOME "/home/www-data/.composer"
RUN mkdir -p $COMPOSER_HOME && chmod -R 777 $COMPOSER_HOME && curl -sS https://getcomposer.org/installer | php \
  && chmod +x composer.phar && mv composer.phar /usr/local/bin/composer

# Setup site root
RUN mkdir /srv/app && chown -R www-data:www-data /srv/app
COPY .docker/vhost.conf /etc/apache2/sites-available/000-default.conf

## Install Xdebug
RUN pecl install xdebug && docker-php-ext-enable xdebug

# Install extra PHP extension needed for project
RUN docker-php-ext-install pdo pdo_mysql bcmath

# Install rewrite mod for apache
RUN a2enmod rewrite

# Install nodejs & npm
RUN curl -fsSL https://deb.nodesource.com/setup_22.x -o nodesource_setup.sh | bash - \
   && apt-get install -y nodejs npm

# Install compass
RUN apt-get install -y ruby-full
RUN gem install sass
RUN gem install compass

# Install webpack
RUN npm install --global webpack webpack-cli
