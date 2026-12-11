<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$endpoint = "/inserts/insertOferta.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $tokenPost = $_POST['tokenSecret'] ?? '';
  $tokenSession = $_SESSION['tokenSecret'] ?? '';
  $errors = [];

  if (empty($tokenPost) || !hash_equals($tokenSession, $tokenPost)) {
    header("Location: ../../frontend/pages/forms/publicar-oferta.php?error=" . urlencode("Petició no vàlida o token expirat"));
    exit();
  }

  $title = trim($_POST["title"] ?? '');
  $description = trim($_POST["description"] ?? '');
  $sector = trim($_POST["sector"] ?? '');
  $limitDate = trim($_POST["limitDate"] ?? '');
  $location = trim($_POST["location"] ?? '');

  if (empty($title)) {
    $errors['title'] = "El títol és obligatori.";
  }

  if (empty($description)) {
    $errors['description'] = "La descripció és obligatoria.";
  }

  if (empty($sector)) {
    $errors['sector'] = "El sector és obligatori.";
  }

  if (empty($limitDate)) {
    $errors['limitDate'] = "La data límit és obligatoria.";
  } elseif (new DateTime($limitDate) <= new DateTime('today')) {
    $errors['limitDate'] = "La data límit no pot ser anterior al dia actual";
  }

  if (empty($location)) {
    $errors['location'] = "Afegiu una ubicació de treball";
  }

  if (!empty($errors)) {
    $_SESSION['errors'] = $errors;

    $_SESSION['old'] = [
      'title' => $title,
      'description' => $description,
      'sector' => $sector,
      'limitDate' => $limitDate,
      'location' => $location
    ];

    header("Location: ../../frontend/pages/forms/publicar-oferta.php");
    exit();
  }

  $dataPublicacio = date('Y-m-d H:i:s');
  $status = 'oberta';

  $dades = [
    "title"           => $title,
    "description"     => $description,
    "sector"          => $sector,
    "location"        => $location,
    "publicationDate" => $dataPublicacio,
    "limitDate"       => $limitDate,
    "status"          => $status,
  ];

  // TOT CORRECTE
  require_once '../api/apiHelper.php';
  $respostaApi = fer_peticio_api($endpoint, "POST", $dades, $_SESSION["tokenSecret"]);

  if ($respostaApi["code"] === 201 && isset($respostaApi["body"])) {

    $body = $respostaApi["body"];

    $ofertaId = $body["ofertaId"];

    //passar a la pagina de la oferta retornada
    header("Location: ../../frontend/index.php?insert=success");
    exit();
  } else {
    header("Location: ../../frontend/pages/forms/publicar-oferta.php?error=" . urlencode("Informació incorrecta"));
    exit();
  }
} else {
  header("Location: ../../frontend/pages/forms/publicar-oferta.php");
  exit();
}
