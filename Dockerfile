FROM serversideup/php:8.4-cli-alpine
WORKDIR /app
COPY --chown=www-data:www-data . .
ENTRYPOINT []
CMD ["php","-S","0.0.0.0:8000","-t","public"]
