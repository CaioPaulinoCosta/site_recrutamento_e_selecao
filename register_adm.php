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

  <style>
    .hidden {
      display: none;
    }
  </style>
</head>

<body>

<div class="index-default">
<?php include('templates/register_adm/register_default.php') ?>
</div>

<div class="min-width-576-98">
<?php include('templates/register_adm/register_576px.php')?>
</div>

<div class="min-width-768">
<?php include('templates/register_adm/register_768px.php')?>
</div>

<div class="min-width-992">
<?php include('templates/register_adm/register_992px.php')?>
</div>

</body>

<script>
    function checkPassword() {
      const password = document.getElementById('password').value;
      const lengthRequirement = document.getElementById('lengthRequirement');
      const numberRequirement = document.getElementById('numberRequirement');
      const specialCharRequirement = document.getElementById('specialCharRequirement');
      const passwordRequirements = document.getElementById('passwordRequirements');

      lengthRequirement.style.display = password.length >= 6 ? 'none' : 'block';
      numberRequirement.style.display = /\d/.test(password) ? 'none' : 'block';
      specialCharRequirement.style.display = /[!@#$%^&*(),.?":{}|<>]/.test(password) ? 'none' : 'block';

      passwordRequirements.classList.remove('hidden');
    }

    function validatePassword() {
      const password = document.getElementById('password').value;
      
      if (password.length < 6 || !/\d/.test(password) || !/[!@#$%^&*(),.?":{}|<>]/.test(password)) {
        alert('A senha não é válida. Certifique-se de ter pelo menos 6 caracteres, um número e um caractere especial.');
        return false;
      }
      
      return true;
    }

    function verificarTelefone() {
      var telefone = document.getElementById('telefone').value;
      var regexTelefone = /^\([0-9]{2}\) [0-9]{4,5}-[0-9]{4}$/;
      
    }

    function formatarTelefone() {
            var input = document.getElementById('telefone');
            var numero = input.value;

            // Remove todos os caracteres não numéricos
            numero = numero.replace(/\D/g, '');

            // Formata o número no padrão (11)99999-9999
            if (numero.length <= 10) {
                numero = numero.replace(/(\d{2})(\d{4})(\d{4})/, '($1)$2-$3');
            } else {
                numero = numero.replace(/(\d{2})(\d{5})(\d{4})/, '($1)$2-$3');
            }

            input.value = numero;
        }
  </script>

<!-- BOOTSTRAP DO PROJETO (js) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
<!-- FONTAWESOME DO PROJETO -->
<script src="https://kit.fontawesome.com/e4264bec92.js" crossorigin="anonymous"></script>
<!-- JS DO PROJETO -->
<script src="js/script.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</html>