<?php
require_once '../corsHelper.php';
require_once __DIR__ . '../../configs/DataBaseConnection.php';
require_once '../authHelper.php';



header('Content-Type: application/json; charset=UTF-8');

// Només acceptem el mètode POST per al Login
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(["status" => "error", "message" => "Mètode no permès. Fes servir POST."]);
  exit;
}

// 1. Llegim el text JSON enviat pel client i el convertim a Array PHP
$input_raw = file_get_contents("php://input");
$dades = json_decode($input_raw, true);

$user = requerir_autenticacio();

if ($user["rol"] !== "empresa") {
  http_response_code(403);
  echo json_encode(["status" => "error", "message" => "No autoritzat"]);
  exit;
}

$empresaId = trim($user['id'] ?? '');
$rol = trim($user["rol"] ?? '');

$title = trim($dades['title'] ?? '');
$description = trim($dades['description'] ?? '');
$sector = trim($dades['sector'] ?? '');
$location = trim($dades['location'] ?? '');
$publicationDate = trim($dades['publicationDate'] ?? '');
$limitDate = trim($dades['limitDate'] ?? '');
$status = trim($dades['status'] ?? '');

// 2. Validem que hagin enviat les dades obligatòries
if (!is_array($dades) && empty($empresaId) && empty($title) && empty($description) && empty($sector) && empty($location) && empty($publicationDate) && empty($limitDate) && empty($status)) {
  http_response_code(400); // 400 Bad Request
  echo json_encode(["status" => "error", "message" => "Dades insuficients"]);
  exit;
}

// 3. Cerquem l'empresa a la Base de Dades
$query = "INSERT INTO ofertes (empresa_id, titol, descripcio, sector, ubicacio, data_publicacio, data_limit, estat) 
        VALUES (
          :empresa_id, 
          :titol, 
          :descripcio, 
          :sector, 
          :ubicacio, 
          :data_publicacio, 
          :data_limit, 
          :estat
        )";
$stmt = $pdo->prepare($query);
$insertion = $stmt->execute([
  ':empresa_id'      => $empresaId,
  ':titol'           => $title,
  ':descripcio'      => $description,
  ':sector'          => $sector,
  ':ubicacio'        => $location,
  ':data_publicacio' => $publicationDate,
  ':data_limit'      => $limitDate,
  ':estat'           => $status,
]);
$ofertaId = $pdo->lastInsertId();

if ($insertion) {
  // 5. ENVIEM LA RESPOSTA JSON AL FRONTEND
  http_response_code(201); // 200 OK
  echo json_encode([
    "status"      => "success",
    "message"     => "Oferta publicada correctament",
    "ofertaId"    => $ofertaId
  ]);
  exit;
}

http_response_code(500);
echo json_encode([
  "status"      => "failure",
  "message"     => "Error, l'oferta no s'ha pogut inserir",
]);
exit;
