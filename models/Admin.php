<?php

  class Admin {

    public $id;
    public $name;
    public $lastname;
    public $email;
    public $password;
    public $image;
    public $token;

    public function getFullName($admin) {
      return $admin->name . " " . $admin->lastname;
    }

    public function getId($admin){
      return $admin->id;
    }

    public function generateToken() {
      return bin2hex(random_bytes(50));
    }
    
    public function generatePassword($password) {
      return password_hash($password, PASSWORD_DEFAULT);
    }

    public function imageGenerateName() {
      return bin2hex(random_bytes(60)) . ".jpg";
    }

  }

  interface AdminDAOInterface {

    public function buildAdmin($data);
    public function create(Admin $admin, $authAdmin = false);
    public function imgUpdate(Admin $admin, $redirect = true);
    public function update(Admin $admin, $redirect = true);
    public function verifyToken($protected = false);
    public function setTokenToSession($token, $redirect = true);
    public function authenticateAdmin($email, $password);
    public function findByEmail($email);
    public function findById($id);
    public function findByToken($token);
    public function destroyToken();
    public function changePassword(Admin $admin);
  }