```bash
Установка проекта
cp .env.example .env
composer -V
Если не установлены php и composer , то нужно установить
php composer-setup.php --install-dir=bin --filename=composer
npm install && npm run build

php artisan key:generate
php artisan migrate
/mysql попросит создать новую базу viragetest => согласиться

php artisan db:seed
php artisan serve
```
