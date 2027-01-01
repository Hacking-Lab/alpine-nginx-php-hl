FROM hackinglab/alpine-base-hl:latest@sha256:7b3a4ae414c6e1c27471a264ae3b2f8432a56e933ef340d7e440c339a85fb86c
LABEL maintainer="Ivan Buetler <ivan.buetler@hacking-lab.com>"

# Inherit account setup from alpine-base-hl.
COPY root /

RUN apk upgrade --no-cache && \
    apk add --no-cache nginx \
        expect \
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

