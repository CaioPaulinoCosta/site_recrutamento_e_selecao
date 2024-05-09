<?php
require_once("templates/header.php");
require_once("models/Admin.php");
require_once("dao/AdminDAO.php");
require_once("dao/UserDAO.php");

$admin = new Admin();
$adminDao = new AdminDAO($conn, $BASE_URL);
$userDao = new UserDAO($conn, $BASE_URL);

$id = filter_input(INPUT_GET, "id");

if (empty($id)) {

    if (!empty($adminData)) {

        $id = $adminData->id;
    } else {

        $message->setMessage("Usuário não encontrado!", "error", "index.php");
    }
} else {

    $adminData = $adminDao->findById($id);

    // Nao encontrou usuario
    if (!$adminData) {
        $message->setMessage("Usuário não encontrado!", "error", "index.php");
    }
}

$fullName = $admin->getFullName($adminData);

$allUsers = $userDao->findAllUsers();

if ($adminData->image == "") {
    $adminData->image = "admin.png";
}
?>

<?php if ($adminData) : ?>

  <div class="index-default">
<?php include('templates/user_hub/user_hub_default.php')?>
</div>

<div class="min-width-576-98">
<?php include('templates/user_hub/user_hub_576px.php')?>
</div>

<div class="min-width-768">
<?php include('templates/user_hub/user_hub_768px.php')?>
</div>

<div class="min-width-992">
<?php include('templates/user_hub/user_hub_992px.php')?>
</div>

<?php endif ?>

<?php
require_once("templates/footer.php");
?>