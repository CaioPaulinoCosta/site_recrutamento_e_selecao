<?php
require_once("templates/header.php");
require_once("dao/UserDAO.php");
require_once("dao/AdminDAO.php");
require_once("dao/JobDAO.php");
require_once("dao/ApplicationDAO.php");
require_once("dao/Saved_JobDAO.php");


// DAO dos filmes
$user = new User();
$jobDao = new JobDAO($conn, $BASE_URL);
$userDao = new UserDAO($conn, $BASE_URL);
$adminDao = new AdminDAO($conn, $BASE_URL);
$applicationDao = new ApplicationDao($conn, $BASE_URL);
$savedJobDao = new Saved_JobDAO($conn, $BASE_URL);


$adminData = $adminDao->verifyToken(false);
$userData = $userDao->verifyToken(false);

$id_user = filter_input(INPUT_GET, "id");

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



$latestJobs = $jobDao->getLatestJobs();

$Auxiliar_administrativo = $jobDao->getJobsByCategory("Auxiliar-administrativo");

$Auxiliar_de_escritório = $jobDao->getJobsByCategory("Auxiliar-de-escritório");

$Recepcionista = $jobDao->getJobsByCategory("Recepcionista");

$Gerente_de_Departamento_Pessoal = $jobDao->getJobsByCategory("Gerente-de-Departamento_Pessoal");

$Auxiliar_de_enfermagem = $jobDao->getJobsByCategory("Auxiliar-de-enfermagem");

$Auxiliar_de_limpeza = $jobDao->getJobsByCategory("Auxiliar-de-limpeza");

$Porteiro = $jobDao->getJobsByCategory("Porteiro");

$Jardineiro = $jobDao->getJobsByCategory("Jardineiro");

$Técnico_logística = $jobDao->getJobsByCategory("Técnico-logística");

$Compras = $jobDao->getJobsByCategory("Compras");

$Vendedor = $jobDao->getJobsByCategory("Vendedor");

$Representante_comercial = $jobDao->getJobsByCategory("Representante-comercial");

?>

<div class="index-default">
<?php include('templates/jobs/jobs_default.php')?>
</div>

<div class="min-width-576-98">
<?php include('templates/jobs/jobs_576px.php')?>
</div>

<div class="min-width-768">
<?php include('templates/jobs/jobs_768px.php')?>
</div>

<div class="min-width-992">
<?php include('templates/jobs/jobs_992px.php')?>
</div>

<!-- Modal 1 Default -->
<div class="modal fade" id="jobCardModal1Default" tabindex="-1" aria-labelledby="jobCardModal1DefaultLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="jobCardModal1DefaultLabel"><i class="fa-solid fa-square-check" style="color: #1CA68D"></i><span class="ms-2">Você já se candidatou a essa vaga!</span></h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Um curriculo para essa vaga á foi enviado! Aguarde a uma resposta em seu email.<br>
        Você pode enviar um curriculo para uma vaga que ainda não tenha aplicado.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn" id="btn-default" data-bs-dismiss="modal">Fechar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal 2 Default -->
<div class="modal fade" id="jobCardModal2Default" tabindex="-1" aria-labelledby="jobCardModal2DefaultLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="jobCardModal2DefaultLabel"><i class="fa-solid fa-square-check" style="color: #1CA68D"></i><span class="ms-2">Você já salvou essa vaga!</span></h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      Para visualizar todas as vagas que você salvou, clique na sua foto de perfil e selecione 'Vagas Salvas'
      </div>
      <div class="modal-footer">
        <button type="button" class="btn" id="btn-default" data-bs-dismiss="modal">Entendi</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal 1 576px -->
<div class="modal fade" id="jobCardModal1576px" tabindex="-1" aria-labelledby="jobCardModal1576pxLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="jobCardModal1576pxLabel"><i class="fa-solid fa-square-check" style="color: #1CA68D"></i><span class="ms-2">Você já se candidatou a essa vaga!</span></h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Um curriculo para essa vaga á foi enviado! Aguarde a uma resposta em seu email.<br>
        Você pode enviar um curriculo para uma vaga que ainda não tenha aplicado.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn" id="btn-default" data-bs-dismiss="modal">Fechar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal 2 576px -->
<div class="modal fade" id="jobCardModal2576px" tabindex="-1" aria-labelledby="jobCardModal2576pxLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="jobCardModal2576pxLabel"><i class="fa-solid fa-square-check" style="color: #1CA68D"></i><span class="ms-2">Você já salvou essa vaga!</span></h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      Para visualizar todas as vagas que você salvou, clique na sua foto de perfil e selecione 'Vagas Salvas'
      </div>
      <div class="modal-footer">
        <button type="button" class="btn" id="btn-default" data-bs-dismiss="modal">Entendi</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal 1 768px -->
<div class="modal fade" id="jobCardModal1992px" tabindex="-1" aria-labelledby="jobCardModal1992pxLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="jobCardModal1992pxLabel"><i class="fa-solid fa-square-check" style="color: #1CA68D"></i><span class="ms-2">Você já se candidatou a essa vaga!</span></h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Um curriculo para essa vaga á foi enviado! Aguarde a uma resposta em seu email.<br>
        Você pode enviar um curriculo para uma vaga que ainda não tenha aplicado.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn" id="btn-default" data-bs-dismiss="modal">Fechar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal 2 768px -->
<div class="modal fade" id="jobCardModal2768px" tabindex="-1" aria-labelledby="jobCardModal2768pxLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="jobCardModal2768pxLabel"><i class="fa-solid fa-square-check" style="color: #1CA68D"></i><span class="ms-2">Você já salvou essa vaga!</span></h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      Para visualizar todas as vagas que você salvou, clique na sua foto de perfil e selecione 'Vagas Salvas'
      </div>
      <div class="modal-footer">
        <button type="button" class="btn" id="btn-default" data-bs-dismiss="modal">Entendi</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal 1 992px -->
<div class="modal fade" id="jobCardModal1992px" tabindex="-1" aria-labelledby="jobCardModal1992pxLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="jobCardModal1992pxLabel"><i class="fa-solid fa-square-check" style="color: #1CA68D"></i><span class="ms-2">Você já se candidatou a essa vaga!</span></h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Um curriculo para essa vaga á foi enviado! Aguarde a uma resposta em seu email.<br>
        Você pode enviar um curriculo para uma vaga que ainda não tenha aplicado.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn" id="btn-default" data-bs-dismiss="modal">Fechar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal 2 992px -->
<div class="modal fade" id="jobCardModal2992px" tabindex="-1" aria-labelledby="jobCardModal2992pxLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="jobCardModal2992pxLabel"><i class="fa-solid fa-square-check" style="color: #1CA68D"></i><span class="ms-2">Você já salvou essa vaga!</span></h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      Para visualizar todas as vagas que você salvou, clique na sua foto de perfil e selecione 'Vagas Salvas'
      </div>
      <div class="modal-footer">
        <button type="button" class="btn" id="btn-default" data-bs-dismiss="modal">Entendi</button>
      </div>
    </div>
  </div>
</div>

<?php
require_once("templates/footer.php");
?>