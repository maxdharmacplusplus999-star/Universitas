<?php

function connectDatabase(): PDO
{
    $password = 'ndelik';
    return new PDO('mysql:host=localhost;dbname=universitas;charset=utf8mb4',
        'root', $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
}
