<div class="row m-2">
    <h2>Usuários cadastrados no site</h2>
    <small>
        <p>Veja a lista completa com os dados de todos usuários cadastrados no site</p>
    </small>
    <div class="col">
        <div class="accordion accordion-flush" id="accordionFlushExample">
            <?php foreach ($allUsers as $user) : ?>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse-<?php echo $user['id']; ?>" aria-expanded="false" aria-controls="flush-collapse-<?php echo $user['id']; ?>">
                            <?php if ($user['image'] == "") : ?>
                                <div class="navbar-profile" style="background-image: url('<?= $BASE_URL ?>imgs/users/user.jpg');"></div>
                            <?php else : ?>
                                <div class="navbar-profile" style="background-image: url('<?= $BASE_URL ?>imgs/users/<?php echo $user['image']; ?>');"></div>
                            <?php endif ?>
                            <div class="d-flex align-items-center">
                                <strong>
                                    <p class="ms-4"><?php echo $user['name'] . " " . $user['lastname']; ?></p>
                                </strong>
                            </div>
                        </button>
                    </h2>
                    <div id="flush-collapse-<?php echo $user['id']; ?>" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                        <div class="accordion-body">
                            <h4>Informações do usuário</h4>
                            <p><i class="fa-solid fa-hashtag"></i><span class="ms-3"><?php echo $user['id']; ?></span></p>
                            <p><i class="fa-solid fa-user"></i><span class="ms-3"><?php echo $user['name'] . " " . $user['lastname']; ?></span></p>
                            <p><i class="fa-sharp fa-solid fa-location-dot"></i><span class="ms-3"><?php echo $user['adress']; ?></span></p>
                            <p><i class="fa-solid fa-envelope"></i><span class="ms-3"><?php echo $user['email']; ?></span></p>
                            <p><i class="fa-solid fa-phone"></i><span class="ms-3"><?php echo $user['phone']; ?></span></p>
                            <p><i class="fa-solid fa-pen"></i><span class="ms-3"><?php echo $user['bio']; ?></span></p>
                            <p><i class="fa-solid fa-calendar-days"></i><span class="ms-3">Entrou em <?php echo $user['join_date']; ?> às <?php echo $user['join_time']; ?></span></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>