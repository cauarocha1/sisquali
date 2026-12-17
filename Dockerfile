# PHP 8.3 de linha de comando: basta para o servidor embutido do Laravel (estudo, não produção).
FROM php:8.3-cli

# git e unzip são usados pelo Composer para baixar pacotes.
RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip \
    && rm -rf /var/lib/apt/lists/*

# Copia só o executável do Composer, a partir da imagem oficial.
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

EXPOSE 8000

# 0.0.0.0 permite o acesso de fora do container.
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
