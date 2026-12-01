<?php
// backend-api/config/database.php

// Paràmetres de connexió a la base de dades MySQL / MariaDB
$host     = 'localhost';
$db       = 'borsa_treball'; // Assegura't que aquest és el nom exacte de la teva BD
$user     = 'root';          // Usuari per defecte a XAMPP
$pass     = '';              // Contrasenya per defecte a XAMPP (buida)
$charset  = 'utf8mb4';

// Data Source Name (DSN)
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// Opcions de configuració de PDO
$options = [
  // Llençar excepcions si hi ha errors SQL (ideal per a blocs try/catch)
  PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,

  // Retornar els resultats com a arrays associatius (ex: $fila['titol'])
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

  // Desactivar la simulació de consultes preparades per a més seguretat
  PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
  // Instància global de PDO
  $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
  // Si la connexió falla, tornem un error 500 en JSON
  header('Content-Type: application/json; charset=UTF-8');
  http_response_code(500);
  echo json_encode([
    "status"  => "error",
    "message" => "Error de connexió a la base de dades: " . $e->getMessage()
  ]);
  exit;
}
