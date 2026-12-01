<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

unset($_SESSION['errors'], $_SESSION['old']);
?>


<!DOCTYPE html>
<html>

<head>
  <title>Publicar oferta</title>
  <link rel="stylesheet" href="../../styles/style.css">
</head>

<body>
  <?php
  $path = "./";
  require_once '../../assets/shared/header.php';

  if ($_SESSION['rol'] != "empresa") {
    header("Location: ../../index.php");
    exit();
  }
  ?>

  <div class="form-container">
    <div class="form-header">
      <h2>Publicar oferta</h2>
      <p>Emplena el formulari per publicar una oferta de treball a la borsa.</p>
    </div>

    <?php if (isset($errors['database'])): ?>
      <div class="alert-danger">
        <?= htmlspecialchars($errors['database']) ?>
      </div>
    <?php endif; ?>

    <form class="custom-form" method="POST" action="../../../backend/validations/validatePublicarOferta.php">
      <input type="hidden" name="tokenSecret" value="<?= htmlspecialchars($_SESSION['tokenSecret'] ?? '') ?>">

      <div class="form-group">
        <label for="title">Títol: <span class="required">*</span></label>
        <input type="text" id="title" name="title" class="form-control" required
          value="<?= htmlspecialchars($old['title'] ?? '') ?>" />
        <?php if (isset($errors['title'])): ?>
          <span class="error-msg"><?= $errors['title'] ?></span>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label for="sector">Sector: <span class="required">*</span></label>
        <input type="text" id="sector" name="sector" class="form-control" required
          value="<?= htmlspecialchars($old['sector'] ?? '') ?>" />
        <?php if (isset($errors['sector'])): ?>
          <span class="error-msg"><?= $errors['sector'] ?></span>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label for="description">Descripció: <span class="required">*</span></label>
        <textarea id="description" name="description" class="form-control" required><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
        <?php if (isset($errors['description'])): ?>
          <span class="error-msg"><?= $errors['description'] ?></span>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label for="date">Data limit: <span class="required">*</span></label>
        <input type="date" id="limitDate" name="limitDate" class="form-control" required
          value="<?= htmlspecialchars($old['limitDate'] ?? '') ?>" />
        <?php if (isset($errors['limitDate'])): ?>
          <span class="error-msg"><?= $errors['limitDate'] ?></span>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label for="text">Ubicació: <span class="required">*</span></label>
        <input type="text" id="location" name="location" class="form-control" required
          value="<?= htmlspecialchars($old['location'] ?? '') ?>" />
        <?php if (isset($errors['location'])): ?>
          <span class="error-msg"><?= $errors['location'] ?></span>
        <?php endif; ?>
      </div>

      <div class="form-actions">
        <a href="../../index.php"><button type="button" class="button secondary">Cancel·lar</button></a>
        <button type="submit" class="button primary">Desar dades</button>
      </div>
    </form>
  </div>

  <?php
  require_once '../../assets/shared/footer.php';
  ?>

</body>

</html>