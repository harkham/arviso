# ARVISO - Plateforme AR

Plateforme de showroom 3D et réalité augmentée.

## Stack Technique

- **Frontend** : Nuxt 3 + Vue 3 + TypeScript + Tailwind CSS
- **Backend** : Laravel 11 + PHP 8.2
- **Base de données** : MySQL 8
- **Cache** : Redis
- **Serveur web** : Nginx

---

## Installation (Développement)

### Prérequis

- Docker & Docker Compose
- Node.js 18+ (pour le dev local sans Docker)

### Lancer la stack Docker

```bash
# Cloner le projet
git clone <repo-url>
cd AR2000

# Lancer tous les services
docker-compose up -d

# Vérifier que tout tourne
docker-compose ps
```

### Installer les dépendances

```bash
# Dépendances PHP (Laravel)
docker-compose exec app composer install

# Dépendances Node (Nuxt)
docker-compose exec client npm install
```

### Configuration Laravel

```bash
# Copier le fichier .env
cp api/.env.example api/.env

# Générer la clé d'application
docker-compose exec app php artisan key:generate

# Générer la clé JWT
docker-compose exec app php artisan jwt:secret

# Lancer les migrations
docker-compose exec app php artisan migrate

# (Optionnel) Seeder les données de test
docker-compose exec app php artisan db:seed

# Créer le lien symbolique pour le storage
docker-compose exec app php artisan storage:link
```

### Accès

| Service | URL |
|---------|-----|
| Frontend (Nuxt) | http://localhost:3000 |
| API (Laravel) | http://localhost:8000 |
| MySQL | localhost:3306 |
| Redis | localhost:6379 |

---

## Commandes utiles

### Docker

```bash
# Démarrer la stack
docker-compose up -d

# Arrêter la stack
docker-compose down

# Voir les logs
docker-compose logs -f

# Logs d'un service spécifique
docker-compose logs -f app
docker-compose logs -f client

# Rebuild les images
docker-compose build --no-cache

# Entrer dans un container
docker-compose exec app bash
docker-compose exec client sh
```

### Laravel (API)

```bash
# Lancer les migrations
docker-compose exec app php artisan migrate

# Rollback migrations
docker-compose exec app php artisan migrate:rollback

# Vider le cache
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan route:clear

# Lancer les queues (pour les jobs de conversion)
# Note: Le container 'worker' gère automatiquement les queues
docker-compose logs -f worker

# Timeout manuel des conversions bloquées
docker-compose exec app php artisan conversions:timeout --minutes=10
```

### Nuxt (Frontend)

```bash
# Installer les dépendances
docker-compose exec client npm install

# Build production
docker-compose exec client npm run build

# Dev avec hot reload (déjà configuré dans docker-compose)
docker-compose exec client npm run dev
```

---

## Production

### Variables d'environnement importantes

```env
# api/.env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://votre-domaine.com

# Base de données
DB_HOST=votre-serveur-mysql
DB_DATABASE=arviso
DB_USERNAME=votre-user
DB_PASSWORD=votre-password-securise

# Redis
REDIS_HOST=votre-serveur-redis

# Stripe (paiements)
STRIPE_KEY=pk_live_xxx
STRIPE_SECRET=sk_live_xxx

# Mail
MAIL_MAILER=smtp
MAIL_HOST=smtp.votre-provider.com
```

### Cron Jobs (IMPORTANT)

Ajouter ce cron sur le serveur de production pour les tâches planifiées :

```bash
# Ouvrir le crontab
crontab -e

# Ajouter cette ligne (remplacer le path)
* * * * * cd /chemin/vers/api && php artisan schedule:run >> /dev/null 2>&1
```

**Tâches planifiées actuelles :**
- `conversions:timeout` : Marque les conversions bloquées (>10 min) comme échouées

### Queue Worker

Pour les jobs de conversion 3D, lancer un worker en arrière-plan :

```bash
# Avec supervisor (recommandé)
# Créer /etc/supervisor/conf.d/arviso-worker.conf

[program:arviso-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /chemin/vers/api/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
numprocs=2
redirect_stderr=true
stdout_logfile=/var/log/arviso-worker.log
```

Puis :
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start arviso-worker:*
```

### Conversion 3D (Blender)

Blender est utilisé pour la conversion GLB ↔ USDZ.

**Avec Docker** : Blender 4.2.4 est déjà inclus dans l'image Docker (`api/Dockerfile`). Rien à installer.

**Sans Docker** (déploiement natif) : Installer Blender manuellement :
```bash
# Ubuntu/Debian - Version officielle avec support USD
wget https://download.blender.org/release/Blender4.2/blender-4.2.4-linux-x64.tar.xz
tar -xf blender-4.2.4-linux-x64.tar.xz -C /opt/
ln -s /opt/blender-4.2.4-linux-x64/blender /usr/local/bin/blender

# Vérifier l'installation
blender --version
```

---

## Structure du projet

```
AR2000/
├── api/                    # Backend Laravel
│   ├── app/
│   │   ├── Http/Controllers/
│   │   ├── Models/
│   │   ├── Jobs/           # Jobs de conversion
│   │   └── Console/Commands/
│   ├── routes/
│   │   ├── api.php         # Routes API
│   │   └── console.php     # Commandes & scheduler
│   └── storage/
│       └── app/public/     # Fichiers uploadés
├── components/             # Composants Vue
├── pages/                  # Pages Nuxt
├── composables/            # Composables Vue
├── locales/                # Traductions (fr/en)
├── docker-compose.yml
├── Dockerfile.nuxt
└── nginx/conf.d/           # Config Nginx
```

---

## Troubleshooting

### La conversion reste bloquée sur "en cours"

```bash
# Forcer le timeout manuellement
docker-compose exec app php artisan conversions:timeout --minutes=1

# Vérifier que Blender est installé
docker-compose exec app blender --version

# Vérifier les logs des jobs
docker-compose exec app php artisan queue:failed
```

### Erreur de permissions sur storage

```bash
docker-compose exec app chmod -R 775 storage bootstrap/cache
docker-compose exec app chown -R www-data:www-data storage bootstrap/cache
```

### Le frontend ne se connecte pas à l'API

Vérifier que le proxy Nuxt est bien configuré dans `nuxt.config.ts` :
```ts
routeRules: {
  '/api/**': { proxy: 'http://web:80/api/**' },
  '/storage/**': { proxy: 'http://web:80/storage/**' }
}
```

---

## Contact

Pour toute question : [votre-email@example.com]
