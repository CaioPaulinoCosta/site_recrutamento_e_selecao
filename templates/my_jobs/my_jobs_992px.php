<div class="container">

<div class="row mt-3 ms-5">
    <h2 class="bold">Vagas que você postou recentemente</h2>
    <small><p>Edite ou delete uma vaga que você postou!</p></small>
<?php foreach($adminJobs as $job): ?>
    <div class="col-3 mt-5 job-card" id="job-card">
    <div class="card zoom-effect">
    <img class="m-3" src="<?= $BASE_URL ?>imgs/card-pp-logo.png" width="52px" alt="...">
    <div class="card-body">
        <h5 class="card-title bold"><?= $job-> title ?></h5>
        <small>
          <p class="card-text text-limit" id="myText"><?= $job-> description ?></p>
        </small>
        <div>
          <div class="mt-3">
          <small class="card-tag-1 p-1"><i class="fa-sharp fa-solid fa-location-dot"></i><span class="ms-2"><?= $job-> location ?></span></small>
          <small class="card-tag-1 p-1 ms-2"><i class="fa-solid fa-briefcase"></i><span class="ms-2"><?= $job-> contract ?></span></small>
          <small class="card-tag-1 p-1 ms-2"><i class="fa-solid fa-paperclip"></i><span class="ms-2"><?= $job-> category ?></span></small>
          </div>
        </div>
        <div class="row">
          <div class="col-6">
          <div class="d-grid gap-2 mt-3">
            <a href="<?= $BASE_URL ?>edit_job.php?id=<?= $job-> id ?>" id="job-card-details-button" class="text-center"><button type="button" class="btn btn-sm ps-2 pe-2" id="job-card-details-button"><i class="fa-solid fa-pen"></i><span class="ms-1">Editar</span></button></a>
        </div>
          </div>
          <div class="col-6">
          <form action="<?= $BASE_URL ?>job_process.php" method="POST">
          <input type="hidden" name="type" value="delete">
          <input type="hidden" name="id" value="<?= $job->id ?>">
            <div class="d-grid gap-2 mt-3">
            <button type="submit" class="btn btn-sm ps-2 pe-2" id="job-card-details-button"><i class="fa-solid fa-trash"></i><span class="ms-1">Exlcuir</span></button>
            </div>
            </form>
          </div>
        </div>
      </div>
      <div class="card-footer">
        <small class="text-body-secondary"><i class="fa-solid fa-calendar" style="color: #afafaf;"></i><span class="ms-2" style="color: #afafaf;">Postado em <?= $job-> date ?> às <?= $job-> time ?></span></small>
      </div>
    </div>
  </div>
          <?php endforeach; ?>
        </div>
</div>