<?php
$opciones_pdo = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES => false,
];
try {
  $bd = new PDO(
    'mysql:host=localhost;dbname=crm_gimnasio;charset=utf8mb4',
    'root','',$opciones_pdo
  );
} catch (PDOException $e) { exit('Error de conexión: '.$e->getMessage()); }
