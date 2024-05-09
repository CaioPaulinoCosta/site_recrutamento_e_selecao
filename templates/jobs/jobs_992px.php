<?php if ($adminData) : ?>
  <div class="container">
    <div id="div992px1" class="my-div992px">
      <div class="row mt-3 ms-5">
        <strong>
          <h4 class="bold">Descubra as oportunidades mais recentes!</h4>
        </strong>
        <small>Aqui está uma lista atualizada das vagas disponíveis.</small>
      </div>
      <div class="row">
        <div class="col-12 d-flex justify-content-end">
          <!-- Dropdown -->
          <div class="dropdown">
            <button class="btn dropdown-toggle" type="button" id="job-card-category-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              Separar por: <span class="bold">categoria</span>
            </button>
            <div class="dropdown-menu" aria-labelledby="job-card-category-btn">
              <a class="dropdown-item" href="#" onclick="showDive992px(1)">Vagas recentes</a>
              <a class="dropdown-item" href="#" onclick="showDive992px(2)">Auxiliar_administrativo</a>
              <a class="dropdown-item" href="#" onclick="showDive992px(3)">Auxiliar_de_escritório</a>
              <a class="dropdown-item" href="#" onclick="showDive992px(4)">Recepcionista</a>
              <a class="dropdown-item" href="#" onclick="showDive992px(5)">Gerente_de_Departamento_Pessoal</a>
              <a class="dropdown-item" href="#" onclick="showDive992px(6)">Auxiliar_de_enfermagem</a>
              <a class="dropdown-item" href="#" onclick="showDive992px(7)">Auxiliar_de_limpeza</a>
              <a class="dropdown-item" href="#" onclick="showDive992px(8)">Porteiro</a>
              <a class="dropdown-item" href="#" onclick="showDive992px(9)">Jardineiro</a>
              <a class="dropdown-item" href="#" onclick="showDive992px(10)">Técnico_logística</a>
              <a class="dropdown-item" href="#" onclick="showDive992px(11)">Compras</a>
              <a class="dropdown-item" href="#" onclick="showDive992px(12)">Vendedor</a>
              <a class="dropdown-item" href="#" onclick="showDive992px(13)">Representante_comercial</a>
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
            <?php include('templates/job_card_adm.php') ?>
          <?php endforeach; ?>
          <div class="col-3">
            <a href="<?= $BASE_URL ?>new_job.php" style="text-decoration: none;">
              <div class="card zoom-effect">
                <div class="card-body job-card-plus">
                  <i class="fa-regular fa-square-plus"></i>
                </div>
              </div>
            </a>
          </div>
        </div>
      <?php endif ?>
    </div>

    <div id="div992px2" class="my-div992px" style="display: none;">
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
                <a class="dropdown-item" href="#" onclick="showDive992px(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(13)">Representante_comercial</a>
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
                <a class="dropdown-item" href="#" onclick="showDive992px(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-3 ms-5">
          <?php foreach ($Auxiliar_administrativo as $job) : ?>
            <?php include('templates/job_card_adm.php') ?>
          <?php endforeach; ?>
          <div class="col">
            <a href="<?= $BASE_URL ?>new_job.php" style="text-decoration: none;">
              <div class="card zoom-effect">
                <div class="card-body job-card-plus">
                  <i class="fa-regular fa-square-plus"></i>
                </div>
              </div>
            </a>
          </div>
        </div>
      <?php endif ?>
    </div>

    <div id="div992px3" class="my-div992px" style="display: none;">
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
                <a class="dropdown-item" href="#" onclick="showDive992px(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(13)">Representante_comercial</a>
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
                <a class="dropdown-item" href="#" onclick="showDive992px(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-3 ms-5">
          <?php foreach ($Auxiliar_de_escritório as $job) : ?>
            <?php include('templates/job_card_adm.php') ?>
          <?php endforeach; ?>
          <div class="col">
            <a href="<?= $BASE_URL ?>new_job.php" style="text-decoration: none;">
              <div class="card zoom-effect">
                <div class="card-body job-card-plus">
                  <i class="fa-regular fa-square-plus"></i>
                </div>
              </div>
            </a>
          </div>
        </div>
      <?php endif ?>
    </div>

    <div id="div992px4" class="my-div992px" style="display: none;">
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
                <a class="dropdown-item" href="#" onclick="showDive992px(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(13)">Representante_comercial</a>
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
                <a class="dropdown-item" href="#" onclick="showDive992px(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-3 ms-5">
          <?php foreach ($Recepcionista as $job) : ?>
            <?php include('templates/job_card_adm.php') ?>
          <?php endforeach; ?>
          <div class="col">
            <a href="<?= $BASE_URL ?>new_job.php" style="text-decoration: none;">
              <div class="card zoom-effect">
                <div class="card-body job-card-plus">
                  <i class="fa-regular fa-square-plus"></i>
                </div>
              </div>
            </a>
          </div>
        </div>
      <?php endif ?>
    </div>


    <div id="div992px5" class="my-div992px" style="display: none;">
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
                <a class="dropdown-item" href="#" onclick="showDive992px(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(13)">Representante_comercial</a>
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
                <a class="dropdown-item" href="#" onclick="showDive992px(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-3 ms-5">
          <?php foreach ($Gerente_de_Departamento_Pessoal as $job) : ?>
            <?php include('templates/job_card_adm.php') ?>
          <?php endforeach; ?>
          <div class="col">
            <a href="<?= $BASE_URL ?>new_job.php" style="text-decoration: none;">
              <div class="card zoom-effect">
                <div class="card-body job-card-plus">
                  <i class="fa-regular fa-square-plus"></i>
                </div>
              </div>
            </a>
          </div>
        </div>
      <?php endif ?>
    </div>

    <div id="div992px6" class="my-div992px" style="display: none;">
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
                <a class="dropdown-item" href="#" onclick="showDive992px(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(13)">Representante_comercial</a>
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
                <a class="dropdown-item" href="#" onclick="showDive992px(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-3 ms-5">
          <?php foreach ($Auxiliar_de_enfermagem as $job) : ?>
            <?php include('templates/job_card_adm.php') ?>
          <?php endforeach; ?>
          <div class="col">
            <a href="<?= $BASE_URL ?>new_job.php" style="text-decoration: none;">
              <div class="card zoom-effect">
                <div class="card-body job-card-plus">
                  <i class="fa-regular fa-square-plus"></i>
                </div>
              </div>
            </a>
          </div>
        </div>
      <?php endif ?>
    </div>

    <div id="div992px7" class="my-div992px" style="display: none;">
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
                <a class="dropdown-item" href="#" onclick="showDive992px(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(13)">Representante_comercial</a>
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
                <a class="dropdown-item" href="#" onclick="showDive992px(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-3 ms-5">
          <?php foreach ($Auxiliar_de_limpeza as $job) : ?>
            <?php include('templates/job_card_adm.php') ?>
          <?php endforeach; ?>
          <div class="col">
            <a href="<?= $BASE_URL ?>new_job.php" style="text-decoration: none;">
              <div class="card zoom-effect">
                <div class="card-body job-card-plus">
                  <i class="fa-regular fa-square-plus"></i>
                </div>
              </div>
            </a>
          </div>
        </div>
      <?php endif ?>
    </div>

    <div id="div992px8" class="my-div992px" style="display: none;">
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
                <a class="dropdown-item" href="#" onclick="showDive992px(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(13)">Representante_comercial</a>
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
                <a class="dropdown-item" href="#" onclick="showDive992px(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-3 ms-5">
          <?php foreach ($Porteiro as $job) : ?>
            <?php include('templates/job_card_adm.php') ?>
          <?php endforeach; ?>
          <div class="col">
            <a href="<?= $BASE_URL ?>new_job.php" style="text-decoration: none;">
              <div class="card zoom-effect">
                <div class="card-body job-card-plus">
                  <i class="fa-regular fa-square-plus"></i>
                </div>
              </div>
            </a>
          </div>
        </div>
      <?php endif ?>
    </div>

    <div id="div992px9" class="my-div992px" style="display: none;">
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
                <a class="dropdown-item" href="#" onclick="showDive992px(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(13)">Representante_comercial</a>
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
                <a class="dropdown-item" href="#" onclick="showDive992px(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-3 ms-5">
          <?php foreach ($Jardineiro as $job) : ?>
            <?php include('templates/job_card_adm.php') ?>
          <?php endforeach; ?>
          <div class="col">
            <a href="<?= $BASE_URL ?>new_job.php" style="text-decoration: none;">
              <div class="card zoom-effect">
                <div class="card-body job-card-plus">
                  <i class="fa-regular fa-square-plus"></i>
                </div>
              </div>
            </a>
          </div>
        </div>
      <?php endif ?>
    </div>

    <div id="div992px10" class="my-div992px" style="display: none;">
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
                <a class="dropdown-item" href="#" onclick="showDive992px(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(13)">Representante_comercial</a>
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
                <a class="dropdown-item" href="#" onclick="showDive992px(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(13)">Representante_comercial</a>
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
                <a class="dropdown-item" href="#" onclick="showDive992px(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-3 ms-5">
          <?php foreach ($Técnico_logística as $job) : ?>
            <?php include('templates/job_card_adm.php') ?>
          <?php endforeach; ?>
          <div class="col">
            <a href="<?= $BASE_URL ?>new_job.php" style="text-decoration: none;">
              <div class="card zoom-effect">
                <div class="card-body job-card-plus">
                  <i class="fa-regular fa-square-plus"></i>
                </div>
              </div>
            </a>
          </div>
        </div>
      <?php endif ?>
    </div>

    <div id="div992px11" class="my-div992px" style="display: none;">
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
                <a class="dropdown-item" href="#" onclick="showDive992px(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(13)">Representante_comercial</a>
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
                <a class="dropdown-item" href="#" onclick="showDive992px(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-3 ms-5">
          <?php foreach ($Compras as $job) : ?>
            <?php include('templates/job_card_adm.php') ?>
          <?php endforeach; ?>
          <div class="col">
            <a href="<?= $BASE_URL ?>new_job.php" style="text-decoration: none;">
              <div class="card zoom-effect">
                <div class="card-body job-card-plus">
                  <i class="fa-regular fa-square-plus"></i>
                </div>
              </div>
            </a>
          </div>
        </div>
      <?php endif ?>
    </div>

    <div id="div992px12" class="my-div992px" style="display: none;">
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
                <a class="dropdown-item" href="#" onclick="showDive992px(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(13)">Representante_comercial</a>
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
                <a class="dropdown-item" href="#" onclick="showDive992px(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-3 ms-5">
          <?php foreach ($Vendedor as $job) : ?>
            <?php include('templates/job_card_adm.php') ?>
          <?php endforeach; ?>
          <div class="col-3">
            <a href="<?= $BASE_URL ?>new_job.php" style="text-decoration: none;">
              <div class="card zoom-effect">
                <div class="card-body job-card-plus">
                  <i class="fa-regular fa-square-plus"></i>
                </div>
              </div>
            </a>
          </div>
        </div>
      <?php endif ?>
    </div>


    <div id="div992px13" class="my-div992px" style="display: none;">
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
                <a class="dropdown-item" href="#" onclick="showDive992px(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(13)">Representante_comercial</a>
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
                <a class="dropdown-item" href="#" onclick="showDive992px(1)">Vagas recentes</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(2)">Auxiliar_administrativo</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(3)">Auxiliar_de_escritório</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(4)">Recepcionista</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(5)">Gerente_de_Departamento_Pessoal</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(6)">Auxiliar_de_enfermagem</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(7)">Auxiliar_de_limpeza</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(8)">Porteiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(9)">Jardineiro</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(10)">Técnico_logística</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(11)">Compras</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(12)">Vendedor</a>
                <a class="dropdown-item" href="#" onclick="showDive992px(13)">Representante_comercial</a>
                <!-- Adicione as outras opções de div aqui -->
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-3 ms-5">
          <?php foreach ($Representante_comercial as $job) : ?>
            <?php include('templates/job_card_adm.php') ?>
          <?php endforeach; ?>
          <div class="col">
            <a href="<?= $BASE_URL ?>new_job.php" style="text-decoration: none;">
              <div class="card zoom-effect">
                <div class="card-body job-card-plus">
                  <i class="fa-regular fa-square-plus"></i>
                </div>
              </div>
            </a>
          </div>
        </div>
      <?php endif ?>
    </div>
  </div>
<?php elseif ($userData) : ?>
  <div class="container">
    <div class="row mt-3 text-center">
      <strong>
        <h4 class="bold">Descubra as oportunidades mais recentes!</h4>
      </strong>
      <small>Aqui está uma lista atualizada das vagas disponíveis.</small>
    </div>
    <div class="row">
      <div class="col-12">
        <!-- Dropdown -->
        <div class="dropdown d-grid gap-2">
          <button class="btn dropdown-toggle m-4" type="button" id="job-card-category-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            Separar por: <span class="bold">categoria</span>
          </button>
          <div class="dropdown-menu" aria-labelledby="job-card-category-btn">
            <a class="dropdown-item" href="#" onclick="showDive992px(1)">Vagas recentes</a>
            <a class="dropdown-item" href="#" onclick="showDive992px(2)">Auxiliar_administrativo</a>
            <a class="dropdown-item" href="#" onclick="showDive992px(3)">Auxiliar_de_escritório</a>
            <a class="dropdown-item" href="#" onclick="showDive992px(4)">Recepcionista</a>
            <a class="dropdown-item" href="#" onclick="showDive992px(5)">Gerente_de_Departamento_Pessoal</a>
            <a class="dropdown-item" href="#" onclick="showDive992px(6)">Auxiliar_de_enfermagem</a>
            <a class="dropdown-item" href="#" onclick="showDive992px(7)">Auxiliar_de_limpeza</a>
            <a class="dropdown-item" href="#" onclick="showDive992px(8)">Porteiro</a>
            <a class="dropdown-item" href="#" onclick="showDive992px(9)">Jardineiro</a>
            <a class="dropdown-item" href="#" onclick="showDive992px(10)">Técnico_logística</a>
            <a class="dropdown-item" href="#" onclick="showDive992px(11)">Compras</a>
            <a class="dropdown-item" href="#" onclick="showDive992px(12)">Vendedor</a>
            <a class="dropdown-item" href="#" onclick="showDive992px(13)">Representante_comercial</a>
            <!-- Adicione as outras opções de div aqui -->
          </div>
        </div>
      </div>
    </div>
    <!-- Divs -->
    <div id="div992px1" class="my-div992px mt-5 content-index">
      <div class="content-user" id="content_primary">
        <div class="row row-cols-1 row-cols-md-3 g-4 d-flex justify-content-center">
        <?php foreach ($latestJobs as $job) : ?>
            <?php include('templates/job_card/job_card_992px.php') ?>
          <?php endforeach; ?>
          </div>
          <?php if (count($latestJobs) === 0) : ?>
            <div class="row row-cols-1 row-cols-md-3 g-4 d-flex justify-content-center">
            <div id="container-test">
              <div class="text-center">
                <img id="image-test" src="imgs/search.png" alt="Imagem" />
                <h2 class="bold" id="image-test" style="font-size: 74px;">Oops!</h2>
                <p class="bold" id="image-test">Nenhuma vaga para auxiliar administrativo foi encontrada</p>
              </div>
            </div>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div id="div992px2" class="my-div992px"  style="display: none;">
      <div class="content-user" id="content_primary">
      <div class="row row-cols-1 row-cols-md-3 g-4 d-flex justify-content-center">
        <?php foreach ($Auxiliar_administrativo as $job) : ?>
            <?php include('templates/job_card/job_card_992px.php') ?>
          <?php endforeach; ?>
          </div>
          <?php if (count($Auxiliar_administrativo) === 0) : ?>
            <div class="row row-cols-1 row-cols-md-3 g-4 d-flex justify-content-center mt-5">
            <div id="container-test">
              <div class="text-center">
                <img id="image-test" src="imgs/search.png" alt="Imagem" width="82px" />
                <h2 class="bold" id="image-test" style="font-size: 74px;">Oops!</h2>
                <p class="bold" id="image-test">Nenhuma vaga para auxiliar administrativo foi encontrada</p>
              </div>
            </div>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div id="div992px3" class="my-div992px"  style="display: none;">
      <div class="content-user" id="content_primary">
        <div class="row row-cols-1 row-cols-md-3 g-4 d-flex justify-content-center">
        <?php foreach ($Auxiliar_de_escritório as $job) : ?>
            <?php include('templates/job_card/job_card_992px.php') ?>
          <?php endforeach; ?>
          </div>
          <?php if (count($Auxiliar_de_escritório) === 0) : ?>
            <div class="row row-cols-1 row-cols-md-3 g-4 d-flex justify-content-center pt-5">
            <div id="container-test">
              <div class="text-center">
                <img id="image-test" src="imgs/search.png" alt="Imagem" width="82px" />
                <h2 class="bold" id="image-test" style="font-size: 74px;">Oops!</h2>
                <p class="bold" id="image-test">Nenhuma vaga para auxiliar de escritório foi encontrada</p>
              </div>
            </div>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div id="div992px4" class="my-div992px"  style="display: none;">
      <div class="content-user" id="content_primary">
        <div class="row row-cols-1 row-cols-md-3 g-4 d-flex justify-content-center">
        <?php foreach ($Recepcionista as $job) : ?>
            <?php include('templates/job_card/job_card_992px.php') ?>
          <?php endforeach; ?>
          </div>
          <?php if (count($Recepcionista) === 0) : ?>
            <div class="row row-cols-1 row-cols-md-3 g-4 d-flex justify-content-center pt-5">
            <div id="container-test">
              <div class="text-center">
                <img id="image-test" src="imgs/search.png" alt="Imagem" width="82px" />
                <h2 class="bold" id="image-test" style="font-size: 74px;">Oops!</h2>
                <p class="bold" id="image-test">Nenhuma vaga para recepcionista foi encontrada</p>
              </div>
            </div>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div id="div992px5" class="my-div992px"  style="display: none;"> 
      <div class="content-user" id="content_primary">
        <div class="row row-cols-1 row-cols-md-3 g-4 d-flex justify-content-center">
        <?php foreach ($Gerente_de_Departamento_Pessoal as $job) : ?>
            <?php include('templates/job_card/job_card_992px.php') ?>
          <?php endforeach; ?>
          </div>
          <?php if (count($Gerente_de_Departamento_Pessoal) === 0) : ?>
            <div class="row row-cols-1 row-cols-md-3 g-4 d-flex justify-content-center pt-5">
            <div id="container-test">
              <div class="text-center">
                <img id="image-test" src="imgs/search.png" alt="Imagem" width="82px" />
                <h2 class="bold" id="image-test" style="font-size: 74px;">Oops!</h2>
                <p class="bold" id="image-test">Nenhuma vaga para gerente de departamento pessoal foi encontrada</p>
              </div>
            </div>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div id="div992px6" class="my-div992px"  style="display: none;">
      <div class="content-user" id="content_primary">
        <div class="row row-cols-1 row-cols-md-3 g-4 d-flex justify-content-center">
        <?php foreach ($Auxiliar_de_enfermagem as $job) : ?>
            <?php include('templates/job_card/job_card_992px.php') ?>
          <?php endforeach; ?>
          </div>
          <?php if (count($Auxiliar_de_enfermagem) === 0) : ?>
            <div class="row row-cols-1 row-cols-md-3 g-4 d-flex justify-content-center pt-5">
            <div id="container-test">
              <div class="text-center">
                <img id="image-test" src="imgs/search.png" alt="Imagem" width="82px" />
                <h2 class="bold" id="image-test" style="font-size: 74px;">Oops!</h2>
                <p class="bold" id="image-test">Nenhuma vaga para auxiliar de enfermagem foi encontrada</p>
              </div>
            </div>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div id="div992px7" class="my-div992px"  style="display: none;">
      <div class="content-user" id="content_primary">
        <div class="row row-cols-1 row-cols-md-3 g-4 d-flex justify-content-center">
        <?php foreach ($Auxiliar_de_limpeza as $job) : ?>
            <?php include('templates/job_card/job_card_992px.php') ?>
          <?php endforeach; ?>
          </div>
          <?php if (count($Auxiliar_de_limpeza) === 0) : ?>
            <div class="row row-cols-1 row-cols-md-3 g-4 d-flex justify-content-center pt-5">
            <div id="container-test">
              <div class="text-center">
                <img id="image-test" src="imgs/search.png" alt="Imagem" width="82px" />
                <h2 class="bold" id="image-test" style="font-size: 74px;">Oops!</h2>
                <p class="bold" id="image-test">Nenhuma vaga para auxiliar de limpeza foi encontrada</p>
              </div>
            </div>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div id="div992px8" class="my-div992px"  style="display: none;">
      <div class="content-user" id="content_primary">
        <div class="row row-cols-1 row-cols-md-3 g-4 d-flex justify-content-center">
        <?php foreach ($Porteiro as $job) : ?>
            <?php include('templates/job_card/job_card_992px.php') ?>
          <?php endforeach; ?>
          </div>
          <?php if (count($Porteiro) === 0) : ?>
            <div class="row row-cols-1 row-cols-md-3 g-4 d-flex justify-content-center pt-5">
            <div id="container-test">
              <div class="text-center">
                <img id="image-test" src="imgs/search.png" alt="Imagem" width="82px" />
                <h2 class="bold" id="image-test" style="font-size: 74px;">Oops!</h2>
                <p class="bold" id="image-test">Nenhuma vaga para porteiro foi encontrada</p>
              </div>
            </div>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div id="div992px9" class="my-div992px"  style="display: none;">
      <div class="content-user" id="content_primary">
        <div class="row row-cols-1 row-cols-md-3 g-4 d-flex justify-content-center">
        <?php foreach ($Jardineiro as $job) : ?>
            <?php include('templates/job_card/job_card_992px.php') ?>
          <?php endforeach; ?>
          </div>
          <?php if (count($Jardineiro) === 0) : ?>
            <div class="row row-cols-1 row-cols-md-3 g-4 d-flex justify-content-center pt-5">
            <div id="container-test">
              <div class="text-center">
                <img id="image-test" src="imgs/search.png" alt="Imagem" width="82px" />
                <h2 class="bold" id="image-test" style="font-size: 74px;">Oops!</h2>
                <p class="bold" id="image-test">Nenhuma vaga para jardineiro foi encontrada</p>
              </div>
            </div>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div id="div992px10" class="my-div992px"  style="display: none;">
      <div class="content-user" id="content_primary">
        <div class="row row-cols-1 row-cols-md-3 g-4 d-flex justify-content-center">
        <?php foreach ($Técnico_logística as $job) : ?>
            <?php include('templates/job_card/job_card_992px.php') ?>
          <?php endforeach; ?>
          </div>
          <?php if (count($Técnico_logística) === 0) : ?>
            <div class="row row-cols-1 row-cols-md-3 g-4 d-flex justify-content-center pt-5">
            <div id="container-test">
              <div class="text-center">
                <img id="image-test" src="imgs/search.png" alt="Imagem" width="82px" />
                <h2 class="bold" id="image-test" style="font-size: 74px;">Oops!</h2>
                <p class="bold" id="image-test">Nenhuma vaga para técnico logística foi encontrada</p>
              </div>
            </div>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div id="div992px11" class="my-div992px"  style="display: none;">
      <div class="content-user" id="content_primary">
        <div class="row row-cols-1 row-cols-md-3 g-4 d-flex justify-content-center">
        <?php foreach ($Compras as $job) : ?>
            <?php include('templates/job_card/job_card_992px.php') ?>
          <?php endforeach; ?>
          </div>
          <?php if (count($Compras) === 0) : ?>
            <div class="row row-cols-1 row-cols-md-3 g-4 d-flex justify-content-center pt-5">
            <div id="container-test">
              <div class="text-center">
                <img id="image-test" src="imgs/search.png" alt="Imagem" width="82px" />
                <h2 class="bold" id="image-test" style="font-size: 74px;">Oops!</h2>
                <p class="bold" id="image-test">Nenhuma vaga para compras foi encontrada</p>
              </div>
            </div>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div id="div992px12" class="my-div992px"  style="display: none;">
      <div class="content-user" id="content_primary" >
        <div class="row row-cols-1 row-cols-md-3 g-4 d-flex justify-content-center">
        <?php foreach ($Vendedor as $job) : ?>
            <?php include('templates/job_card/job_card_992px.php') ?>
          <?php endforeach; ?>
          </div>
          <?php if (count($Vendedor) === 0) : ?>
            <div class="row row-cols-1 row-cols-md-3 g-4 d-flex justify-content-center pt-5">
            <div id="container-test">
              <div class="text-center">
                <img id="image-test" src="imgs/search.png" alt="Imagem" width="82px" />
                <h2 class="bold" id="image-test" style="font-size: 74px;">Oops!</h2>
                <p class="bold" id="image-test">Nenhuma vaga para vendedor foi encontrada</p>
              </div>
            </div>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div id="div992px13" class="my-div992px" style="display: none;">
      <div class="content-user" id="content_primary">
        <div class="row row-cols-1 row-cols-md-3 g-4 d-flex justify-content-center">
        <?php foreach ($Representante_comercial as $job) : ?>
            <?php include('templates/job_card/job_card_992px.php') ?>
          <?php endforeach; ?>
          </div>
          <?php if (count($Representante_comercial) === 0) : ?>
            <div class="row row-cols-1 row-cols-md-3 g-4 d-flex justify-content-center pt-5">
            <div id="container-test">
              <div class="text-center">
                <img id="image-test" src="imgs/search.png" alt="Imagem" width="82px" />
                <h2 class="bold" id="image-test" style="font-size: 74px;">Oops!</h2>
                <p class="bold" id="image-test">Nenhuma vaga para representante comercial foi encontrada</p>
              </div>
            </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
      

  </div>
<?php endif ?>
<script>
  function showDive992px(divNumber) {
    // Oculta todas as divs
    var divs = document.getElementsByClassName('my-div992px');
    for (var i = 0; i < divs.length; i++) {
      divs[i].style.display = 'none';
    }

    // Exibe a div selecionada
    var selectedDiv = document.getElementById('div992px' + divNumber);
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

    document.addEventListener('DOMContentLoaded', function() {
        var reveals = document.querySelectorAll('.content-index');
        var windowHeight = window.innerHeight;
        var scrollDirection = 0;
        var prevScrollY = window.pageYOffset;

        window.addEventListener('scroll', revealContent);

        function revealContent() {
            var currentScrollY = window.pageYOffset;

            if (currentScrollY > prevScrollY) {
                scrollDirection = 1; // Scroll para baixo
            } else {
                scrollDirection = -1; // Scroll para cima
            }

            prevScrollY = currentScrollY;

            for (var i = 0; i < reveals.length; i++) {
                var revealTop = reveals[i].getBoundingClientRect().top;
                var revealPoint = 50;

                if (scrollDirection === 1 && revealTop < windowHeight - revealPoint) {
                    reveals[i].classList.add('show');
                } else if (scrollDirection === -1 && revealTop > windowHeight - revealPoint) {
                    reveals[i].classList.remove('show');
                }
            }
        }

        // Transição inicial ao carregar a página
        reveals[0].classList.add('show');
        reveals[0].classList.remove('initial-transition');

        revealContent();
    });
</script>