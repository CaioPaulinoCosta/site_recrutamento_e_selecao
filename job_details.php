<?php
require_once("templates/header.php");
require_once("dao/UserDAO.php");
require_once("dao/AdminDAO.php");
require_once("dao/JobDAO.php");
require_once("dao/ApplicationDAO.php");

$id = filter_input(INPUT_GET, "id");

$job;

$jobDao = new JobDAO($conn, $BASE_URL);
$userDao = new UserDAO($conn, $BASE_URL);
$adminDao = new AdminDAO($conn, $BASE_URL);
$applicationDao = new ApplicationDao($conn, $BASE_URL);


$userData = $userDao->verifyToken(false);
$adminData = $adminDao->verifyToken(false);

if (empty($id)) {

  $message->setMessage("Nenhuma vaga encontrada!", "error", "index.php");
} else {

  $job = $jobDao->findById($id);

  if (!$job) {

    $message->setMessage("Nenhuma vaga encontrada!", "error", "index.php");
  }
}


if (empty($id_user)) {

  if (!empty($userData)) {

      $id_user = $userData->id;

  } elseif (!empty($adminData)) {

      $id_user = $adminData->id;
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

if ($job->image == "") {
  $job->image = "job_cover.jpg";
}

$adminOwnsJob = false;

if (!empty($adminData)) {

  if ($adminData->id === $job->admins_id) {
    $adminOwnsJob = true;
  }
}
?>


<?php if ($userData) : ?>

<div class="index-default">
<?php include('templates/jobs_details/job_details_default.php') ?>
</div>

<div class="min-width-576-98">
<?php include('templates/jobs_details/job_details_576px.php') ?>
</div>

<div class="min-width-768">
<?php include('templates/jobs_details/job_details_768px.php') ?>
</div>

<div class="min-width-992">
<?php include('templates/jobs_details/job_details_992px.php') ?>
</div>

<!-- Modal default -->
<div class="modal fade" id="jobDetailsDefault" tabindex="-1" aria-labelledby="jobDetailsDefaultLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5 text-success" id="jobDetailsDefaultLabel"><i class="fa-solid fa-circle-check text-success me-1"></i>Currículo já enviado!</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      Você já enviou um currículo para esta vaga!<br><br>
      Nossa equipe irá analisá-lo cuidadosamente e entraremos em contato em breve com uma resposta. Desejamos boa sorte!
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">Entendi</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal 576px -->
<div class="modal fade" id="jobDetails576px" tabindex="-1" aria-labelledby="jobDetails576pxLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5 text-success" id="jobDetails576pxLabel"><i class="fa-solid fa-circle-check text-success me-1"></i>Currículo já enviado!</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      Você já enviou um currículo para esta vaga!<br><br>
      Nossa equipe irá analisá-lo cuidadosamente e entraremos em contato em breve com uma resposta. Desejamos boa sorte!
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">Entendi</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal 768px -->
<div class="modal fade" id="jobDetails768px" tabindex="-1" aria-labelledby="jobDetails768pxLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5 text-success" id="jobDetails768pxLabel"><i class="fa-solid fa-circle-check text-success me-1"></i>Currículo já enviado!</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      Você já enviou um currículo para esta vaga!<br><br>
      Nossa equipe irá analisá-lo cuidadosamente e entraremos em contato em breve com uma resposta. Desejamos boa sorte!
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">Entendi</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal 992px -->
<div class="modal fade" id="jobDetails992px" tabindex="-1" aria-labelledby="jobDetails992pxLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5 text-success" id="jobDetails992pxLabel"><i class="fa-solid fa-circle-check text-success me-1"></i>Currículo já enviado!</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      Você já enviou um currículo para esta vaga!<br><br>
      Nossa equipe irá analisá-lo cuidadosamente e entraremos em contato em breve com uma resposta. Desejamos boa sorte!
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">Entendi</button>
      </div>
    </div>
  </div>
</div>

<?php elseif ($adminData) : ?>

  <div class="index-default">
<?php include('templates/jobs_details/job_details_default.php') ?>
</div>

<div class="min-width-576-98">
<?php include('templates/jobs_details/job_details_576px.php') ?>
</div>

<div class="min-width-768">
<?php include('templates/jobs_details/job_details_768px.php') ?>
</div>

<div class="min-width-992">
<?php include('templates/jobs_details/job_details_992px.php') ?>
</div>

<!-- Modal default -->
<div class="modal fade" id="jobDetailsDefault" tabindex="-1" aria-labelledby="jobDetailsDefaultLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5 text-success" id="jobDetailsDefaultLabel"><i class="fa-solid fa-circle-check text-success me-1"></i>Currículo já enviado!</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      Você já enviou um currículo para esta vaga!<br><br>
      Nossa equipe irá analisá-lo cuidadosamente e entraremos em contato em breve com uma resposta. Desejamos boa sorte!
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">Entendi</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal 576px -->
<div class="modal fade" id="jobDetails576px" tabindex="-1" aria-labelledby="jobDetails576pxLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5 text-success" id="jobDetails576pxLabel"><i class="fa-solid fa-circle-check text-success me-1"></i>Currículo já enviado!</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      Você já enviou um currículo para esta vaga!<br><br>
      Nossa equipe irá analisá-lo cuidadosamente e entraremos em contato em breve com uma resposta. Desejamos boa sorte!
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">Entendi</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal 768px -->
<div class="modal fade" id="jobDetails768px" tabindex="-1" aria-labelledby="jobDetails768pxLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5 text-success" id="jobDetails768pxLabel"><i class="fa-solid fa-circle-check text-success me-1"></i>Currículo já enviado!</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      Você já enviou um currículo para esta vaga!<br><br>
      Nossa equipe irá analisá-lo cuidadosamente e entraremos em contato em breve com uma resposta. Desejamos boa sorte!
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">Entendi</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal 992px -->
<div class="modal fade" id="jobDetails992px" tabindex="-1" aria-labelledby="jobDetails992pxLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5 text-success" id="jobDetails992pxLabel"><i class="fa-solid fa-circle-check text-success me-1"></i>Currículo já enviado!</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      Você já enviou um currículo para esta vaga!<br><br>
      Nossa equipe irá analisá-lo cuidadosamente e entraremos em contato em breve com uma resposta. Desejamos boa sorte!
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">Entendi</button>
      </div>
    </div>
  </div>
</div>

<?php endif ?>

<?php
require_once("templates/footer.php");
?>