FROM ubuntu:18.04

WORKDIR /var/www/html

ENV OS_LOCALE="pt_BR.UTF-8" \
	APACHE_CONF_DIR=/etc/apache2 \
	PHP_CONF_DIR=/etc/php/7.4 \
	PHP_DATA_DIR=/var/lib/php \
	LANG=${OS_LOCALE} \
	DEBIAN_FRONTEND=noninteractive

RUN apt-get update && apt-get install -y locales && locale-gen ${OS_LOCALE} \
    && localedef -i pt_BR -c -f UTF-8 -A /usr/share/locale/locale.alias ${OS_LOCALE}

RUN	\
	BUILD_DEPS='software-properties-common' \
	&& dpkg-reconfigure locales \
	&& apt-get install --no-install-recommends -y $BUILD_DEPS \
	&& add-apt-repository -y ppa:ondrej/php \
	&& add-apt-repository -y ppa:ondrej/apache2 \
	&& apt-get update \
	&& apt-get install -y wget curl apache2 libapache2-mod-php7.4 php7.4-cli php7.4-readline php7.4-mbstring php7.4-intl php7.4-zip php7.4-xml php7.4-json php7.4-curl php7.4-gd php7.4-pgsql php-pear supervisor \
	# Apache settings
	&& cp /dev/null ${APACHE_CONF_DIR}/conf-available/other-vhosts-access-log.conf \
	&& rm ${APACHE_CONF_DIR}/sites-enabled/000-default.conf ${APACHE_CONF_DIR}/sites-available/000-default.conf \
	&& a2enmod rewrite php7.4 \
	# PHP settings
	&& phpenmod mcrypt \
	&& curl -sS https://getcomposer.org/installer | php -- --version=2.0.7 --install-dir=/usr/local/bin --filename=composer \
	# Cleaning
	&& apt-get purge -y --auto-remove $BUILD_DEPS \
	&& apt-get autoremove -y \
	&& rm -rf /var/lib/apt/lists/* \
	# Forward request and error logs to docker log collector
	&& ln -sf /dev/stdout /var/log/apache2/access.log \
	&& ln -sf /dev/stderr /var/log/apache2/error.log

COPY ./etc/apache2.conf ${APACHE_CONF_DIR}/apache2.conf
COPY ./etc/app.conf ${APACHE_CONF_DIR}/sites-enabled/app.conf
COPY ./etc/php.ini  ${PHP_CONF_DIR}/apache2/conf.d/custom.ini
COPY ./entrypoint.sh /sbin/entrypoint.sh


RUN chown -Rf www-data:www-data /var/www/html/ ${PHP_DATA_DIR} \
	&& chmod 755 -R /var/www/html /sbin/entrypoint.sh 

EXPOSE 80

# By default, simply start apache.
CMD ["/sbin/entrypoint.sh"]
