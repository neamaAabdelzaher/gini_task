gini integration assiement

1- install lrarvel 11 project
composer create-project --prefer-dist laravel/laravel:^11.0 gini_task
cd gini_task
php artisan key:generate 

.env file setting 
php artisan migrate 

2-database 
gini_categories table
products table

3-create models
php artisan make:model GiniCategory 
php artisan make:model Product 


4-giniApiService
php artisan make:class Services/GiniApiService

add gini app key and gini base url at .env
then handel them at config /services.php

5-create gini controller
php artisan make:controller CategoryGiniController

to handel fetching cats and subcats from gini api to local data base 
(handel sync router at web.php)


6- stoteProductRequest & product controller 

php artisan make:controller ProductController
php artisan make:request SroteProductRequest =>validate data 
function create : to show form to create the product 

function store:handel store datalocally, send it to gini and return with id to be saved at the local database 
(handel product router at web.php)


7- create seeder for gini categories and products for testing
php artisan make:seeder GiniCategoriesSeeder
php artisan make:seeder PdoductSeeder
to run =>php artisan db:seed








