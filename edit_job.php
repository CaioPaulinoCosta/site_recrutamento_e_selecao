<?php
require_once("templates/header.php");

require_once("models/Admin.php");
require_once("dao/AdminDAO.php");
require_once("dao/JobDAO.php");

$admin = new Admin();
$adminDao = new AdminDao($conn, $BASE_URL);
$jobDao = new JobDAO($conn, $BASE_URL);

$adminJobs = $jobDao->getJobsByAdminId($adminData->id);

$adminData = $adminDao->verifyToken(true);

$id = filter_input(INPUT_GET, "id");

if(empty($id)) {

  $message->setMessage("A vaga não foi encontrada!", "error", "index.php");

} else {

  $job = $jobDao->findById($id);

  // Verifica se o filme existe
  if(!$job) {

    $message->setMessage("A vaga não foi encontrada!", "error", "index.php");

  }

}
?>
<div class="index-default">
<?php include('templates/edit_job/edit_job_default.php')?>
</div>

<div class="min-width-576-98">
<?php include('templates/edit_job/edit_job_576px.php')?>
</div>

<div class="min-width-768">
<?php include('templates/edit_job/edit_job_768px.php')?>
</div>

<div class="min-width-992">
<?php include('templates/edit_job/edit_job_992px.php')?>
</div>

<?php
require_once("templates/footer.php");
?>