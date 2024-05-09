<?php if ($alreadySaved): ?>
  <button type="button" class="btn" id="btn-card-dropup" data-bs-toggle="modal" data-bs-target="#jobCardModal2Default"><i class="fa-regular fa-bookmark"></i><span class="ms-2">Salvar</span></button>
  <?php else: ?>
    <form action="<?= $BASE_URL ?>save_job_process.php"  method="POST">
  <input type="hidden" name="type" value="create">
  <input type="hidden" name="users_id" value="<?= $userData->id ?>">
  <input type="hidden" name="jobs_id" value="<?= $job-> id ?>">
  <input type="hidden" name="title" value="<?= $job-> title ?>">
  <input type="hidden" name="description" value="<?= $job-> description ?>">
  <input type="hidden" name="period" value="<?= $job-> period ?>">
  <input type="hidden" name="location" value="<?= $job-> location ?>">
  <input type="hidden" name="category" value="<?= $job-> category ?>">
  <input type="hidden" name="requirements" value="<?= $job-> requirements ?>">
  <input type="hidden" name="skills" value="<?= $job-> skills ?>">
  <input type="hidden" name="responsibilities" value="<?= $job-> responsibilities ?>">
  <input type="hidden" name="contract" value="<?= $job-> contract ?>">
  <input type="hidden" name="benefits" value="<?= $job-> benefits ?>">
  <input type="hidden" name="workload" value="<?= $job-> workload ?>">
  <input type="hidden" name="image" value="<?= $job-> image ?>">
  <input type="hidden" name="date" value="<?= $job-> date ?>">
  <input type="hidden" name="time" value="<?= $job-> time ?>">
  <button type="submit" class="btn" id="btn-card-dropup"><i class="fa-regular fa-bookmark"></i><span class="ms-2">Salvar</span></button>
</form>
    <?php endif ?>