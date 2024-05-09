<?php if ($userData) : ?>
  <div class="container">
    <div class="row mt-3 ms-5">
      <strong>
        <h4 class="bold">Lista contendo todas as vagas que você salvou!</h4>
      </strong>
      <small>Aqui está uma lista atualizada de suas vagas.</small>
    </div>
    <div class="row mb-5">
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
    <div id="div1" class="my-div">
      <div class="content-user" id="content_primary">
        <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach ($userSavedJobs as $job) : ?>
          <?php include('templates/saved_job_card.php') ?>
          <?php endforeach; ?>
          </div>
          <?php if (count($userSavedJobs) === 0) : ?>
              <div id="nothingFoundMobile2" class="img-fluid">
              </div>
          <?php endif; ?>
        </div>
      </div>

      <div id="div2" class="my-div"  style="display: none;">
      <div class="content-user" id="content_primary">
        <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach ($Auxiliar_administrativo as $job) : ?>
            <?php include('templates/saved_job_card.php') ?>
          <?php endforeach; ?>
          </div>
          <?php if (count($Auxiliar_administrativo) === 0) : ?>
            <div id="nothingFoundMobile2" class="img-fluid">
              </div>
          <?php endif; ?>
        </div>
      </div>

      <div id="div3" class="my-div"  style="display: none;">
      <div class="content-user" id="content_primary">
        <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach ($Auxiliar_de_escritório as $job) : ?>
            <?php include('templates/saved_job_card.php') ?>
          <?php endforeach; ?>
          </div>
          <?php if (count($Auxiliar_de_escritório) === 0) : ?>
            <div id="nothingFoundMobile2" class="img-fluid">
              </div>
          <?php endif; ?>
        </div>
      </div>

      <div id="div4" class="my-div"  style="display: none;">
      <div class="content-user" id="content_primary">
        <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach ($Recepcionista as $job) : ?>
            <?php include('templates/saved_job_card.php') ?>
          <?php endforeach; ?>
          </div>
          <?php if (count($Recepcionista) === 0) : ?>
            <div id="nothingFoundMobile2" class="img-fluid">
              </div>
          <?php endif; ?>
        </div>
      </div>

      <div id="div5" class="my-div"  style="display: none;"> 
      <div class="content-user" id="content_primary">
        <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach ($Gerente_de_Departamento_Pessoal as $job) : ?>
            <?php include('templates/saved_job_card.php') ?>
          <?php endforeach; ?>
          </div>
          <?php if (count($Gerente_de_Departamento_Pessoal) === 0) : ?>
            <div id="nothingFoundMobile2" class="img-fluid">
              </div>
          <?php endif; ?>
        </div>
      </div>

      <div id="div6" class="my-div"  style="display: none;">
      <div class="content-user" id="content_primary">
        <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach ($Auxiliar_de_enfermagem as $job) : ?>
            <?php include('templates/saved_job_card.php') ?>
          <?php endforeach; ?>
          </div>
          <?php if (count($Auxiliar_de_enfermagem) === 0) : ?>
            <div id="nothingFoundMobile2" class="img-fluid">
              </div>
          <?php endif; ?>
        </div>
      </div>

      <div id="div7" class="my-div"  style="display: none;">
      <div class="content-user" id="content_primary">
        <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach ($Auxiliar_de_limpeza as $job) : ?>
            <?php include('templates/saved_job_card.php') ?>
          <?php endforeach; ?>
          </div>
          <?php if (count($Auxiliar_de_limpeza) === 0) : ?>
            <div id="nothingFoundMobile2" class="img-fluid">
              </div>
          <?php endif; ?>
        </div>
      </div>

      <div id="div8" class="my-div"  style="display: none;">
      <div class="content-user" id="content_primary">
        <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach ($Porteiro as $job) : ?>
            <?php include('templates/saved_job_card.php') ?>
          <?php endforeach; ?>
          </div>
          <?php if (count($Porteiro) === 0) : ?>
            <div id="nothingFoundMobile2" class="img-fluid">
              </div>
          <?php endif; ?>
        </div>
      </div>

      <div id="div9" class="my-div"  style="display: none;">
      <div class="content-user" id="content_primary">
        <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach ($Jardineiro as $job) : ?>
            <?php include('templates/saved_job_card.php') ?>
          <?php endforeach; ?>
          </div>
          <?php if (count($Jardineiro) === 0) : ?>
            <div id="nothingFoundMobile2" class="img-fluid">
              </div>
          <?php endif; ?>
        </div>
      </div>

      <div id="div10" class="my-div"  style="display: none;">
      <div class="content-user" id="content_primary">
        <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach ($Técnico_logística as $job) : ?>
            <?php include('templates/saved_job_card.php') ?>
          <?php endforeach; ?>
          </div>
          <?php if (count($Técnico_logística) === 0) : ?>
            <div id="nothingFoundMobile2" class="img-fluid">
              </div>
          <?php endif; ?>
        </div>
      </div>

      <div id="div11" class="my-div"  style="display: none;">
      <div class="content-user" id="content_primary">
        <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach ($Compras as $job) : ?>
            <?php include('templates/saved_job_card.php') ?>
          <?php endforeach; ?>
          </div>
          <?php if (count($Compras) === 0) : ?>
            <div id="nothingFoundMobile2" class="img-fluid">
              </div>
          <?php endif; ?>
        </div>
      </div>

      <div id="div12" class="my-div"  style="display: none;">
      <div class="content-user" id="content_primary" >
        <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach ($Vendedor as $job) : ?>
            <?php include('templates/saved_job_card.php') ?>
          <?php endforeach; ?>
          </div>
          <?php if (count($Vendedor) === 0) : ?>
            <div id="nothingFoundMobile2" class="img-fluid">
              </div>
          <?php endif; ?>
        </div>
      </div>

      <div id="div13" class="my-div" style="display: none;">
      <div class="content-user" id="content_primary">
        <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach ($Representante_comercial as $job) : ?>
            <?php include('templates/saved_job_card.php') ?>
          <?php endforeach; ?>
          </div>
          <?php if (count($Representante_comercial) === 0) : ?>
            <div id="nothingFoundMobile2" class="img-fluid">
              </div>
          <?php endif; ?>
        </div>
      </div>
      

  </div>
<?php endif ?>