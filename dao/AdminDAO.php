<?php

  require_once("models/Admin.php");
  require_once("models/Message.php");

  class AdminDAO implements AdminDAOInterface {

    private $conn;
    private $url;
    private $message;

    public function __construct(PDO $conn, $url) {
      $this->conn = $conn;
      $this->url = $url;
      $this->message = new Message($url);
    }
  
      public function buildAdmin($data) {

        $admin = new Admin();
  
        $admin->id = $data["id"];
        $admin->name = $data["name"];
        $admin->lastname = $data["lastname"];
        $admin->email = $data["email"];
        $admin->password = $data["password"];
        $admin->image = $data["image"];
        $admin->token = $data["token"];
  
        return $admin;

      }
      public function create(Admin $admin, $authAdmin = false) {

        $stmt = $this->conn->prepare("INSERT INTO admin(
            name, lastname, email, password, token
          ) VALUES (
            :name, :lastname, :email, :password, :token
          )");
  
        $stmt->bindParam(":name", $admin->name);
        $stmt->bindParam(":lastname", $admin->lastname);
        $stmt->bindParam(":email", $admin->email);
        $stmt->bindParam(":password", $admin->password);
        $stmt->bindParam(":token", $admin->token);
  
        $stmt->execute();
  
        // Autenticar usuário, caso auth seja true
        if($authAdmin) {
          $this->setTokenToSession($admin->token);
        }

      }
      public function imgUpdate(Admin $admin, $redirect = true) {

        $stmt = $this->conn->prepare("UPDATE admin SET
          image = :image,
          token = :token
          WHERE id = :id
        ");
  
        $stmt->bindParam(":image", $admin->image);
        $stmt->bindParam(":token", $admin->token);
        $stmt->bindParam(":id", $admin->id);
  
        $stmt->execute();
  
        if($redirect) {
  
          // Redireciona para o perfil do usuario
          $this->message->setCleanUpdate("profile_adm.php");
  
        }

      }
      public function update(Admin $admin, $redirect = true) {
        $stmt = $this->conn->prepare("UPDATE admin SET
          name = :name,
          lastname = :lastname,
          email = :email,
          image = :image,
          token = :token
          WHERE id = :id
        ");
  
        $stmt->bindParam(":name", $admin->name);
        $stmt->bindParam(":lastname", $admin->lastname);
        $stmt->bindParam(":email", $admin->email);
        $stmt->bindParam(":image", $admin->image);
        $stmt->bindParam(":token", $admin->token);
        $stmt->bindParam(":id", $admin->id);
  
        $stmt->execute();
  
        if($redirect) {
  
          // Redireciona para o perfil do usuario
          $this->message->setMessage("Dados atualizados com sucesso!", "success", "profile_adm.php");
  
        }
      }
      public function verifyToken($protected = false) {
        if(!empty($_SESSION["token"])) {
  
            // Pega o token da session
            $token = $_SESSION["token"];
    
            $admin = $this->findByToken($token);
    
            if($admin) {
              return $admin;
            } else if($protected) {
    
              // Redireciona usuário não autenticado
              $this->message->setMessage("Faça a autenticação para acessar esta página!", "error", "index.php");
    
            }
    
          } else if($protected) {
    
            // Redireciona usuário não autenticado
            $this->message->setMessage("Faça a autenticação para acessar esta página!", "error", "index.php");
    
          }

      }
      public function setTokenToSession($token, $redirect = true) {
        // Salvar token na session
        $_SESSION["token"] = $token;
  
        if($redirect) {
  
          // Redireciona para o perfil do usuario
          $this->message->setMessage("Seja bem-vindo!", "success", "index.php");
  
        }
      }
      public function authenticateAdmin($email, $password) {
        $admin = $this->findByEmail($email);
  
        if($admin) {
  
          // Checar se as senhas batem
          if(password_verify($password, $admin->password)) {
  
            // Gerar um token e inserir na session
            $token = $admin->generateToken();
  
            $this->setTokenToSession($token, false);
  
            // Atualizar token no usuário
            $admin->token = $token;
  
            $this->update($admin, false);
  
            return true;
  
          } else {
            return false;
          }
  
        } else {
  
          return false;
  
        }
  
      }
      public function findByEmail($email) {
        if($email != "") {
  
            $stmt = $this->conn->prepare("SELECT * FROM admin WHERE email = :email");
    
            $stmt->bindParam(":email", $email);
    
            $stmt->execute();
    
            if($stmt->rowCount() > 0) {
    
              $data = $stmt->fetch();
              $admin = $this->buildAdmin($data);
              
              return $admin;
    
            } else {
              return false;
            }
    
          } else {
            return false;
          }
      }
      public function findById($id) {
        if($id != "") {
  
            $stmt = $this->conn->prepare("SELECT * FROM admin WHERE id = :id");
    
            $stmt->bindParam(":id", $id);
    
            $stmt->execute();
    
            if($stmt->rowCount() > 0) {
    
              $data = $stmt->fetch();
              $admin = $this->buildAdmin($data);
              
              return $admin;
    
            } else {
              return false;
            }
    
          } else {
            return false;
          }
      }
      public function findByToken($token) {
        if($token != "") {
  
            $stmt = $this->conn->prepare("SELECT * FROM admin WHERE token = :token");
    
            $stmt->bindParam(":token", $token);
    
            $stmt->execute();
    
            if($stmt->rowCount() > 0) {
    
              $data = $stmt->fetch();
              $admin = $this->buildAdmin($data);
              
              return $admin;
    
            } else {
              return false;
            }
    
          } else {
            return false;
          }
      }
      public function destroyToken() {
        // Remove o token da session
        $_SESSION["token"] = "";
  
        // Redirecionar e apresentar a mensagem de sucesso
        $this->message->setMessage("Você fez o logout com sucesso!", "success", "index.php");
      }
      public function changePassword(Admin $admin) {
  
        $stmt = $this->conn->prepare("UPDATE admin SET
          password = :password
          WHERE id = :id
        ");
  
        $stmt->bindParam(":password", $admin->password);
        $stmt->bindParam(":id", $admin->id);
  
        $stmt->execute();
  
        // Redirecionar e apresentar a mensagem de sucesso
        $this->message->setMessage("Senha atualizada com sucesso!", "success", "profile_adm.php");
      }
    }
