<?php
require_once '../corsHelper.php';
require_once '../../configs/DataBaseConnection.php';



header('Content-Type: application/json; charset=UTF-8');

// Clau secreta única del servidor per signar els tokens JWT
define('SECRET_KEY', 'la_teva_clau_secreta_super_segura_12345');

// Només acceptem el mètode POST per al Login
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(["status" => "error", "message" => "Mètode no permès. Fes servir POST."]);
  exit;
}

// 1. Llegim el text JSON enviat pel client i el convertim a Array PHP
$input_raw = file_get_contents("php://input");
$dades = json_decode($input_raw, true);

$username = trim($dades['username'] ?? '');
$password = trim($dades['password'] ?? '');

// 2. Validem que hagin enviat les dades obligatòries
if (empty($username) || empty($password)) {
  http_response_code(400); // 400 Bad Request
  echo json_encode(["status" => "error", "message" => "Cal indicar l'usuari i la contrasenya."]);
  exit;
}

// 3. Cerquem l'empresa a la Base de Dades
$query = "SELECT id, nom_usuari, email, contrasenya_hash, rol FROM usuaris WHERE nom_usuari = :username";
$stmt = $pdo->prepare($query);
$stmt->execute([':username' => $username]);
$usuari = $stmt->fetch(PDO::FETCH_ASSOC);

// 4. Verifiquem credencials (a producció usarem password_verify)
if ($usuari && password_verify($password, $usuari['contrasenya_hash'])) {

  // -------------------------------------------------------------
  // CONSTRUCCIÓ DEL JWT (JSON Web Token)
  // -------------------------------------------------------------

  // A) HEADER (Algoritme i Tipus de Token)
  $header = json_encode(['alg' => 'HS256', 'typ' => 'JWT']);
  $base64Header = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));

  // B) PAYLOAD (Dades reals de l'empresa + Temps d'expiració)
  $payload = json_encode([
    'id'          => $usuari['id'],
    'username'    => $usuari['nom_usuari'],
    'email'       => $usuari['email'],
    'rol'         => $usuari['rol'],
    'exp'         => time() + (60 * 60 * 2) // El token caduca d'aquí a 2 hores
  ]);
  $base64Payload = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($payload));

  // C) SIGNATURA (Unim Header + Payload codificats i signem amb la Clau Secreta)
  $signature = hash_hmac('sha256', $base64Header . "." . $base64Payload, SECRET_KEY, true);
  $base64Signature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));

  // D) TOKEN FINAL (Unió de les 3 parts separades per punts)
  $jwt = $base64Header . "." . $base64Payload . "." . $base64Signature;

  // 5. ENVIEM LA RESPOSTA JSON AL FRONTEND
  http_response_code(200); // 200 OK
  echo json_encode([
    "status"      => "success",
    "message"     => "Login correcte",
    "token"       => $jwt,
    "username"    => $usuari['nom_usuari'],
    "rol"         => $usuari['rol'],
    "id"          => $usuari['id'],
  ]);
  exit;
} else {
  // Si l'email no existeix o la contrasenya no coincideix
  http_response_code(401); // 401 Unauthorized
  echo json_encode([
    "status"  => "error",
    "message" => "Credencials incorrectes."
  ]);
  exit;
}
