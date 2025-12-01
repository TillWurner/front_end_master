<?php
// Ejemplo de dashboard (opcional)
$data = @file_get_contents('https://jsonplaceholder.typicode.com/posts');
$content = "<h1>Dashboard</h1><pre>" . htmlspecialchars($data) . "</pre>";

include __DIR__ . '/layout.php';
