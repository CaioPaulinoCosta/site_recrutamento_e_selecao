<?php
require_once("templates/header.php");
require_once("models/Admin.php");
require_once("dao/AdminDAO.php");
require_once("dao/UserDAO.php");
require_once("dao/JobDAO.php");

$admin = new Admin();
$adminDao = new AdminDAO($conn, $BASE_URL);
$userDao = new UserDAO($conn, $BASE_URL);
$jobDao = new JobDAO($conn, $BASE_URL);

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


$latestJobs = $jobDao->getLatestJobs();

$adminJobs = $jobDao->getJobsByAdminId($adminData->id);

if ($adminData->image == "") {
    $adminData->image = "admin.png";
}
?>
<?php if ($adminData) : ?>
   
<div class="index-default">
<?php include('templates/profile_adm/profile_default.php')?>
</div>

<div class="min-width-576-98">
<?php include('templates/profile_adm/profile_576px.php') ?>
</div>

<div class="min-width-768">
<?php include('templates/profile_adm/profile_768px.php')?>
</div>

<div class="min-width-992">
<?php include('templates/profile_adm/profile_992px.php')?>
</div>

<?php endif ?>
<?php
require_once("templates/footer.php");
?>