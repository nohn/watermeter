FROM ubuntu:24.04 AS base
ENV DEBIAN_FRONTEND=noninteractive
RUN apt-get update \
    && apt-get upgrade -y \
    && apt-get install -y tesseract-ocr php-cli php-imagick \
    && rm -rf /var/lib/apt/lists/*

FROM --platform=$BUILDPLATFORM docker.io/library/composer:2 AS composer-bin

# Composer produces portable PHP files. Run it natively even for ARM images.
FROM --platform=$BUILDPLATFORM ubuntu:24.04 AS build
RUN apt-get update \
    && apt-get install -y tesseract-ocr php-cli php-imagick unzip php-xml php-mbstring ca-certificates php-curl \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer-bin /usr/bin/composer /usr/local/bin/composer
WORKDIR /usr/src/watermeter

# Create necessary directories and set permissions
RUN chown ubuntu:ubuntu . && mkdir -p log/debug log/error tmp \
    && chmod -R 777 log tmp

COPY composer.json ./

FROM build AS test
RUN apt-get update && apt-get install -y php-xdebug && rm -rf /var/lib/apt/lists/*
USER ubuntu
ARG DEPENDENCY_DATE
RUN composer install --no-ansi --no-interaction --no-progress --no-cache
RUN composer audit --locked
COPY classes/ ./classes/
COPY --chown=ubuntu:ubuntu public/ ./public/
COPY --chown=ubuntu:ubuntu src/ ./src/
COPY LICENSE README.md ./
COPY --chown=ubuntu:ubuntu tests/ ./tests/
# Run Static Analysis
RUN vendor/bin/phpstan analyse --no-progress src classes
# Run Unit Tests
RUN XDEBUG_MODE=coverage vendor/bin/phpunit tests

FROM build AS production-dependencies
USER ubuntu
ARG DEPENDENCY_DATE
RUN composer install --no-dev --no-autoloader --no-ansi --no-interaction --no-progress --no-cache
RUN composer audit --locked --no-dev
COPY classes/ ./classes/
RUN composer dump-autoload --no-dev --optimize

FROM base AS final
WORKDIR /usr/src/watermeter

COPY composer.json ./
COPY --from=production-dependencies /usr/src/watermeter/vendor/ ./vendor/

# Create necessary directories and set permissions
RUN mkdir -p log/debug log/error tmp \
    && chmod -R 777 log tmp
# Copy current source again to ensure it's not cached from build stage if it was already existing
COPY classes/ ./classes/
COPY public/ ./public/
COPY src/ ./src/
COPY LICENSE README.md ./

# Run Smoke Test
RUN php /usr/src/watermeter/public/index.php | grep 1189.3858

WORKDIR /usr/src/watermeter/public
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]
CMD [ "php", "-S", "0.0.0.0:3000" ]
