<?php
$alreadyApplying = $applicationDao->hasAlreadyApplying($job->id, $userData->id);
$alreadySaved = $savedJobDao->hasAlreadySaved($job->id, $userData->id);
?>

<div class="col job-card" id="job-card">
  <div class="card zoom-effect">
    <div class="row">
      <div class="col">
        <img class="m-3" src="<?= $BASE_URL ?>imgs/card-pp-logo.png" width="52px" alt="...">
      </div>
        <div class="col d-flex justify-content-end">
        <div class="dropup">
          <button class="btn" id="settings-button" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            ...
          </button>
          <ul class="dropdown-menu" style="border: none !important;">
            <?php include('templates/save_job_form.php') ?>
          </ul>
        </div>
      </div>
    </div>
    <div class="card-body">
      <h5 class="card-title bold"><?= $job->title ?></h5>
      <small>
        <p class="card-text text-limit" id="myText"><?= $job->description ?></p>
      </small>
      <div>
        <div class="mt-3">
          <small class="card-tag-1 p-1"><i class="fa-sharp fa-solid fa-location-dot"></i><span class="ms-2"><?= $job->location ?></span></small>
          <small class="card-tag-1 p-1 ms-2"><i class="fa-solid fa-briefcase"></i><span class="ms-2"><?= $job->contract ?></span></small>
          <small class="card-tag-1 p-1 ms-2"><i class="fa-solid fa-paperclip"></i><span class="ms-2"><?= $job->category ?></span></small>
        </div>
      </div>
      <div class="row">
        <div class="col-6">
          <div class="d-grid gap-2 mt-3">
            <a href="<?= $BASE_URL ?>job_details.php?id=<?= $job->id ?>" id="job-card-details-button" class="text-center"><button type="button" class="btn btn-sm ps-2 pe-2" id="job-card-details-button">Detalhes</button></a>
          </div>
        </div>
        <?php if ($alreadyApplying === false) : ?>
          <div class="col-6">
            <div class="d-grid gap-2 mt-3">
              <a href="<?= $BASE_URL ?>application.php?id=<?= $job->id ?>" id="job-card-apply-button" class="text-center"><button type="button" class="btn btn-sm ps-2 pe-2" id="job-card-apply-button">Candidatar</button></a>
            </div>
          </div>
        <?php else : ?>
          <div class="col-6">
            <div class="d-grid gap-2 mt-3">
              <a href="#" id="job-card-apply-button" class="text-center"><button type="button" class="btn btn-sm ps-2 pe-2" id="job-card-apply-button" data-bs-toggle="modal" data-bs-target="#exampleModal">Candidatar</button></a>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
    <div class="card-footer">
      <small class="text-body-secondary"><i class="fa-solid fa-calendar" style="color: #afafaf;"></i><span class="ms-2" style="color: #afafaf;">Postado em <?= $job->date ?> às <?= $job->time ?></span></small>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Você já se candidatou a essa vaga!</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Um curriculo para essa vaga á foi enviado! Aguarde a uma resposta em seu email.<br>
        Você pode enviar um curriculo para uma vaga que ainda não tenha aplicado.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal 2 -->
<div class="modal fade" id="alreadySavedModal" tabindex="-1" aria-labelledby="alreadySavedModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="alreadySavedModalLabel"><i class="fa-solid fa-square-check" style="color: #1CA68D"></i><span class="ms-2">Você já salvou essa vaga!</span></h1>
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
