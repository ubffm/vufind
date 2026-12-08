#!/usr/bin/bash
cd "$(dirname "${BASH_SOURCE[0]}")" || exit 1
source vufind-env.sh
rm -rf "${VUFIND_CACHE_DIR:?}"/*
if nc -z 127.0.0.1 15885; then
    echo "Solr läuft bereits."
else
    echo "Solr läuft nicht – starte Solr..."
    docker start fiddk-solr-11.1
fi
PHP_CLI_SERVER_WORKERS=4 php -d display_errors=1 \
    -d display_startup_errors=1 \
    -d error_reporting=24575 \
    -S localhost:8000 -t public
