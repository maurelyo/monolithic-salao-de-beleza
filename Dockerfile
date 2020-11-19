FROM ubuntu:xenial

ENV OS_LOCALE="pt_BR.UTF-8"

RUN apt-get update && apt-get install -y locales && locale-gen ${OS_LOCALE}

ENV LANG=${OS_LOCALE} \
	LANGUAGE=${OS_LOCALE} \
	LC_ALL=${OS_LOCALE} \
	DEBIAN_FRONTEND=noninteractive

ENV APACHE_CONF_DIR=/etc/apache2 \
	PHP_CONF_DIR=/etc/php/7.1 \
	PHP_DATA_DIR=/var/lib/php

COPY ./docker/entrypoint.sh /sbin/entrypoint.sh

RUN	\
	BUILD_DEPS='software-properties-common python-software-properties' \
	&& dpkg-reconfigure locales \
	&& apt-get install --no-install-recommends -y $BUILD_DEPS \
	&& add-apt-repository -y ppa:ondrej/php \
	&& add-apt-repository -y ppa:ondrej/apache2 \
	&& apt-get update \
	&& apt-get install -y curl apache2 libapache2-mod-php7.1 php7.1-cli php7.1-readline php7.1-mbstring php7.1-intl php7.1-zip php7.1-xml php7.1-json php7.1-curl php7.1-mcrypt php7.1-gd php7.1-pgsql php7.1-mysql php-pear supervisor \
	# Apache settings
	&& cp /dev/null ${APACHE_CONF_DIR}/conf-available/other-vhosts-access-log.conf \
	&& rm ${APACHE_CONF_DIR}/sites-enabled/000-default.conf ${APACHE_CONF_DIR}/sites-available/000-default.conf \
	&& a2enmod rewrite php7.1 \
	# PHP settings
	&& phpenmod mcrypt \
	# Install composer
	&& curl -sS https://getcomposer.org/installer | php -- --version=1.6.4 --install-dir=/usr/local/bin --filename=composer \
	# Cleaning
	&& apt-get purge -y --auto-remove $BUILD_DEPS \
	&& apt-get autoremove -y \
	&& rm -rf /var/lib/apt/lists/* \
	# Forward request and error logs to docker log collector
	&& ln -sf /dev/stdout /var/log/apache2/access.log \
	&& ln -sf /dev/stderr /var/log/apache2/error.log \
	&& chmod 755 /sbin/entrypoint.sh \
	&& chown www-data:www-data ${PHP_DATA_DIR} -Rf

COPY ./docker/etc/apache2.conf ${APACHE_CONF_DIR}/apache2.conf
COPY ./docker/etc/app.conf ${APACHE_CONF_DIR}/sites-enabled/app.conf
COPY ./docker/etc/php.ini  ${PHP_CONF_DIR}/apache2/conf.d/custom.ini

WORKDIR /var/www/html

COPY ./ /var/www/html

RUN  chown -R www-data:www-data /var/www/html/ && chmod 755 -R /var/www/html

RUN  php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');" && php composer-setup.php --version=1.10.16 && php composer.phar install

EXPOSE 80

# By default, simply start apache.
CMD ["/sbin/entrypoint.sh"]
