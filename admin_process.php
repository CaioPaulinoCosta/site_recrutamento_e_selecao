<?php

require_once("config/globals.php");
require_once("config/db.php");
require_once("models/Admin.php");
require_once("models/Message.php");
require_once("dao/AdminDAO.php");

$message = new Message($BASE_URL);

$adminDao = new AdminDAO($conn, $BASE_URL);

// Pega o tipo do formulario
$type = filter_input(INPUT_POST, "type");

// Atualiza o usuario
if ($type === "img-update") {

    // Pega dados do usuario
    $adminData = $adminDao->verifyToken();

    // Cria novo objeto de usuario
    $admin = new Admin();

    // Preenche os dados do usuario

    // Upload da imagem de usuario
    if (isset($_FILES["image"]) && !empty($_FILES["image"]["tmp_name"])) {
        $image = $_FILES["image"];
        $imageTypes = ["image/jpeg", "image/jpg", "image/png"];
        $jpgArray = ["image/jpeg", "image/jpg"];

        // Checagem de tipo de imagem
        if (in_array($image["type"], $imageTypes)) {
            if (in_array($image["type"], $jpgArray)) {
                $imageFile = imagecreatefromjpeg($image["tmp_name"]);
            } else {
                if (getimagesize($image["tmp_name"]) !== false) {
                    $imageFile = imagecreatefrompng($image["tmp_name"]);
                } else {
                    $message->setMessage("Arquivo PNG inválido!", "error", "index.php");
                }
            }

            if ($imageFile) {
                $imageName = $admin->imageGenerateName();
                imagejpeg($imageFile, "./imgs/adms/" . $imageName, 100);
                $adminData->image = $imageName;
            }
        } else {
            $message->setMessage("Tipo inválido de imagem, insira png ou jpg!", "error", "index.php");
        }
    }
    $adminDao->update($adminData);

} else if ($type === "update"){
    // Resgata dados do usuário
    $adminData = $adminDao->verifyToken();

    // Receber dados do post
    $name = filter_input(INPUT_POST, "name");
    $lastname = filter_input(INPUT_POST, "lastname");
    $email = filter_input(INPUT_POST, "email");

    // Criar um novo objeto de usuário
    $admin = new Admin();

    // Preencher os dados do usuário
    $adminData->name = $name;
    $adminData->lastname = $lastname;
    $adminData->email = $email;

    $adminDao->update($adminData);

} else if($type === "changepassword") {

    // Receber dados do post
    $currentpassword = filter_input(INPUT_POST, "currentpassword");
    $password = filter_input(INPUT_POST, "password");
    $confirmpassword = filter_input(INPUT_POST, "confirmpassword");

    // Resgata dados do usuário
    $adminData = $adminDao->verifyToken();
    
    $id = $adminData->id;


    if (password_verify($currentpassword, $adminData->password)) {

        if ($password == $confirmpassword) {
      // Criar um novo objeto de usuário
      $admin = new Admin();

      $finalPassword = $admin->generatePassword($password);

      $admin->password = $finalPassword;
      $admin->id = $id;

      $adminDao->changePassword($admin);
        } else {
            $message->setMessage("As senhas não são iguais!", "error", "back");
        }
    
    } else {
        $message->setMessage("Senha atual incorreta!", "error", "back");
    }

  } else {

    $message->setMessage("Informações inválidas!", "error", "index.php");

  }