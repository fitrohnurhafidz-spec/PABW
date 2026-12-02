<?php

$config = require __DIR__ . '/config.php';
echo htmlspecialchars($config['APP_NAME'], ENT_QUOTES, 'UTF-8');
