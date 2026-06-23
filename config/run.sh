#!/bin/bash
rm -rf /etc/apache2/sites-available/000-default.conf
# cp /tmp/.htpasswd /etc/apache2/
cp /tmp/000-default.conf-${APP_ENV} /etc/apache2/sites-available/000-default.conf
apt install unzip
cd /var/www/html/
npm install
npm install -g sass
npm run compile:sass
rm -rf /var/www/html/index.html

# Enable console logging
rm -rf /var/log/apache2/access.log
rm -rf /var/log/apache2/error.log
rm -rf /var/log/apache2/other_vhosts_access.log
ln -s /dev/stdout /var/log/apache2/access.log
ln -s /dev/stderr /var/log/apache2/error.log
ln -s /dev/stdout /var/log/apache2/other_vhosts_access.log

#Composer
export COMPOSER_ALLOW_SUPERUSER=1
EXPECTED_CHECKSUM="$(php -r 'copy("https://composer.github.io/installer.sig", "php://stdout");')"
php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
ACTUAL_CHECKSUM="$(php -r "echo hash_file('sha384', 'composer-setup.php');")"
if [ "$EXPECTED_CHECKSUM" != "$ACTUAL_CHECKSUM" ]
then
    >&2 echo 'ERROR: Invalid installer checksum'
    rm composer-setup.php
    exit 1
fi
php composer-setup.php --quiet
RESULT=$?
rm composer-setup.php
mv composer.phar /usr/local/bin/composer

#install dependeces
composer install --no-interaction

#enable module
a2enmod auth_digest

source /etc/apache2/envvars
exec apache2 -D FOREGROUND
