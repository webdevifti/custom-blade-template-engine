<?php

require 'vendor/autoload.php';

use FireBlade\Engine;

$engine = new Engine();

$users = ['user1', 'user2', 'user3'];
echo $engine->render('home', [
    'username' => 'Eftekhar',
    'users' => $users
]);
