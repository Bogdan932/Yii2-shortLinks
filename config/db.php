<?php

$configFile = __DIR__ . '/dev.php';

if (file_exists($configFile)) {
    $config = require($configFile);
} else {
    $config = [];
}

return [
    'class' => 'yii\db\Connection',
    'dsn' => 'mysql:host=localhost;dbname=shortLinks',
    'username' => '',
    'password' => '',
    'charset' => 'utf8',

    // Schema cache options (for production environment)
    //'enableSchemaCache' => true,
    //'schemaCacheDuration' => 60,
    //'schemaCache' => 'cache',

    ...$config,
];
