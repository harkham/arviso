#!/bin/bash

# Ensure api directory exists
mkdir -p api

echo "🐳 Building Docker images..."
docker-compose build app

echo "🚀 Installing Laravel..."
# We install into a temp folder and move files to avoid "Directory not empty" error due to Dockerfile
docker-compose run --rm app bash -c "if [ ! -f composer.json ]; then composer create-project laravel/laravel temp_app && cp -rT temp_app . && rm -rf temp_app; fi"

echo "🔑 Generating Application Key..."
docker-compose run --rm app php artisan key:generate

echo "📂 Setting Permissions..."
docker-compose run --rm app chmod -R 777 storage bootstrap/cache

echo "✅ Backend Setup Complete!"
