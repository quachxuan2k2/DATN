# Installation instruction

composer install

npm install
npm run build

php artisan migrate --seed
php artisan key:generate

chmod 777 ./storage

Copy .env.example content to .env. Config values

comment URL::forceScheme('https'); in app/Providers/AppServiceProvider.php
