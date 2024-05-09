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
            <?php include('templates/job_card/save_job/save_job_default.php') ?>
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
              <a href="#" id="job-card-apply-button" class="text-center"><button type="button" class="btn btn-sm ps-2 pe-2" id="job-card-apply-button" data-bs-toggle="modal" data-bs-target="#jobCardModal1Default">Candidatar</button></a>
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


