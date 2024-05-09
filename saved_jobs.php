<?php
require_once("templates/header.php");
require_once("dao/UserDAO.php");
require_once("dao/AdminDAO.php");
require_once("dao/JobDAO.php");
require_once("dao/Saved_JobDAO.php");
require_once("dao/ApplicationDAO.php");


// DAO dos filmes
$user = new User();
$jobDao = new JobDAO($conn, $BASE_URL);
$savedJobDao = new Saved_JobDAO($conn, $BASE_URL);
$userDao = new UserDAO($conn, $BASE_URL);
$adminDao = new AdminDAO($conn, $BASE_URL);
$applicationDao = new ApplicationDao($conn, $BASE_URL);


$adminData = $adminDao->verifyToken(false);
$userData = $userDao->verifyToken(false);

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

$userSavedJobs = $savedJobDao->getJobsByUserId($id);
$Auxiliar_administrativo = $savedJobDao->getJobsByCategory("Auxiliar-administrativo");
$Auxiliar_de_escritório = $savedJobDao->getJobsByCategory("Auxiliar-de-escritório");
$Recepcionista = $savedJobDao->getJobsByCategory("Recepcionista");
$Gerente_de_Departamento_Pessoal = $savedJobDao->getJobsByCategory("Gerente-de-Departamento_Pessoal");
$Auxiliar_de_enfermagem = $savedJobDao->getJobsByCategory("Auxiliar-de-enfermagem");
$Auxiliar_de_limpeza = $savedJobDao->getJobsByCategory("Auxiliar-de-limpeza");
$Porteiro = $savedJobDao->getJobsByCategory("Porteiro");
$Jardineiro = $savedJobDao->getJobsByCategory("Jardineiro");
$Técnico_logística = $savedJobDao->getJobsByCategory("Técnico-logística");
$Compras = $savedJobDao->getJobsByCategory("Compras");
$Vendedor = $savedJobDao->getJobsByCategory("Vendedor");
$Representante_comercial = $savedJobDao->getJobsByCategory("Representante-comercial");

?>

<style>
  #nothingFound {
    height: 100vh;
    background-image: url(./imgs/nadaEncontrado.png);
    background-position: center;
    background-size: cover;
    width: 100%;
  }

  #nothingFoundMobile {
    height: 100vh;
    background-image: url(./imgs/nadaEncontradoMobile.png);
    background-position: center;
    background-size: cover;
    width: 100%;
  }

  #nothingFoundMobile2 {
    height: 100vh;
    background-image: url(./imgs/nadaEncontradoMobile2.png);
    background-position: center;
    background-size: cover;
    width: 100%;
  }
</style>

<div class="index-default">
<?php include('templates/saved_jobs/saved_jobs_default.php')?>
</div>

<div class="min-width-576-98">
<?php include('templates/saved_jobs/saved_jobs_576px.php')?>
</div>

<div class="min-width-768">
<?php include('templates/saved_jobs/saved_jobs_768px.php')?>
</div>

<div class="min-width-992">
<?php include('templates/saved_jobs/saved_jobs_992px.php')?>
</div>

<script>
  function showDiv(divNumber) {
    // Oculta todas as divs
    var divs = document.getElementsByClassName('my-div');
    for (var i = 0; i < divs.length; i++) {
      divs[i].style.display = 'none';
    }

    // Exibe a div selecionada
    var selectedDiv = document.getElementById('div' + divNumber);
    selectedDiv.style.display = 'block';
  }

  window.onload = function() {
  var image = document.getElementById("image");
  var containerHeight = document.getElementById("container").offsetHeight;
  var imageHeight = image.offsetHeight;

  if (imageHeight - containerHeight > 10) {
    image.style.animationDuration = ((imageHeight - containerHeight) / 10) + "s";
  }
};
</script>
<?php
require_once("templates/footer.php");
?>