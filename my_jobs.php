<?php
require_once("templates/header.php");

require_once("models/Admin.php");
require_once("dao/AdminDAO.php");
require_once("dao/JobDAO.php");

$admin = new Admin();
$adminDao = new AdminDao($conn, $BASE_URL);
$jobDao = new JobDAO($conn, $BASE_URL);

$adminData = $adminDao->verifyToken(true);

$adminJobs = $jobDao->getJobsByAdminId($adminData->id);

$id_adm = filter_input(INPUT_GET, "id");

if (empty($id_adm)) {

    if (!empty($adminData)) {

        $id_adm = $adminData->id;
    } else {

        $message->setMessage("Usuário não encontrado!", "error", "index.php");
    }
} else {

    $adminData = $adminDao->findById($id_adm);

    // Nao encontrou usuario
    if (!$adminData) {
        $message->setMessage("Usuário não encontrado!", "error", "index.php");
    }
}
?>

<?php if ($adminData) : ?>

<div class="index-default">
<?php include('templates/my_jobs/my_jobs_default.php')?>
</div>

<div class="min-width-576-98">
<?php include('templates/my_jobs/my_jobs_576px.php')?>
</div>

<div class="min-width-768">
<?php include('templates/my_jobs/my_jobs_768px.php')?>
</div>

<div class="min-width-992">
<?php include('templates/my_jobs/my_jobs_992px.php')?>
</div>

<?php endif ?>


<?php
require_once("templates/footer.php");
?>