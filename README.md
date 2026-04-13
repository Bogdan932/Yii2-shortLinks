### Local Setup
Create Mysql database with name `shortLinks`

Create file `config/dev.php` and put your `DB_USERNAME` and `DB_PASSWORD`:

```php
<?php

return [
    'dsn' => 'mysql:host=localhost;dbname=shortLinks',
    'username' => 'DB_USERNAME',
    'password' => 'DB_PASSWORD',
];
```

Install Composer packages:

~~~
composer install
~~~

Run migrations:

~~~
php yii migrate/up
~~~

Start web server command and open `http://localhost:8080/` in your browser:

~~~
php yii serve
~~~
