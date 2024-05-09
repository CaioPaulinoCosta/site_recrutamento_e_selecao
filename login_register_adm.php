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
    <div class="container-fluid login-register d-flex align-items-center justify-content-center">
        <div class="row form-menu d-flex">
<div class="col-12 msg <?= $flassMessage["type"] ?>" style="height: 30px;">
<?php if (!empty($flassMessage["msg"])) : ?>
            <p><?= $flassMessage["msg"] ?></p>
    <?php endif; ?>
</div>
            <div class="col-7 ps-5 pt-3">
                <img class="img-fluid" src="imgs/pplogo-text.svg" alt="logo-text" width="124px">
            </div>
            <div class="col-7 p-3">
                <img class="img-fluid" src="imgs/recrutamento-e-selecao.png" alt="form-img">
            </div>
            <div class="col-5 div1">
                <h2 class="text-center bold">Bem Vindo(a)!</h2>
                <small><p class="text-center" style="color: #807F83;">Preencha o formulário abaixo para criar sua conta <br> ou <br> Se já possui uma conta, clique em “Entrar”</p></small>
                <form action="<?= $BASE_URL ?>auth_process.php" method="POST">
                        <input type="hidden" name="type" value="login-admin">
                <div class="row p-4">
                    <div class="col-6">
                        <label for="" id="sigup-label">Nome</label>
                        <input type="text" class="form-control signup-input" id="name-input" name="name">
                    </div>
                    <div class="col-6">
                        <label for="" id="sigup-label">Sobrenome</label>
                        <input type="text" class="form-control signup-input" id="lastname-input" name="lastname">
                    </div>
                    <div class="col-6 mt-2">
                        <label for="" id="sigup-label">Telefone</label>
                        <input type="text" class="form-control signup-input" id="phone-input" oninput="formatPhoneNumber()" maxlength="15" name="phone">
                    </div>
                    <div class="col-6 mt-2">
                        <label for="" id="sigup-label">Cidade</label>
                        <input type="text" class="form-control signup-input" id="city-input" name="adress">
                    </div>
                    <div class="col-12 mt-2">
                        <label for="" id="sigup-label">Email</label>
                        <input type="text" class="form-control signup-input" id="email-input" oninput="validateEmail()" name="email">
                        <span id="emailValidationMessage"></span>
                    </div>
                    <div class="col-12 mt-2">
                        <label for="" id="sigup-label">Senha</label>
                        <input type="password" class="form-control signup-input" id="password-input" name="password">
                    </div>
                    <div class="col-12 mt-2">
                        <label for="" id="sigup-label">Confirmar Senha</label>
                        <input type="password" class="form-control signup-input" id="confirmpassword-input" name="confirmpassword">
                    </div>
                    <div class="col mt-3">
                        <button type="submit" class="btn" id="btn-register">Registrar</button>
                    </div>
                    <div class="col mt-3">
                    <p class="text-center" style="color: #807F83;">· ou ·</p>
                    </div>
                    <div class="col mt-3">
                        <button type="button" class="btn" id="btn-register" onclick="toggleDiv()">Entrar</button>
                    </div>
                </div>
                </form>
            </div>
            <div class="col-5 div2" style="margin-top: 100px;">
                <h2 class="text-center bold">Bem Vindo de volta!</h2>
                <small><p class="text-center" style="color: #807F83;">Preencha o formulário abaixo para acessar sua conta<br>ou<br>Se ainda não criou uma clique em “Registrar”</p></small>
                <form action="<?= $BASE_URL ?>auth_process.php" method="POST">
                        <input type="hidden" name="type" value="login-admin">
                <div class="row p-4">
                    <div class="col-12">
                        <label for="" id="sigup-label">Email</label>
                        <input type="text" class="form-control signup-input" id="email-input" name="email">
                    </div>
                    <div class="col-12 mt-3">
                        <label for="" id="sigup-label">Senha</label>
                        <input type="password" class="form-control signup-input" id="password-input" name="password">
                    </div>
                    <div class="col mt-3">
                        <button type="submit" class="btn" id="btn-register">Entrar</button>
                    </div>
                    <div class="col mt-3">
                    <p class="text-center" style="color: #807F83;">· ou ·</p>
                    </div>
                    <div class="col mt-3">
                        <button type="button" class="btn" id="btn-register" onclick="toggleDiv()">Registrar</button>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</body>

<script>
        function formatPhoneNumber() {
            const phoneInput = document.getElementById("phone-input");
            let phoneNumber = phoneInput.value.replace(/\D/g, ''); // Remove caracteres não numéricos
          
            // Formatação do número de telefone com DDD
            if (phoneNumber.length > 2) {
                phoneNumber = `(${phoneNumber.slice(0, 2)}) ${phoneNumber.slice(2)}`;
            }
            if (phoneNumber.length > 10) {
                phoneNumber = `${phoneNumber.slice(0, 10)}-${phoneNumber.slice(10)}`;
            }
          
            phoneInput.value = phoneNumber;
        }

        // Função para validar a quantidade de dígitos
        function validateLength() {
            const phoneInput = document.getElementById('phone-input');
            const errorMessage = document.getElementById('error-msg');
            const maxLength = parseInt(phoneInput.getAttribute('maxlength'));

            if (phoneInput.value.length > maxLength) {
                phoneInput.value = phoneInput.value.slice(0, maxLength);
            }

            errorMessage.textContent = '';
        }

        // Event listeners para formatação e validação
        const phoneInput = document.getElementById('phone-input');
        phoneInput.addEventListener('input', formatPhone);
        phoneInput.addEventListener('input', validateLength);

        function toggleDiv() {
      var div1 = document.querySelector('.div1');
      var div2 = document.querySelector('.div2');

      if (div1.style.display === 'none') {
        div1.style.display = 'block';
        div2.style.display = 'none';
        localStorage.setItem('lastShownDiv', 'div1');
      } else {
        div1.style.display = 'none';
        div2.style.display = 'block';
        localStorage.setItem('lastShownDiv', 'div2');
      }
    }

    // Verificar se há uma última div exibida e mostrá-la
    var lastShownDiv = localStorage.getItem('lastShownDiv');
    if (lastShownDiv === 'div2') {
      toggleDiv();
    } else {
      document.querySelector('.div1').style.display = 'block';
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