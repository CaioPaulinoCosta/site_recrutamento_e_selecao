<?php
require_once("templates/header.php");
require_once("dao/AdminDAO.php");
require_once("dao/UserDAO.php");
require_once("dao/ApplicationDAO.php");
require_once("dao/JobDAO.php");

$adminDao = new AdminDAO($conn, $BASE_URL);
$userDao = new UserDAO($conn, $BASE_URL);
$applicationDao = new ApplicationDAO($conn, $BASE_URL);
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
<?php if ($adminData) : ?>
<div class="container">
    <div id="div1" class="my-div">
      <div class="row mt-3 ms-5">
        <strong>
          <h4 class="bold">Currículos enviados</h4>
        </strong>
        <small>Busque por todos currículos enviados para cada vaga postada!</small>
      </div>
      <div class="row">
        <div class="col-12 d-flex justify-content-end">
          <!-- Dropdown -->
          <div class="dropdown">
            <button class="btn dropdown-toggle" type="button" id="job-card-category-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              Separar por: <span class="bold">categoria</span>
            </button>
            <div class="dropdown-menu" aria-labelledby="job-card-category-btn">
              <a class="dropdown-item" href="#" onclick="showDiv(1)">Vagas recentes</a>
              <a class="dropdown-item" href="#" onclick="showDiv(2)">Auxiliar_administrativo</a>
              <a class="dropdown-item" href="#" onclick="showDiv(3)">Auxiliar_de_escritório</a>
              <a class="dropdown-item" href="#" onclick="showDiv(4)">Recepcionista</a>
              <a class="dropdown-item" href="#" onclick="showDiv(5)">Gerente_de_Departamento_Pessoal</a>
              <a class="dropdown-item" href="#" onclick="showDiv(6)">Auxiliar_de_enfermagem</a>
              <a class="dropdown-item" href="#" onclick="showDiv(7)">Auxiliar_de_limpeza</a>
              <a class="dropdown-item" href="#" onclick="showDiv(8)">Porteiro</a>
              <a class="dropdown-item" href="#" onclick="showDiv(9)">Jardineiro</a>
              <a class="dropdown-item" href="#" onclick="showDiv(10)">Técnico_logística</a>
              <a class="dropdown-item" href="#" onclick="showDiv(11)">Compras</a>
              <a class="dropdown-item" href="#" onclick="showDiv(12)">Vendedor</a>
              <a class="dropdown-item" href="#" onclick="showDiv(13)">Representante_comercial</a>
              <!-- Adicione as outras opções de div aqui -->
            </div>
          </div>
        </div>
      </div>
      <?php if (count($latestJobs) === 0) : ?>
        <div class="row mt-3 ms-5">
          <strong>
            <h4 class="bold">Descubra as oportunidades mais recentes!</h4>
          </strong>
          <small>Aqui está uma lista atualizada das vagas disponíveis.</small>
        </div>
        <!-- Divs -->
        <div class="job-card-no-data-div">
          <div class="job-card-no-data">
            <div class="content front text-center">
              <div class="content-text-front">
                <h2 class="bold" style="font-size: 74px;">Oops!</h2>
                <p style="font-size: 24px;">Parece que nenhuma vaga foi postada recentemente...</p>
              </div>
            </div>
            <a href="<?= $BASE_URL ?>new_job.php">
              <div class="content back text-center content-text-back ">
                <i class="fa-regular fa-square-plus"></i>
              </div>
            </a>
          </div>
        </div>
      <?php else : ?>
        <div class="row mt-3 ms-5">
          <?php foreach ($latestJobs as $job) : ?>
            <?php include('templates/job_card_applications.php') ?>
          <?php endforeach; ?>
        </div>
      <?php endif ?>
    </div>

    <div id="div2" class="my-div" style="display: none;">
      <?php if (count($Auxiliar_administrativo) === 0) : ?>
        <div class="row mt-3 ms-5">
          <strong>
            <h4 class="bold">Descubra as oportunidades mais recentes!</h4>
          </strong>
          <small>Aqui está uma lista atualizada das vagas disponíveis para auxiliar administrativo.</small>
        </div>
        <div class="row mt-3 ms-5">
          <div class="col-12 d-flex justify-content-end">
            <!-- Dropdown -->
            <div class="dropdown">
              <button class="btn dropdown-toggle" type="button" id="job-card-category-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Separar por: <span class="bold">categoria</span>
              </button>
              <div class="dropdown-menu" aria-labelledby="job-card-category-btn">
                <a class="dropdown-item" href="#" onclick="showDiv(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDiv(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDiv(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDiv(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDiv(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDiv(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDiv(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDiv(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDiv(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDiv(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDiv(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <!-- Divs -->
        <div class="job-card-no-data-div">
          <div class="job-card-no-data">
            <div class="content front text-center">
              <div class="content-text-front">
                <h2 class="bold" style="font-size: 74px;">Oops!</h2>
                <p style="font-size: 24px;">Parece que nenhuma vaga foi postada recentemente...</p>
              </div>
            </div>
            <a href="<?= $BASE_URL ?>new_job.php">
              <div class="content back text-center content-text-back ">
                <i class="fa-regular fa-square-plus"></i>
              </div>
            </a>
          </div>
        </div>
      <?php else : ?>
        <div class="row mt-3 ms-5">
          <strong>
            <h4 class="bold">Descubra as oportunidades mais recentes!</h4>
          </strong>
          <small>Aqui está uma lista atualizada das vagas disponíveis.</small>
        </div>
        <div class="row mt-3 ms-5">
          <div class="col-12 d-flex justify-content-end">
            <!-- Dropdown -->
            <div class="dropdown">
              <button class="btn dropdown-toggle" type="button" id="job-card-category-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Separar por: <span class="bold">categoria</span>
              </button>
              <div class="dropdown-menu" aria-labelledby="job-card-category-btn">
                <a class="dropdown-item" href="#" onclick="showDiv(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDiv(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDiv(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDiv(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDiv(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDiv(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDiv(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDiv(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDiv(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDiv(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDiv(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-3 ms-5">
          <?php foreach ($Auxiliar_administrativo as $job) : ?>
            <?php include('templates/job_card_applications.php') ?>
          <?php endforeach; ?>
        </div>
      <?php endif ?>
    </div>

    <div id="div3" class="my-div" style="display: none;">
      <?php if (count($Auxiliar_de_escritório) === 0) : ?>
        <div class="row mt-3 ms-5">
          <strong>
            <h4 class="bold">Descubra as oportunidades mais recentes!</h4>
          </strong>
          <small>Aqui está uma lista atualizada das vagas disponíveis para auxiliar de escritório.</small>
        </div>
        <div class="row mt-3 ms-5">
          <div class="col-12 d-flex justify-content-end">
            <!-- Dropdown -->
            <div class="dropdown">
              <button class="btn dropdown-toggle" type="button" id="job-card-category-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Separar por: <span class="bold">categoria</span>
              </button>
              <div class="dropdown-menu" aria-labelledby="job-card-category-btn">
                <a class="dropdown-item" href="#" onclick="showDiv(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDiv(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDiv(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDiv(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDiv(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDiv(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDiv(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDiv(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDiv(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDiv(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDiv(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <!-- Divs -->
        <div class="job-card-no-data-div">
          <div class="job-card-no-data">
            <div class="content front text-center">
              <div class="content-text-front">
                <h2 class="bold" style="font-size: 74px;">Oops!</h2>
                <p style="font-size: 24px;">Parece que nenhuma vaga foi postada recentemente...</p>
              </div>
            </div>
            <a href="<?= $BASE_URL ?>new_job.php">
              <div class="content back text-center content-text-back ">
                <i class="fa-regular fa-square-plus"></i>
              </div>
            </a>
          </div>
        </div>
      <?php else : ?>
        <div class="row mt-3 ms-5">
          <strong>
            <h4 class="bold">Descubra as oportunidades mais recentes!</h4>
          </strong>
          <small>Aqui está uma lista atualizada das vagas disponíveis.</small>
        </div>
        <div class="row mt-3 ms-5">
          <div class="col-12 d-flex justify-content-end">
            <!-- Dropdown -->
            <div class="dropdown">
              <button class="btn dropdown-toggle" type="button" id="job-card-category-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Separar por: <span class="bold">categoria</span>
              </button>
              <div class="dropdown-menu" aria-labelledby="job-card-category-btn">
                <a class="dropdown-item" href="#" onclick="showDiv(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDiv(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDiv(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDiv(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDiv(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDiv(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDiv(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDiv(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDiv(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDiv(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDiv(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-3 ms-5">
          <?php foreach ($Auxiliar_de_escritório as $job) : ?>
            <?php include('templates/job_card_applications.php') ?>
          <?php endforeach; ?>
        </div>
      <?php endif ?>
    </div>

    <div id="div4" class="my-div" style="display: none;">
      <?php if (count($Recepcionista) === 0) : ?>
        <div class="row mt-3 ms-5">
          <strong>
            <h4 class="bold">Descubra as oportunidades mais recentes!</h4>
          </strong>
          <small>Aqui está uma lista atualizada das vagas disponíveis para recepcionista.</small>
        </div>
        <div class="row mt-3 ms-5">
          <div class="col-12 d-flex justify-content-end">
            <!-- Dropdown -->
            <div class="dropdown">
              <button class="btn dropdown-toggle" type="button" id="job-card-category-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Separar por: <span class="bold">categoria</span>
              </button>
              <div class="dropdown-menu" aria-labelledby="job-card-category-btn">
                <a class="dropdown-item" href="#" onclick="showDiv(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDiv(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDiv(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDiv(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDiv(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDiv(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDiv(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDiv(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDiv(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDiv(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDiv(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <!-- Divs -->
        <div class="job-card-no-data-div">
          <div class="job-card-no-data">
            <div class="content front text-center">
              <div class="content-text-front">
                <h2 class="bold" style="font-size: 74px;">Oops!</h2>
                <p style="font-size: 24px;">Parece que nenhuma vaga foi postada recentemente...</p>
              </div>
            </div>
            <a href="<?= $BASE_URL ?>new_job.php">
              <div class="content back text-center content-text-back ">
                <i class="fa-regular fa-square-plus"></i>
              </div>
            </a>
          </div>
        </div>
      <?php else : ?>
        <div class="row mt-3 ms-5">
          <strong>
            <h4 class="bold">Descubra as oportunidades mais recentes!</h4>
          </strong>
          <small>Aqui está uma lista atualizada das vagas disponíveis.</small>
        </div>
        <div class="row mt-3 ms-5">
          <div class="col-12 d-flex justify-content-end">
            <!-- Dropdown -->
            <div class="dropdown">
              <button class="btn dropdown-toggle" type="button" id="job-card-category-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Separar por: <span class="bold">categoria</span>
              </button>
              <div class="dropdown-menu" aria-labelledby="job-card-category-btn">
                <a class="dropdown-item" href="#" onclick="showDiv(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDiv(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDiv(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDiv(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDiv(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDiv(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDiv(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDiv(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDiv(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDiv(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDiv(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-3 ms-5">
          <?php foreach ($Recepcionista as $job) : ?>
            <?php include('templates/job_card_applications.php') ?>
          <?php endforeach; ?>
        </div>
      <?php endif ?>
    </div>


    <div id="div5" class="my-div" style="display: none;">
      <?php if (count($Gerente_de_Departamento_Pessoal) === 0) : ?>
        <div class="row mt-3 ms-5">
          <strong>
            <h4 class="bold">Descubra as oportunidades mais recentes!</h4>
          </strong>
          <small>Aqui está uma lista atualizada das vagas disponíveis para gerente de departamento pessoal.</small>
        </div>
        <div class="row mt-3 ms-5">
          <div class="col-12 d-flex justify-content-end">
            <!-- Dropdown -->
            <div class="dropdown">
              <button class="btn dropdown-toggle" type="button" id="job-card-category-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Separar por: <span class="bold">categoria</span>
              </button>
              <div class="dropdown-menu" aria-labelledby="job-card-category-btn">
                <a class="dropdown-item" href="#" onclick="showDiv(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDiv(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDiv(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDiv(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDiv(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDiv(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDiv(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDiv(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDiv(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDiv(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDiv(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <!-- Divs -->
        <div class="job-card-no-data-div">
          <div class="job-card-no-data">
            <div class="content front text-center">
              <div class="content-text-front">
                <h2 class="bold" style="font-size: 74px;">Oops!</h2>
                <p style="font-size: 24px;">Parece que nenhuma vaga foi postada recentemente...</p>
              </div>
            </div>
            <a href="<?= $BASE_URL ?>new_job.php">
              <div class="content back text-center content-text-back ">
                <i class="fa-regular fa-square-plus"></i>
              </div>
            </a>
          </div>
        </div>
      <?php else : ?>
        <div class="row mt-3 ms-5">
          <strong>
            <h4 class="bold">Descubra as oportunidades mais recentes!</h4>
          </strong>
          <small>Aqui está uma lista atualizada das vagas disponíveis.</small>
        </div>
        <div class="row mt-3 ms-5">
          <div class="col-12 d-flex justify-content-end">
            <!-- Dropdown -->
            <div class="dropdown">
              <button class="btn dropdown-toggle" type="button" id="job-card-category-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Separar por: <span class="bold">categoria</span>
              </button>
              <div class="dropdown-menu" aria-labelledby="job-card-category-btn">
                <a class="dropdown-item" href="#" onclick="showDiv(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDiv(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDiv(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDiv(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDiv(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDiv(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDiv(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDiv(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDiv(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDiv(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDiv(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-3 ms-5">
          <?php foreach ($Gerente_de_Departamento_Pessoal as $job) : ?>
            <?php include('templates/job_card_applications.php') ?>
          <?php endforeach; ?>
        </div>
      <?php endif ?>
    </div>

    <div id="div6" class="my-div" style="display: none;">
      <?php if (count($Auxiliar_de_enfermagem) === 0) : ?>
        <div class="row mt-3 ms-5">
          <strong>
            <h4 class="bold">Descubra as oportunidades mais recentes!</h4>
          </strong>
          <small>Aqui está uma lista atualizada das vagas disponíveis para auxiliar de enfermagem.</small>
        </div>
        <div class="row mt-3 ms-5">
          <div class="col-12 d-flex justify-content-end">
            <!-- Dropdown -->
            <div class="dropdown">
              <button class="btn dropdown-toggle" type="button" id="job-card-category-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Separar por: <span class="bold">categoria</span>
              </button>
              <div class="dropdown-menu" aria-labelledby="job-card-category-btn">
                <a class="dropdown-item" href="#" onclick="showDiv(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDiv(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDiv(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDiv(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDiv(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDiv(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDiv(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDiv(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDiv(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDiv(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDiv(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <!-- Divs -->
        <div class="job-card-no-data-div">
          <div class="job-card-no-data">
            <div class="content front text-center">
              <div class="content-text-front">
                <h2 class="bold" style="font-size: 74px;">Oops!</h2>
                <p style="font-size: 24px;">Parece que nenhuma vaga foi postada recentemente...</p>
              </div>
            </div>
            <a href="<?= $BASE_URL ?>new_job.php">
              <div class="content back text-center content-text-back ">
                <i class="fa-regular fa-square-plus"></i>
              </div>
            </a>
          </div>
        </div>
      <?php else : ?>
        <div class="row mt-3 ms-5">
          <strong>
            <h4 class="bold">Descubra as oportunidades mais recentes!</h4>
          </strong>
          <small>Aqui está uma lista atualizada das vagas disponíveis.</small>
        </div>
        <div class="row mt-3 ms-5">
          <div class="col-12 d-flex justify-content-end">
            <!-- Dropdown -->
            <div class="dropdown">
              <button class="btn dropdown-toggle" type="button" id="job-card-category-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Separar por: <span class="bold">categoria</span>
              </button>
              <div class="dropdown-menu" aria-labelledby="job-card-category-btn">
                <a class="dropdown-item" href="#" onclick="showDiv(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDiv(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDiv(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDiv(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDiv(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDiv(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDiv(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDiv(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDiv(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDiv(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDiv(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-3 ms-5">
          <?php foreach ($Auxiliar_de_enfermagem as $job) : ?>
            <?php include('templates/job_card_applications.php') ?>
          <?php endforeach; ?>
        </div>
      <?php endif ?>
    </div>

    <div id="div7" class="my-div" style="display: none;">
      <?php if (count($Auxiliar_de_limpeza) === 0) : ?>
        <div class="row mt-3 ms-5">
          <strong>
            <h4 class="bold">Descubra as oportunidades mais recentes!</h4>
          </strong>
          <small>Aqui está uma lista atualizada das vagas disponíveis para auxiliar de limpeza.</small>
        </div>
        <div class="row mt-3 ms-5">
          <div class="col-12 d-flex justify-content-end">
            <!-- Dropdown -->
            <div class="dropdown">
              <button class="btn dropdown-toggle" type="button" id="job-card-category-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Separar por: <span class="bold">categoria</span>
              </button>
              <div class="dropdown-menu" aria-labelledby="job-card-category-btn">
                <a class="dropdown-item" href="#" onclick="showDiv(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDiv(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDiv(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDiv(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDiv(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDiv(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDiv(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDiv(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDiv(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDiv(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDiv(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <!-- Divs -->
        <div class="job-card-no-data-div">
          <div class="job-card-no-data">
            <div class="content front text-center">
              <div class="content-text-front">
                <h2 class="bold" style="font-size: 74px;">Oops!</h2>
                <p style="font-size: 24px;">Parece que nenhuma vaga foi postada recentemente...</p>
              </div>
            </div>
            <a href="<?= $BASE_URL ?>new_job.php">
              <div class="content back text-center content-text-back ">
                <i class="fa-regular fa-square-plus"></i>
              </div>
            </a>
          </div>
        </div>
      <?php else : ?>
        <div class="row mt-3 ms-5">
          <strong>
            <h4 class="bold">Descubra as oportunidades mais recentes!</h4>
          </strong>
          <small>Aqui está uma lista atualizada das vagas disponíveis.</small>
        </div>
        <div class="row mt-3 ms-5">
          <div class="col-12 d-flex justify-content-end">
            <!-- Dropdown -->
            <div class="dropdown">
              <button class="btn dropdown-toggle" type="button" id="job-card-category-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Separar por: <span class="bold">categoria</span>
              </button>
              <div class="dropdown-menu" aria-labelledby="job-card-category-btn">
                <a class="dropdown-item" href="#" onclick="showDiv(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDiv(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDiv(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDiv(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDiv(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDiv(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDiv(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDiv(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDiv(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDiv(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDiv(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-3 ms-5">
          <?php foreach ($Auxiliar_de_limpeza as $job) : ?>
            <?php include('templates/job_card_applications.php') ?>
          <?php endforeach; ?>
        </div>
      <?php endif ?>
    </div>

    <div id="div8" class="my-div" style="display: none;">
      <?php if (count($Porteiro) === 0) : ?>
        <div class="row mt-3 ms-5">
          <strong>
            <h4 class="bold">Descubra as oportunidades mais recentes!</h4>
          </strong>
          <small>Aqui está uma lista atualizada das vagas disponíveis para porteiro.</small>
        </div>
        <div class="row mt-3 ms-5">
          <div class="col-12 d-flex justify-content-end">
            <!-- Dropdown -->
            <div class="dropdown">
              <button class="btn dropdown-toggle" type="button" id="job-card-category-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Separar por: <span class="bold">categoria</span>
              </button>
              <div class="dropdown-menu" aria-labelledby="job-card-category-btn">
                <a class="dropdown-item" href="#" onclick="showDiv(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDiv(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDiv(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDiv(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDiv(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDiv(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDiv(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDiv(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDiv(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDiv(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDiv(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <!-- Divs -->
        <div class="job-card-no-data-div">
          <div class="job-card-no-data">
            <div class="content front text-center">
              <div class="content-text-front">
                <h2 class="bold" style="font-size: 74px;">Oops!</h2>
                <p style="font-size: 24px;">Parece que nenhuma vaga foi postada recentemente...</p>
              </div>
            </div>
            <a href="<?= $BASE_URL ?>new_job.php">
              <div class="content back text-center content-text-back ">
                <i class="fa-regular fa-square-plus"></i>
              </div>
            </a>
          </div>
        </div>
      <?php else : ?>
        <div class="row mt-3 ms-5">
          <strong>
            <h4 class="bold">Descubra as oportunidades mais recentes!</h4>
          </strong>
          <small>Aqui está uma lista atualizada das vagas disponíveis.</small>
        </div>
        <div class="row mt-3 ms-5">
          <div class="col-12 d-flex justify-content-end">
            <!-- Dropdown -->
            <div class="dropdown">
              <button class="btn dropdown-toggle" type="button" id="job-card-category-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Separar por: <span class="bold">categoria</span>
              </button>
              <div class="dropdown-menu" aria-labelledby="job-card-category-btn">
                <a class="dropdown-item" href="#" onclick="showDiv(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDiv(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDiv(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDiv(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDiv(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDiv(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDiv(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDiv(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDiv(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDiv(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDiv(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-3 ms-5">
          <?php foreach ($Porteiro as $job) : ?>
            <?php include('templates/job_card_applications.php') ?>
          <?php endforeach; ?>
        </div>
      <?php endif ?>
    </div>

    <div id="div9" class="my-div" style="display: none;">
      <?php if (count($Jardineiro) === 0) : ?>
        <div class="row mt-3 ms-5">
          <strong>
            <h4 class="bold">Descubra as oportunidades mais recentes!</h4>
          </strong>
          <small>Aqui está uma lista atualizada das vagas disponíveis para jardineiro.</small>
        </div>
        <div class="row mt-3 ms-5">
          <div class="col-12 d-flex justify-content-end">
            <!-- Dropdown -->
            <div class="dropdown">
              <button class="btn dropdown-toggle" type="button" id="job-card-category-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Separar por: <span class="bold">categoria</span>
              </button>
              <div class="dropdown-menu" aria-labelledby="job-card-category-btn">
                <a class="dropdown-item" href="#" onclick="showDiv(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDiv(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDiv(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDiv(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDiv(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDiv(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDiv(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDiv(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDiv(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDiv(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDiv(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <!-- Divs -->
        <div class="job-card-no-data-div">
          <div class="job-card-no-data">
            <div class="content front text-center">
              <div class="content-text-front">
                <h2 class="bold" style="font-size: 74px;">Oops!</h2>
                <p style="font-size: 24px;">Parece que nenhuma vaga foi postada recentemente...</p>
              </div>
            </div>
            <a href="<?= $BASE_URL ?>new_job.php">
              <div class="content back text-center content-text-back ">
                <i class="fa-regular fa-square-plus"></i>
              </div>
            </a>
          </div>
        </div>
      <?php else : ?>
        <div class="row mt-3 ms-5">
          <strong>
            <h4 class="bold">Descubra as oportunidades mais recentes!</h4>
          </strong>
          <small>Aqui está uma lista atualizada das vagas disponíveis.</small>
        </div>
        <div class="row mt-3 ms-5">
          <div class="col-12 d-flex justify-content-end">
            <!-- Dropdown -->
            <div class="dropdown">
              <button class="btn dropdown-toggle" type="button" id="job-card-category-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Separar por: <span class="bold">categoria</span>
              </button>
              <div class="dropdown-menu" aria-labelledby="job-card-category-btn">
                <a class="dropdown-item" href="#" onclick="showDiv(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDiv(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDiv(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDiv(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDiv(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDiv(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDiv(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDiv(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDiv(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDiv(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDiv(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-3 ms-5">
          <?php foreach ($Jardineiro as $job) : ?>
            <?php include('templates/job_card_applications.php') ?>
          <?php endforeach; ?>
        </div>
      <?php endif ?>
    </div>

    <div id="div10" class="my-div" style="display: none;">
      <?php if (count($Técnico_logística) === 0) : ?>
        <div class="row mt-3 ms-5">
          <strong>
            <h4 class="bold">Descubra as oportunidades mais recentes!</h4>
          </strong>
          <small>Aqui está uma lista atualizada das vagas disponíveis para técnico logística.</small>
        </div>
        <div class="row mt-3 ms-5">
          <div class="col-12 d-flex justify-content-end">
            <!-- Dropdown -->
            <div class="dropdown">
              <button class="btn dropdown-toggle" type="button" id="job-card-category-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Separar por: <span class="bold">categoria</span>
              </button>
              <div class="dropdown-menu" aria-labelledby="job-card-category-btn">
                <a class="dropdown-item" href="#" onclick="showDiv(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDiv(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDiv(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDiv(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDiv(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDiv(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDiv(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDiv(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDiv(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDiv(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDiv(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <!-- Divs -->
        <div class="job-card-no-data-div">
          <div class="job-card-no-data">
            <div class="content front text-center">
              <div class="content-text-front">
                <h2 class="bold" style="font-size: 74px;">Oops!</h2>
                <p style="font-size: 24px;">Parece que nenhuma vaga foi postada recentemente...</p>
              </div>
            </div>
            <a href="<?= $BASE_URL ?>new_job.php">
              <div class="content back text-center content-text-back ">
                <i class="fa-regular fa-square-plus"></i>
              </div>
            </a>
          </div>
        </div>
      <?php else : ?>
        <div class="row mt-3 ms-5">
          <strong>
            <h4 class="bold">Descubra as oportunidades mais recentes!</h4>
          </strong>
          <small>Aqui está uma lista atualizada das vagas disponíveis.</small>
        </div>
        <div class="row mt-3 ms-5">
          <div class="col-12 d-flex justify-content-end">
            <!-- Dropdown -->
            <div class="dropdown">
              <button class="btn dropdown-toggle" type="button" id="job-card-category-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Separar por: <span class="bold">categoria</span>
              </button>
              <div class="dropdown-menu" aria-labelledby="job-card-category-btn">
                <a class="dropdown-item" href="#" onclick="showDiv(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDiv(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDiv(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDiv(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDiv(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDiv(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDiv(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDiv(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDiv(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDiv(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDiv(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-3 ms-5">
          <div class="col-12 d-flex justify-content-end">
            <!-- Dropdown -->
            <div class="dropdown">
              <button class="btn dropdown-toggle" type="button" id="job-card-category-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Separar por: <span class="bold">categoria</span>
              </button>
              <div class="dropdown-menu" aria-labelledby="job-card-category-btn">
                <a class="dropdown-item" href="#" onclick="showDiv(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDiv(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDiv(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDiv(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDiv(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDiv(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDiv(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDiv(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDiv(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDiv(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDiv(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-3 ms-5">
          <?php foreach ($Técnico_logística as $job) : ?>
            <?php include('templates/job_card_applications.php') ?>
          <?php endforeach; ?>
        </div>
      <?php endif ?>
    </div>

    <div id="div11" class="my-div" style="display: none;">
      <?php if (count($Compras) === 0) : ?>
        <div class="row mt-3 ms-5">
          <strong>
            <h4 class="bold">Descubra as oportunidades mais recentes!</h4>
          </strong>
          <small>Aqui está uma lista atualizada das vagas disponíveis para compras.</small>
        </div>
        <div class="row mt-3 ms-5">
          <div class="col-12 d-flex justify-content-end">
            <!-- Dropdown -->
            <div class="dropdown">
              <button class="btn dropdown-toggle" type="button" id="job-card-category-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Separar por: <span class="bold">categoria</span>
              </button>
              <div class="dropdown-menu" aria-labelledby="job-card-category-btn">
                <a class="dropdown-item" href="#" onclick="showDiv(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDiv(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDiv(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDiv(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDiv(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDiv(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDiv(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDiv(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDiv(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDiv(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDiv(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <!-- Divs -->
        <div class="job-card-no-data-div">
          <div class="job-card-no-data">
            <div class="content front text-center">
              <div class="content-text-front">
                <h2 class="bold" style="font-size: 74px;">Oops!</h2>
                <p style="font-size: 24px;">Parece que nenhuma vaga foi postada recentemente...</p>
              </div>
            </div>
            <a href="<?= $BASE_URL ?>new_job.php">
              <div class="content back text-center content-text-back ">
                <i class="fa-regular fa-square-plus"></i>
              </div>
            </a>
          </div>
        </div>
      <?php else : ?>
        <div class="row mt-3 ms-5">
          <strong>
            <h4 class="bold">Descubra as oportunidades mais recentes!</h4>
          </strong>
          <small>Aqui está uma lista atualizada das vagas disponíveis.</small>
        </div>
        <div class="row mt-3 ms-5">
          <div class="col-12 d-flex justify-content-end">
            <!-- Dropdown -->
            <div class="dropdown">
              <button class="btn dropdown-toggle" type="button" id="job-card-category-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Separar por: <span class="bold">categoria</span>
              </button>
              <div class="dropdown-menu" aria-labelledby="job-card-category-btn">
                <a class="dropdown-item" href="#" onclick="showDiv(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDiv(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDiv(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDiv(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDiv(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDiv(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDiv(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDiv(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDiv(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDiv(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDiv(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-3 ms-5">
          <?php foreach ($Compras as $job) : ?>
            <?php include('templates/job_card_applications.php') ?>
          <?php endforeach; ?>
        </div>
      <?php endif ?>
    </div>

    <div id="div12" class="my-div" style="display: none;">
      <?php if (count($Vendedor) === 0) : ?>
        <div class="row mt-3 ms-5">
          <strong>
            <h4 class="bold">Descubra as oportunidades mais recentes!</h4>
          </strong>
          <small>Aqui está uma lista atualizada das vagas disponíveis para vendedor.</small>
        </div>
        <div class="row mt-3 ms-5">
          <div class="col-12 d-flex justify-content-end">
            <!-- Dropdown -->
            <div class="dropdown">
              <button class="btn dropdown-toggle" type="button" id="job-card-category-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Separar por: <span class="bold">categoria</span>
              </button>
              <div class="dropdown-menu" aria-labelledby="job-card-category-btn">
                <a class="dropdown-item" href="#" onclick="showDiv(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDiv(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDiv(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDiv(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDiv(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDiv(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDiv(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDiv(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDiv(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDiv(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDiv(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <!-- Divs -->
        <div class="job-card-no-data-div">
          <div class="job-card-no-data">
            <div class="content front text-center">
              <div class="content-text-front">
                <h2 class="bold" style="font-size: 74px;">Oops!</h2>
                <p style="font-size: 24px;">Parece que nenhuma vaga foi postada recentemente...</p>
              </div>
            </div>
            <a href="<?= $BASE_URL ?>new_job.php">
              <div class="content back text-center content-text-back ">
                <i class="fa-regular fa-square-plus"></i>
              </div>
            </a>
          </div>
        </div>
      <?php else : ?>
        <div class="row mt-3 ms-5">
          <strong>
            <h4 class="bold">Descubra as oportunidades mais recentes!</h4>
          </strong>
          <small>Aqui está uma lista atualizada das vagas disponíveis.</small>
        </div>
        <div class="row mt-3 ms-5">
          <div class="col-12 d-flex justify-content-end">
            <!-- Dropdown -->
            <div class="dropdown">
              <button class="btn dropdown-toggle" type="button" id="job-card-category-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Separar por: <span class="bold">categoria</span>
              </button>
              <div class="dropdown-menu" aria-labelledby="job-card-category-btn">
                <a class="dropdown-item" href="#" onclick="showDiv(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDiv(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDiv(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDiv(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDiv(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDiv(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDiv(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDiv(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDiv(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDiv(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDiv(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-3 ms-5">
          <?php foreach ($Vendedor as $job) : ?>
            <?php include('templates/job_card_applications.php') ?>
          <?php endforeach; ?>
        </div>
      <?php endif ?>
    </div>


    <div id="div13" class="my-div" style="display: none;">
      <?php if (count($Representante_comercial) === 0) : ?>
        <div class="row mt-3 ms-5">
          <strong>
            <h4 class="bold">Descubra as oportunidades mais recentes!</h4>
          </strong>
          <small>Aqui está uma lista atualizada das vagas disponíveis representante comercial.</small>
        </div>
        <div class="row mt-3 ms-5">
          <div class="col-12 d-flex justify-content-end">
            <!-- Dropdown -->
            <div class="dropdown">
              <button class="btn dropdown-toggle" type="button" id="job-card-category-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Separar por: <span class="bold">categoria</span>
              </button>
              <div class="dropdown-menu" aria-labelledby="job-card-category-btn">
                <a class="dropdown-item" href="#" onclick="showDiv(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDiv(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDiv(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDiv(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDiv(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDiv(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDiv(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDiv(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDiv(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDiv(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDiv(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <!-- Divs -->
        <div class="job-card-no-data-div">
          <div class="job-card-no-data">
            <div class="content front text-center">
              <div class="content-text-front">
                <h2 class="bold" style="font-size: 74px;">Oops!</h2>
                <p style="font-size: 24px;">Parece que nenhuma vaga foi postada recentemente...</p>
              </div>
            </div>
            <a href="<?= $BASE_URL ?>new_job.php">
              <div class="content back text-center content-text-back ">
                <i class="fa-regular fa-square-plus"></i>
              </div>
            </a>
          </div>
        </div>
      <?php else : ?>
        <div class="row mt-3 ms-5">
          <strong>
            <h4 class="bold">Descubra as oportunidades mais recentes!</h4>
          </strong>
          <small>Aqui está uma lista atualizada das vagas disponíveis.</small>
        </div>
        <div class="row mt-3 ms-5">
          <div class="col-12 d-flex justify-content-end">
            <!-- Dropdown -->
            <div class="dropdown">
              <button class="btn dropdown-toggle" type="button" id="job-card-category-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Separar por: <span class="bold">categoria</span>
              </button>
              <div class="dropdown-menu" aria-labelledby="job-card-category-btn">
                <a class="dropdown-item" href="#" onclick="showDiv(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDiv(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDiv(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDiv(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDiv(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDiv(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDiv(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDiv(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDiv(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDiv(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDiv(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDiv(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-3 ms-5">
          <?php foreach ($Representante_comercial as $job) : ?>
            <?php include('templates/job_card_applications.php') ?>
          <?php endforeach; ?>
        </div>
      <?php endif ?>
    </div>
  </div>
  <?php endif ?>

<?php
require_once('templates/footer.php')
?>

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