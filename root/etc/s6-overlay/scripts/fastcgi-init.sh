#!/command/with-contenv bash

# copy config
if [[ ! -e /config/www/config.php ]]; then
	cp /defaults/config.php /config/www/config.php
fi

# copy fastcgi_params
if [[ ! -e /config/nginx/fastcgi_params ]]; then
	cp /defaults/fastcgi_params /config/nginx/fastcgi_params
fi
