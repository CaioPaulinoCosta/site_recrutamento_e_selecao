<?php
require_once("templates/header.php");
require_once("models/Job.php");
require_once("dao/JobDAO.php");
require_once("dao/ApplicationDAO.php");

$id = filter_input(INPUT_GET, "id");

$job;
$jobDao = new JobDAO($conn, $BASE_URL);
$applicationDao = new ApplicationDAO($conn, $BASE_URL);


if (empty($id)) {

  $message->setMessage("A aula não foi encontrada!", "error", "index.php");
} else {

  $job = $jobDao->findById($id);

  if (!$job) {

    $message->setMessage("A aula não foi encontrada!", "error", "index.php");
  }
}


$jobApplications = $applicationDao->getJobsApplications($job->id);

?>

<div class="container">
  <h2 class="mt-3">Curriculos enviados para a vaga: <?= $job->title ?></h2>
  <p>Veja a lista de todos curriculos enviados para essa vaga!</p>

  <?php if (empty($jobApplications)) : ?>
    <div class="container empty-warn">
      <img src="imgs/empty.png" alt="Imagem" class="imagem-centralizada" width="350px">
      <h2 class="texto w-50 text-center">Nenhum currículo enviado para esta vaga até o momento.</h2>
    </div>
  <?php else : ?>
    <?php foreach ($jobApplications as $index => $applications) : ?>
      <?php $downloadLink = "download.php?id=" . $applications->id; ?>
      <div class="accordion accordion-flush" id="accordionFlushExample<?= $index ?>">
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse<?= $index ?>" aria-expanded="false" aria-controls="flush-collapse<?= $index ?>">
              Curriculo enviado por: <?= $applications->candidate_name . " " . $applications->candidate_lastname ?>
            </button>
          </h2>
          <div id="flush-collapse<?= $index ?>" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample<?= $index ?>">
            <div class="accordion-body">
              <form id="meuFormulario" action="<?= $BASE_URL ?>application_process.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="type" value="create">
                <input type="hidden" name="jobs_id" value="<?= $job->id ?>">
                <div class="form pt-5 ps-5 pe-5" id="div1_<?= $index ?>">
                  <!-- ... -->
                  <h2>Dados Pessoais</h2>
                  <div class="row">
                    <div class="col mt-3">
                      <strong><label for="">Nome</label></strong>
                      <input type="text" class="form-control" name="candidate_name" value="<?= $applications->candidate_name ?>" disabled>
                    </div>
                    <div class="col mt-3">
                      <strong><label for="">Sobrenome</label></strong>
                      <input type="text" class="form-control" name="candidate_lastname" value="<?= $applications->candidate_lastname ?>" disabled>
                    </div>
                  </div>
                  <div class="row pb-3" style="border-bottom: 2px solid #dddddd;">
                    <div class="col-12 mt-3">
                      <strong><label for="">Telefone</label></strong>
                      <input type="text" class="form-control" name="candidate_phone" value="<?= $applications->candidate_phone ?>" disabled>
                    </div>
                  </div>
                  <?php if ($applications->candidate_marial_status === "Feminino") : ?>
                    <div class="row mt-3 pb-3" style="border-bottom: 2px solid #dddddd;">
                      <div class="col">
                        <strong><label for="">Sexo</label></strong>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="candidate_gender" value="Feminino" checked disabled>
                          <label class="form-check-label">
                            Feminino
                          </label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="candidate_gender" value="Masculino" disabled>
                          <label class="form-check-label">
                            Masculino
                          </label>
                        </div>
                      </div>
                    </div>
                  <?php else : ?>
                    <div class="row mt-3 pb-3" style="border-bottom: 2px solid #dddddd;">
                      <div class="col">
                        <strong><label for="">Sexo</label></strong>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="candidate_gender" value="Feminino" disabled>
                          <label class="form-check-label">
                            Feminino
                          </label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="candidate_gender" value="Masculino" checked disabled>
                          <label class="form-check-label">
                            Masculino
                          </label>
                        </div>
                      </div>
                    </div>
                  <?php endif ?>
                  <div class="row mt-3 pb-3 " style="border-bottom: 2px solid #dddddd;">
                    <div class="col">
                      <strong><label for="">Data de Nascimento</label></strong>
                      <input type="date" class="form-control" name="candidate_birthday" value="<?= $applications->candidate_birthday ?>" disabled>
                    </div>
                    <div class="col">
                      <strong><label for="">Estado Civil</label></strong>
                      <select class="form-select" aria-label="Default select example" name="candidate_marial_status" disabled>
                        <option value=""><?= $applications->candidate_marial_status ?></option>
                      </select>
                    </div>
                  </div>
                  <div class="row mt-3 pb-3" style="border-bottom: 2px solid #dddddd;">
                    <div class="col mt-3">
                      <strong><label for="">RG</label></strong>
                      <input type="text" class="form-control" name="candidate_rg" value="<?= $applications->candidate_rg ?>" disabled>
                    </div>
                    <div class="col mt-3">
                      <strong><label for="">CPF</label></strong>
                      <input type="text" class="form-control" name="candidate_cpf" value="<?= $applications->candidate_cpf ?>" disabled>
                    </div>
                  </div>
                  <div class="row mt-3 pb-3">
                    <div class="col mt-3">
                      <strong><label for="">Estado</label></strong>
                      <select class="form-select" aria-label="Default select example" name="candidate_state" disabled>
                        <option value=""><?= $applications->candidate_state ?></option>
                      </select>
                    </div>
                    <div class="col mt-3">
                      <strong><label for="">Cidade</label></strong>
                      <input type="text" class="form-control" name="candidate_city" value="<?= $applications->candidate_city ?>" disabled>
                    </div>
                    <div class="col-12 mt-3">
                      <strong><label for="">Endereço</label></strong>
                      <input type="text" class="form-control" name="candidate_adress" value="<?= $applications->candidate_adress ?>" disabled>
                    </div>
                    <div class="row mt-3">
                      <div class="col-12">
                        <button type="button" class="btn btn-primary" onclick="exibirProximaDiv(<?= $index ?>, 2)">Próximo</button>
                      </div>
                    </div>
                  </div>
              </form>
            </div>
          </div>

            <div class="form ps-5 pe-5 pt-5" id="div2_<?= $index ?>" style="display: none;">
              <h2>Experiencia 01</h2>
              <div class="row">
                <div class="col mt-3">
                  <strong><label for="">Empresa</label></strong>
                  <input type="text" class="form-control" name="experience1_company" value="<?= $applications->experience1_company ?>" disabled>
                </div>
                <div class="col mt-3">
                  <strong><label for="">Cargo</label></strong>
                  <input type="text" class="form-control" name="experience1_role" value="<?= $applications->experience1_role ?>" disabled>
                </div>
              </div>
              <?php if ($applications->experience1_status === "trabalhando") : ?>
                <div class="row mt-3 pb-3" style="border-bottom: 2px solid #dddddd;">
                  <div class="col">
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="experience1_status" id="experience1_status" value="trabalhando" onchange="toggleContent(1)" checked disabled>
                      <label class="form-check-label">
                        Trabalho aqui atualmente
                      </label>
                    </div>
                  </div>
                </div>
              <?php else : ?>
                <div class="row mt-3 pb-3" style="border-bottom: 2px solid #dddddd;">
                  <div class="col">
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="experience1_status" id="experience1_status" value="trabalhando" onchange="toggleContent(1)" disabled>
                      <label class="form-check-label">
                        Trabalho aqui atualmente
                      </label>
                    </div>
                  </div>
                </div>
              <?php endif ?>
              <div class="row mt-3 pb-3" style="border-bottom: 2px solid #dddddd;">
                <strong><label for="">Início</label></strong>
                <div class="col">
                  <select name="experience1_start_month" id="experience1_start_month" class="form-control" disabled>
                    <option value=""><?= $applications->experience1_start_month ?></option>
                  </select>
                </div>
                <div class="col">
                  <select name="experience1_start_year" id="experience1_start_year" class="form-control" disabled>
                    <option value=""><?= $applications->experience1_start_year ?></option>
                  </select>
                </div>
              </div>
              <div class="row mt-3 pb-3" id="conteudo1" style="border-bottom: 2px solid #dddddd;">
                <strong><label for="">Fim</label></strong>
                <div class="col">
                  <select name="experience1_start_month" id="experience1_end_month" class="form-control" disabled>
                    <option value=""><?= $applications->experience1_end_month ?></option>
                  </select>
                </div>
                <div class="col">
                  <select name="experience1_start_year" id="experience1_end_year" class="form-control" disabled>
                    <option value=""><?= $applications->experience1_end_year ?></option>
                  </select>
                </div>
              </div>
              <div class="row mt-3 pb-3">
                <div class="col">
                  <strong><label for="candidate_name">Descreva suas funções nesta vaga</label></strong>
                  <textarea class="form-control w-75" name="experience1_description" id="" cols="10" rows="5" disabled><?= $applications->experience1_description ?></textarea>
                </div>
                <div class="row mt-3">
                  <div class="col-12">
                    <button type="button" class="btn btn-primary" onclick="exibirDivAnterior(<?= $index ?>, 1)">Voltar</button>
                    <button type="button" class="btn btn-primary" onclick="exibirProximaDiv(<?= $index ?>, 3)">Próximo</button>
                  </div>
                </div>
              </div>
            </div>

            <div class="form ps-5 pe-5 pt-5" id="div3_<?= $index ?>" style="display: none;">
              <h2>Experiencia 02</h2>
              <small>
                <p class="pb-3" style="border-bottom: 2px solid #dddddd;">Preencha este formulário com seus dados pessoais.</p>
              </small>
              <div class="row">
                <div class="col mt-3">
                  <strong><label for="">Empresa</label></strong>
                  <input type="text" class="form-control" name="experience2_company" value="<?= $applications->experience1_company ?>" disabled>
                </div>
                <div class="col mt-3">
                  <strong><label for="">Cargo</label></strong>
                  <input type="text" class="form-control" name="experience2_role" value="<?= $applications->experience1_role ?>" disabled>
                </div>
              </div>
              <?php if ($applications->experience2_status === "trabalhando") : ?>
                <div class="row mt-3 pb-3" style="border-bottom: 2px solid #dddddd;">
                  <div class="col">
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="experience2_status" id="experience2_status" value="trabalhando" onchange="toggleContent(2)" checked disabled>
                      <label class="form-check-label">
                        Trabalho aqui atualmente
                      </label>
                    </div>
                  </div>
                </div>
              <?php else : ?>
                <div class="row mt-3 pb-3" style="border-bottom: 2px solid #dddddd;">
                  <div class="col">
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="experience2_status" id="experience2_status" value="trabalhando" onchange="toggleContent(2)" disabled>
                      <label class="form-check-label">
                        Trabalho aqui atualmente
                      </label>
                    </div>
                  </div>
                </div>
              <?php endif ?>
              <div class="row mt-3 pb-3 " style="border-bottom: 2px solid #dddddd;">
                <strong><label for="">Início</label></strong>
                <div class="col">
                  <select name="experience2_start_month" id="experience2_start_month" class="form-control" disabled>
                    <option value=""><?= $applications->experience2_start_month ?></option>
                  </select>
                </div>
                <div class="col">
                  <select name="experience2_start_year" id="experience2_start_year" class="form-control" disabled>
                    <option value=""><?= $applications->experience2_start_year ?></option>
                  </select>
                </div>
              </div>
              <div class="row mt-3 pb-3" id="conteudo2" style="border-bottom: 2px solid #dddddd;">
                <strong><label for="">Fim</label></strong>
                <div class="col">
                  <select name="experience2_end_month" id="experience2_end_month" class="form-control" disabled>
                    <option value=""><?= $applications->experience2_end_month ?></option>
                  </select>
                </div>
                <div class="col">
                  <select name="experience2_end_year" id="experience2_end_year" class="form-control" disabled>
                    <option value=""><?= $applications->experience2_end_year ?></option>
                  </select>
                </div>
              </div>
              <div class="row mt-3 pb-3">
                <div class="col">
                  <strong><label for="candidate_name">Descreva suas funções nesta vaga</label></strong>
                  <textarea class="form-control w-75" name="experience2_description" id="" cols="10" rows="5" disabled><?= $applications->experience1_description ?></textarea>
                </div>
                <div class="row mt-3">
                  <div class="col-12">
                    <button type="button" class="btn btn-primary" onclick="exibirDivAnterior(<?= $index ?>, 2)">Voltar</button>
                    <button type="button" class="btn btn-primary" onclick="exibirProximaDiv(<?= $index ?>, 4)">Próximo</button>
                  </div>
                </div>
              </div>
            </div>

            <div class="form ps-5 pe-5 pt-5" id="div4_<?= $index ?>" style="display: none;">
              <h2>Experiencia 03</h2>
              <small>
                <p class="pb-3" style="border-bottom: 2px solid #dddddd;">Preencha este formulário com seus dados pessoais.</p>
              </small>
              <div class="row">
                <div class="col mt-3">
                  <strong><label for="">Empresa</label></strong>
                  <input type="text" class="form-control" name="experience3_company" value="<?= $applications->experience1_company ?>" disabled>
                </div>
                <div class="col mt-3">
                  <strong><label for="">Cargo</label></strong>
                  <input type="text" class="form-control" name="experience3_role" value="<?= $applications->experience1_role ?>" disabled>
                </div>
              </div>
              <?php if ($applications->experience3_status === "trabalhando") : ?>
                <div class="row mt-3 pb-3" style="border-bottom: 2px solid #dddddd;">
                  <div class="col">
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="experience3_status" id="experience3_status" value="trabalhando" onchange="toggleContent(3)" checked disabled>
                      <label class="form-check-label">
                        Trabalho aqui atualmente
                      </label>
                    </div>
                  </div>
                </div>
              <?php else : ?>
                <div class="row mt-3 pb-3" style="border-bottom: 2px solid #dddddd;">
                  <div class="col">
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="experience3_status" id="experience3_status" value="trabalhando" onchange="toggleContent(3)" disabled>
                      <label class="form-check-label">
                        Trabalho aqui atualmente
                      </label>
                    </div>
                  </div>
                </div>
              <?php endif ?>
              <div class="row mt-3 pb-3 " style="border-bottom: 2px solid #dddddd;">
                <strong><label for="">Início</label></strong>
                <div class="col">
                  <select name="experience3_start_month" id="experience3_start_month" class="form-control" disabled>
                    <option value=""><?= $applications->experience3_start_month ?></option>
                  </select>
                </div>
                <div class="col">
                  <select name="experience3_start_year" id="experience3_start_year" class="form-control" disabled>
                    <option value=""><?= $applications->experience3_start_year ?></option>
                  </select>
                </div>
              </div>
              <div class="row mt-3 pb-3" id="conteudo3" style="border-bottom: 2px solid #dddddd;">
                <strong><label for="">Fim</label></strong>
                <div class="col">
                  <select name="experience3_end_month" id="experience3_end_month" class="form-control" disabled>
                    <option value=""><?= $applications->experience3_end_month ?></option>
                  </select>
                </div>
                <div class="col">
                  <select name="experience3_end_year" id="experience3_end_year" class="form-control" disabled>
                    <option value=""><?= $applications->experience3_end_year ?></option>
                  </select>
                </div>
              </div>
              <div class="row mt-3 pb-3">
                <div class="col">
                  <strong><label for="candidate_name">Descreva suas funções nesta vaga</label></strong>
                  <textarea class="form-control w-75" name="experience3_description" id="" cols="10" rows="5" disabled><?= $applications->experience1_description ?></textarea>
                </div>
                <div class="row mt-3">
                  <div class="col">
                    <label for="">Curriculo enviado por: <?= $applications->candidate_name . " " . $applications->candidate_lastname ?></label>
                    <p><?php echo '<a href="' . $downloadLink . '">Clique aqui para baixar o arquivo</a>'; ?></p>
                  </div>
                </div>
                <div class="row mt-3">
                  <div class="col-12">
                    <button type="button" class="btn btn-primary" onclick="exibirDivAnterior(<?= $index ?>, 3)">Voltar</button>
                  </div>
                </div>
              </div>
            </div>

          </div>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<script>
  var divAtual = 1;
  // Mantenha um objeto para armazenar o estado das divs para cada accordion
  var divStates = {};

  function exibirProximaDiv(index, nextDiv) {
    exibirDiv(index, nextDiv);
  }

  function exibirDivAnterior(index, prevDiv) {
    exibirDiv(index, prevDiv);
  }

  function exibirDiv(index, targetDiv) {
    var accordionId = 'accordionFlushExample' + index;

    for (var i = 1; i <= 4; i++) {
      var div = document.querySelector(`#${accordionId} #div${i}_${index}`);
      if (div) {
        if (i === targetDiv) {
          div.style.display = 'block';
        } else {
          div.style.display = 'none';
        }
      }
    }

    divStates[index] = targetDiv;
  }
</script>

<?php
require_once("templates/footer.php");
?>