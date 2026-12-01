<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$endpoint = "/selects/getUsuari.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST["username"] ?? '';
  $password = $_POST["password"] ?? '';

  if (empty($username) || empty($password)) {
    header("Location: login.php?error=Empleneu tots els camps");
    exit();
  }

  $dades = ["username" => $username, "password" => $password];

  require_once '../api/apiHelper.php';

  $respostaApi = fer_peticio_api($endpoint, "POST", $dades);

  if ($respostaApi["code"] === 200 && isset($respostaApi["body"])) {

    $body = $respostaApi["body"];

    $_SESSION['rol'] = $body["rol"];
    $_SESSION['username'] = $body["username"];
    $_SESSION['tokenSecret'] = $body["token"];
    $_SESSION['id'] = $body["id"];

    header("Location: ../../frontend/index.php");
    exit();
  } else {
    // DIAGNÒSTIC TEMPORAL:
    echo "<pre>";
    var_dump($respostaApi);
    var_dump("Body:" . $respostaApi["body"]);
    echo "</pre>";
    exit();
    // header("Location: ../../frontend/pages/forms/login.php?error=" . urlencode("Credencials Incorrectes"));
    // exit();
  }
} else {
  header("Location: ../../frontend/pages/forms/login.php");
  exit();
}
