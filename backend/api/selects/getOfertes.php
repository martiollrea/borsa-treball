<?php
require_once '../corsHelper.php';
require_once '../../configs/DataBaseConnection.php';
require_once '../authHelper';

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Mètode no permès. Fes servir GET."]);
    exit;
}
$user = requerir_autenticacio();

try {
    $query = "SELECT * FROM ofertes WHERE estat = :estatoferta AND data_limit >= :dataAvui ORDER BY data_publicacio DESC";
    $stmt = $pdo->prepare($query);
    $avui = date("Y-m-d");
    $stmt->execute([
        ':estatoferta' => 'oberta',
        ':dataAvui' => $avui
    ]);
    $ofertes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    http_response_code(200); // 200 OK
    echo json_encode([
        "status"      => "success",
        "total"     => count($ofertes),
        "ofertes"    => $ofertes
    ]);
} catch (Exception $ex) {
    http_response_code(500); // 200 OK
    echo json_encode([
        "status"      => "Error",
        "message"     => "Error de la BBDD"
    ]);
}
