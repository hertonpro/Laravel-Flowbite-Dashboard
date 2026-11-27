#!/bin/sh
set -e

cd /var/www/html

DB_FILE="${DB_DATABASE:-/var/www/html/database/data/database.sqlite}"

# ---------------------------------------------------------------------------
# 1) Initialisation des volumes (seulement s'ils sont vides) :
#    on ne remplace JAMAIS des données déjà présentes sur le serveur.
# ---------------------------------------------------------------------------
mkdir -p "$(dirname "$DB_FILE")"
if [ ! -s "$DB_FILE" ]; then
    if [ -s /opt/seed/database.sqlite ]; then
        echo "[entrypoint] Base absente -> copie de la base d'origine"
        cp /opt/seed/database.sqlite "$DB_FILE"
    else
        echo "[entrypoint] ATTENTION : aucune base fournie -> base vide créée."
        echo "[entrypoint] Copiez votre base avec : docker cp database.sqlite <conteneur>:$DB_FILE"
        touch "$DB_FILE"
    fi
fi

seed_dir() {
    # $1 = source dans l'image, $2 = dossier (volume) de destination
    mkdir -p "$2"
    if [ -z "$(ls -A "$2" 2>/dev/null)" ] && [ -d "$1" ]; then
        echo "[entrypoint] Initialisation de $2"
        cp -a "$1"/. "$2"/
    fi
}

seed_dir /opt/seed/uploads        public/uploads
seed_dir /opt/seed/images/awards        public/images/awards/uploads
seed_dir /opt/seed/images/realizations  public/images/realizations/uploads
seed_dir /opt/seed/images/solutions     public/images/solutions/uploads
seed_dir /opt/seed/storage-app    storage/app

mkdir -p storage/app/public storage/framework/sessions storage/framework/views \
         storage/framework/cache/data storage/logs bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache "$(dirname "$DB_FILE")" \
    public/uploads public/images/awards/uploads public/images/realizations/uploads \
    public/images/solutions/uploads
chmod -R 775 storage bootstrap/cache "$(dirname "$DB_FILE")"

# ---------------------------------------------------------------------------
# 2) Laravel
# ---------------------------------------------------------------------------
# Lien public/storage -> storage/app/public (anciennes images du blog)
[ -L public/storage ] || php artisan storage:link --force || true

# Sauvegarde automatique avant migration (on garde les 10 dernières)
mkdir -p "$(dirname "$DB_FILE")/backups"
cp "$DB_FILE" "$(dirname "$DB_FILE")/backups/database-$(date +%Y%m%d-%H%M%S).sqlite"
ls -1t "$(dirname "$DB_FILE")"/backups/database-*.sqlite 2>/dev/null | tail -n +11 | xargs -r rm -f

php artisan migrate --force

php artisan config:clear
php artisan config:cache
php artisan route:cache || php artisan route:clear
php artisan view:cache

chown -R www-data:www-data storage bootstrap/cache "$(dirname "$DB_FILE")"

# ---------------------------------------------------------------------------
# 3) Services
# ---------------------------------------------------------------------------
php-fpm -D
exec nginx -g 'daemon off;'
