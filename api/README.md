# AR2000 API

API Laravel pour la plateforme AR2000 de visualisation 3D et réalité augmentée.

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan storage:link
```

## Cloudflare R2 Storage

Le stockage des fichiers (modèles 3D, images, logos) utilise Cloudflare R2.

### Configuration actuelle (Développement)

```env
STORAGE_DISK=r2
CLOUDFLARE_R2_ACCESS_KEY_ID=xxx
CLOUDFLARE_R2_SECRET_ACCESS_KEY=xxx
CLOUDFLARE_R2_BUCKET=storage-arviso
CLOUDFLARE_R2_ENDPOINT=https://561e860f36a73606d8f2cb19af3d4e7c.r2.cloudflarestorage.com
CLOUDFLARE_R2_URL=https://pub-e874d0e596f649ababa344191fae60b7.r2.dev
```

### TODO Production - Domaine personnalisé

L'URL `r2.dev` est limitée et déconseillée pour la production (pas de cache, limites de taux).

**Actions à faire avant la mise en production :**

1. Aller dans Cloudflare Dashboard > R2 > storage-arviso > Settings
2. Section "Domaine personnalisé" > Ajouter un domaine
3. Configurer `cdn.ar2000.fr` ou `storage.ar2000.fr`
4. Mettre à jour `.env` :
   ```env
   CLOUDFLARE_R2_URL=https://cdn.ar2000.fr
   ```
5. Configurer les CORS sur le bucket si nécessaire

### CORS Configuration

Dans R2 > storage-arviso > Settings > CORS Policy :

```json
[
  {
    "AllowedOrigins": [
      "http://localhost:3000",
      "https://ar2000.fr",
      "https://*.ar2000.fr"
    ],
    "AllowedMethods": ["GET", "PUT", "POST", "DELETE", "HEAD"],
    "AllowedHeaders": ["*"],
    "ExposeHeaders": ["ETag", "Content-Length", "Content-Type"],
    "MaxAgeSeconds": 3600
  }
]
```

## Commandes utiles

```bash
# Lancer le serveur
php artisan serve

# Queue worker (pour les conversions 3D)
php artisan queue:work

# Clear cache
php artisan config:clear
php artisan cache:clear
```
