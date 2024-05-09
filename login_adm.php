<?php

require_once("config/db.php");
require_once("config/globals.php");
require_once("models/Message.php");

$message = new Message($BASE_URL);

$flassMessage = $message->getMessage();

if (!empty($flassMessage["msg"])) {
    // Limpar a mensagem
    $message->clearMessage();
}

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

<div class="index-default">
<?php include('templates/login_adm/login_default.php')?>
</div>

<div class="min-width-576-98">
<?php include('templates/login_adm/login_576px.php')?>
</div>

<div class="min-width-768">
<?php include('templates/login_adm/login_768px.php')?>
</div>

<div class="min-width-992">
<?php include('templates/login_adm/login_992px.php')?>
</div>


</body>

<!-- BOOTSTRAP DO PROJETO (js) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
<!-- FONTAWESOME DO PROJETO -->
<script src="https://kit.fontawesome.com/e4264bec92.js" crossorigin="anonymous"></script>
<!-- JS DO PROJETO -->
<script src="js/script.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</html>