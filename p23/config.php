<?php

$config = parse_ini_file(__DIR__ . '/.env');

if ($config === false) {
    throw new RuntimeException('Unable to load application configuration.');
}

return $config;
