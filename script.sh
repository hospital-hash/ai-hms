#!/bin/sh
/usr/bin/php /home/u431097677/domains/hospicares.in/public_html/demohms/artisan schedule:run >> /dev/null 2>&1
/usr/bin/php /home/u431097677/domains/hospicares.in/public_html/demohms && php artisan schedule:run >> /dev/null 2>&1