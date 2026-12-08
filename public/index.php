<?php
require __DIR__ . '/../vendor/autoload.php'; 

Flight::route('/', function () {
    echo 'Bonjour depuis La Cuillère (FlightPHP) !';
});

Flight::start();