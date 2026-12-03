FROM hackinglab/alpine-base-hl:latest
LABEL maintainer="Ivan Buetler <ivan.buetler@hacking-lab.com>"

# Add the files
ADD root /

RUN apk upgrade --no-cache && \
    apk add --no-cache nginx \
        vim \
        curl \
        expect \
        openssl \
        shadow \
        php85-common \
        php85-cli \
        php85-phar \
        php85 \
        php85-fileinfo \
        php85-fpm \
        php85-json \
        php85-mbstring \
        php85-openssl \
        php85-session \
        php85-simplexml \
        php85-xml \
        php85-xmlwriter \
        php85-zlib \
        php85-ldap \
        php85-zip && \
	rm -rf /var/cache/apk/* && \
	chown -R nginx:www-data /var/lib/nginx && \
	chown -R nginx:www-data /opt/www


# Expose the ports for nginx
EXPOSE 80

