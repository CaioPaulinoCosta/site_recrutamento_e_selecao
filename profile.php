<?php
require_once("models/User.php");
require_once("templates/header.php");
require_once("dao/UserDAO.php");

$user = new User();

$userDao = new UserDAO($conn, $BASE_URL);

$userData = $userDao->verifyToken(false);

// Recebe id do usuario
$id = filter_input(INPUT_GET, "id");

if (empty($id)) {

    if (!empty($userData)) {

        $id = $userData->id;
    } else {

        $message->setMessage("Usuário não encontrado!", "error", "index.php");
    }
} else {

    $userData = $userDao->findById($id);

    // Nao encontrou usuario
    if (!$userData) {
        $message->setMessage("Usuário não encontrado!", "error", "index.php");
    }
}

$fullName = $user->getFullName($userData);

if ($userData->image == "") {
    $userData->image = "user.jpg";
}
?>

<?php if ($userData) : ?>

<div class="index-default">
<?php include('templates/profile/profile_default.php') ?>
</div>

<div class="min-width-576-98">
<?php include('templates/profile/profile_576px.php')?>
</div>

<div class="min-width-768">
<?php include('templates/profile/profile_768px.php')?>
</div>

<div class="min-width-992">
<?php include('templates/profile/profile_992px.php')?>
</div>

<?php endif ?>

<?php
require_once("templates/footer.php");
?>