<?php
require_once("templates/header.php");

// Verifica se usuário está autenticado
require_once("models/Job.php");
require_once("dao/JobDAO.php");
require_once("dao/ApplicationDAO.php");
require_once("dao/UserDAO.php");

$id = filter_input(INPUT_GET, "id");

$job;

$jobDao = new JobDAO($conn, $BASE_URL);

$applicationDao = new ApplicationDAO($conn, $BASE_URL);
$userDao = new UserDAO($conn, $BASE_URL);

$userData = $userDao->verifyToken(false);

if (empty($id)) {

    $message->setMessage("A candidatura não foi encontrada!", "error", "index.php");
} else {

    $job = $jobDao->findById($id);

    if (!$job) {

        $message->setMessage("A candidatura não foi encontrada!", "error", "index.php");
    }
}

if (empty($id_user)) {

    if (!empty($userData)) {

        $id_user = $userData->id;
    } else {

        $message->setMessage("Usuário não encontrado!", "error", "index.php");
    }
} else {

    $userData = $userDao->findById($id_user);

    // Nao encontrou usuario
    if (!$userData) {
        $message->setMessage("Usuário não encontrado!", "error", "index.php");
    }
}

$savedApplication = $applicationDao->saveUserApplication($userData->id);
$userSavedAppliction = $applicationDao->getUserApplications($userData->id);

?>

<?php if ($userData) : ?>

<div class="index-default">
<?php include('templates/application/application_default.php')?>
</div>

<div class="min-width-576-98">
<?php include('templates/application/application_576px.php')?>
</div>

<div class="min-width-768">
<?php include('templates/application/application_768px.php')?>
</div>

<div class="min-width-992">
<?php include('templates/application/application_992px.php')?>
</div>

<?php endif ?>

<?php
require_once("templates/footer.php");
?>