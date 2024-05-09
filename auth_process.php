<?php

require_once("config/globals.php");
require_once("config/db.php");
require_once("models/User.php");
require_once("models/Message.php");
require_once("dao/UserDAO.php");
require_once("dao/AdminDAO.php");

$message = new Message($BASE_URL);

$userDao = new UserDAO($conn, $BASE_URL);
$AdminDao = new AdminDAO($conn, $BASE_URL);

date_default_timezone_set('America/Sao_Paulo');
setlocale(LC_TIME, 'pt_BR.utf8');

// Resgata o tipo do formulário
$type = filter_input(INPUT_POST, "type");

// Verificação do tipo de formulário
if ($type === "register-admin") {
  $name = filter_input(INPUT_POST, "name");
  $lastname = filter_input(INPUT_POST, "lastname");
  $email = filter_input(INPUT_POST, "email");
  $password = filter_input(INPUT_POST, "password");
  $confirmpassword = filter_input(INPUT_POST, "confirmpassword");

  // Verificação de dados mínimos 
  if ($name && $lastname && $email && $password) {

    // Verificar se as senhas batem
    if ($password === $confirmpassword) {

      // Verificar se o e-mail já está cadastrado no sistema
      if ($AdminDao->findByEmail($email) === false) {

        $admin = new Admin();

        // Criação de token e senha
        $adminToken = $admin->generateToken();
        $finalPassword = $admin->generatePassword($password);

        $admin->name = $name;
        $admin->lastname = $lastname;
        $admin->email = $email;
        $admin->password = $finalPassword;
        $admin->token = $adminToken;

        $auth = true;

        $AdminDao->create($admin, $auth);
      } else {

        // Enviar uma msg de erro, usuário já existe
        $message->setMessage("Usuário já cadastrado, tente outro e-mail.", "error", "back");
      }
    } else {

      // Enviar uma msg de erro, de senhas não batem
      $message->setMessage("As senhas não são iguais.", "error", "back");
    }
  } else {

    // Enviar uma msg de erro, de dados faltantes
    $message->setMessage("Por favor, preencha todos os campos.", "error", "back");
  }
} else if ($type === "register") {

  $name = filter_input(INPUT_POST, "name");
  $lastname = filter_input(INPUT_POST, "lastname");
  $email = filter_input(INPUT_POST, "email");
  $phone = filter_input(INPUT_POST, "phone");
  $adress = filter_input(INPUT_POST, "adress");
  $password = filter_input(INPUT_POST, "password");
  $confirmpassword = filter_input(INPUT_POST, "confirmpassword");

  // Verificação de dados mínimos 
  if ($name && $lastname && $email && $password) {

    // Verificar se as senhas batem
    if ($password === $confirmpassword) {

      // Verificar se o e-mail já está cadastrado no sistema
      if ($userDao->findByEmail($email) === false) {

        $user = new User();

        setlocale(LC_ALL, 'pt_BR.utf8');

        $dataAtual = new DateTime();

        $idioma = 'pt_BR';

        $dateFormatter = new IntlDateFormatter($idioma, IntlDateFormatter::LONG, IntlDateFormatter::NONE);

        $dateFormatter->setPattern("d 'de' MMMM 'de' y");

        $dataFormatada = $dateFormatter->format($dataAtual);

        $currentDate = $dataFormatada;
        $currentTime = date('H:i');

        // Criação de token e senha
        $userToken = $user->generateToken();
        $finalPassword = $user->generatePassword($password);

        $user->name = $name;
        $user->lastname = $lastname;
        $user->email = $email;
        $user->phone = $phone;
        $user->adress = $adress;
        $user->join_date = $currentDate;
        $user->join_time = $currentTime;
        $user->password = $finalPassword;
        $user->token = $userToken;

        $auth = true;

        $userDao->create($user, $auth);
      } else {

        // Enviar uma msg de erro, usuário já existe
        $message->setMessage("Usuário já cadastrado, tente outro e-mail.", "error", "back");
      }
    } else {

      // Enviar uma msg de erro, de senhas não batem
      $message->setMessage("As senhas não são iguais.", "error", "back");
    }
  } else {

    // Enviar uma msg de erro, de dados faltantes
    $message->setMessage("Por favor, preencha todos os campos.", "error", "back");
  }
} else if ($type === "login-admin") {

  $email = filter_input(INPUT_POST, "email");
  $password = filter_input(INPUT_POST, "password");

  // Tenta autenticar usuário
  if ($AdminDao->authenticateAdmin($email, $password)) {

    $message->setMessage("Seja bem-vindo!", "success", "index.php");

    // Redireciona o usuário, caso não conseguir autenticar
  } else {

    $message->setMessage("Usuário e/ou senha incorretos.", "error", "back");
  }
} else if ($type === "login") {

  $email = filter_input(INPUT_POST, "email");
  $password = filter_input(INPUT_POST, "password");

  // Tenta autenticar usuário
  if ($userDao->authenticateUser($email, $password)) {

    $message->setMessage("Seja bem-vindo!", "success", "index.php");

    // Redireciona o usuário, caso não conseguir autenticar
  } else {

    $message->setMessage("Usuário e/ou senha incorretos.", "error", "back");
  }
} else {

  $message->setMessage("Informações inválidas!", "error", "index.php");
}
