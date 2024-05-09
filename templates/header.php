<?php

require_once("config/db.php");
require_once("config/globals.php");
require_once("models/Message.php");
require_once("dao/UserDAO.php");
require_once("dao/AdminDAO.php");

$message = new Message($BASE_URL);

$flassMessage = $message->getMessage();

if (!empty($flassMessage["msg"])) {
    // Limpar a mensagem
    $message->clearMessage();
}

$userDao = new UserDAO($conn, $BASE_URL);
$adminDao = new AdminDAO($conn, $BASE_URL);

$userData = $userDao->verifyToken(false);
$adminData = $adminDao->verifyToken(false);

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patrícia Paulino - Recrutamento e Seleção</title>
    <!-- CSS DO PROJETO -->
    <link rel="stylesheet" href="css/style.css">
    <!-- BOOTSTRAP DO PROJETO (css) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>

<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top" id="nav">
  <div class="container-fluid">
    <a href="<?= $BASE_URL ?>index.php">  <img src="<?= $BASE_URL ?>imgs/pplogo.svg" alt="Patrícia Paulino - Recrutamento & Seleção" width="42"></a>
    <button class="navbar-toggler" id="header-menu" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span style="color: #025959;"><i class="fa-solid fa-bars"></i></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
      <?php if ($adminData) : ?>
        <li class="nav-item d-flex align-items-center">
          <a class="nav-link" href="<?= $BASE_URL ?>index.php">Home</a>
        </li>
        <li class="nav-item d-flex align-items-center">
          <a class="nav-link" href="#">Serviços</a>
        </li>
        <li class="nav-item d-flex align-items-center">
          <a class="nav-link" href="<?= $BASE_URL ?>jobs.php">Vagas</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          <div class="navbar-profile" style="background-image: url('<?= $BASE_URL ?>imgs/adms/<?= $adminData->image ?>');"></div>
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="<?= $BASE_URL ?>profile_adm.php">Perfil</a></li>
            <li><a class="dropdown-item" href="<?= $BASE_URL ?>users_hub.php">Usuários</a></li>
            <li><a class="dropdown-item" href="<?= $BASE_URL ?>applications_hub.php">Currículos</a></li>
            <li><a class="dropdown-item" href="<?= $BASE_URL ?>my_jobs.php">Minhas Vagas</a></li>
            <li><a class="dropdown-item" href="<?= $BASE_URL ?>logout.php">Sair</a></li>
          </ul>
        </li>
        <?php elseif ($userData) : ?>
        <?php if ($userData->image == ""): $userData->image = "user.jpg"; ?>
        <?php endif ?>
        <li class="nav-item d-flex align-items-center">
          <a class="nav-link" href="<?= $BASE_URL ?>index.php">Home</a>
        </li>
        <li class="nav-item d-flex align-items-center">
          <a class="nav-link" href="<?= $BASE_URL ?>services.php">Serviços</a>
        </li>
        <li class="nav-item d-flex align-items-center">
          <a class="nav-link" href="<?= $BASE_URL ?>jobs.php">Vagas</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          <div class="navbar-profile" style="background-image: url('<?= $BASE_URL ?>imgs/users/<?= $userData->image ?>');"></div>
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="<?= $BASE_URL ?>profile.php">Perfil</a></li>
            <li><a class="dropdown-item" href="<?= $BASE_URL ?>saved_jobs.php">Minhas Vagas</a></li>
            <li><a class="dropdown-item" href="<?= $BASE_URL ?>logout.php">Sair</a></li>
          </ul>
        </li>
        <?php else: ?>
            <li class="nav-item d-flex align-items-center">
          <a class="nav-link" href="<?= $BASE_URL ?>index.php">Home</a>
        </li>
        <li class="nav-item d-flex align-items-center">
          <a class="nav-link" href="<?= $BASE_URL ?>services.php">Serviços</a>
        </li>
            <li class="nav-item">
          <a class="nav-link" href="<?= $BASE_URL ?>login.php">Entrar</a>
        </li>
        <?php endif ?>
      </ul>
    </div>
  </div>
</nav>
<?php if(!empty($flassMessage["msg"])): ?>
    <div class="msg-container">
      <p class="msg <?= $flassMessage["type"] ?>"><?= $flassMessage["msg"] ?></p>
    </div>
  <?php endif; ?>