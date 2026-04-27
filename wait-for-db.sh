#!/bin/bash
set -e

echo "Waiting for MySQL to be ready..."
until mysqladmin ping -h "${DB_HOST:-db}" -u bladcoin_amit -pabc12 --silent 2>/dev/null; do
  echo "MySQL not ready yet, retrying in 3s..."
  sleep 3
done
echo "MySQL is ready!"

exec apache2-foreground
