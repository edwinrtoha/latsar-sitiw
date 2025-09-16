(
    php artisan migrate:fresh
    php artisan shield:install
    php artisan shield:generate --all
    php artisan make:filament-user
    php artisan shield:super-admin
    php artisan db:seed --class=EmployeeSeeder
    php artisan db:seed --class=GenerateWorkflow
)