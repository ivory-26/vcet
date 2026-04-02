<?php

$pdo = new PDO('mysql:host=127.0.0.1;port=3306', 'root', 'root@123');
$pdo->exec('CREATE DATABASE IF NOT EXISTS vcet');
echo "Database ready.\n";
