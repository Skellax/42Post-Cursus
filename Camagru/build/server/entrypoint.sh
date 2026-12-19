#!/bin/sh
set -e

GALLERY_DIR="/var/www/html/gallery"
DROP=1


if [ ! -d "$GALLERY_DIR" ]; then
    mkdir -p "$GALLERY_DIR"
fi

chown -R www-data:www-data "$GALLERY_DIR"
chmod -R 755 "$GALLERY_DIR"
if [ "$DROP" -eq 1 ]; then
    rm -rf "$GALLERY_DIR"/*
    echo "Gallery directory cleared."
fi

exec apache2-foreground
