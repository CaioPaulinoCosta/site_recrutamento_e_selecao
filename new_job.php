<?php
require_once("templates/header.php");

require_once("models/Admin.php");
require_once("dao/AdminDAO.php");

$admin = new Admin();
$adminDao = new AdminDao($conn, $BASE_URL);

$adminData = $adminDao->verifyToken(true);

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
?>

<?php if ($adminData) : ?>
<div class="index-default">
<?php include('templates/new_job/new_job_default.php')?>
</div>

<div class="min-width-576-98">
<?php include('templates/new_job/new_job_576px.php')?>
</div>

<div class="min-width-768">
<?php include('templates/new_job/new_job_768px.php')?>
</div>

<div class="min-width-992">
<?php include('templates/new_job/new_job_992px.php')?>
</div>
<?php endif ?>

<?php
require_once("templates/footer.php");
?>