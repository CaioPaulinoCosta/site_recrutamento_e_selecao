<?php if ($adminData) : ?>
    <div class="container-fluid">
        <div class="row content-index initial-transition">
            <img class="img-fluid" id="full-screen-image" src="imgs/job-details-background.png" alt="">
            <div class="row" id="job-details-content">
                <div class="col-lg-12 mt-5">
                    <h2><?= $job->title ?></h2>
                    <small>Postado em <?= $job->date ?></small>
                </div>
                <div class="pb-4" id="first-content">
                    <div class="row w-50">
                        <div class="col-lg-6 mt-5">
                            <i class="fa-solid fa-location-dot"></i> <span class="ms-2"><?= $job->location ?></span>
                        </div>
                        <div class="col-lg-6 mt-5">
                            <i class="fa-solid fa-briefcase"></i> <span class="ms-2"><?= $job->contract ?></span>
                        </div>
                        <div class="col-lg-6 mt-4">
                            <i class="fa-solid fa-clock"></i> <span class="ms-2"><?= $job->workload ?></span>
                        </div>
                    </div>
                </div>
                <div class="mt-3" id="second-content">
                    <h4>DESCRIÇÃO DA VAGA</h4>
                    <p><?= $job->description ?></p>
                    <h4 class="mt-4">REQUISISTOS</h4>
                    <p id="p-requirements-responsibilities-skills"><?= $job->requirements ?></p>
                    <h4 class="mt-4">RESPONSABILIDADES</h4>
                    <p id="p-requirements-responsibilities-skills"><?= $job->responsibilities ?></p>
                    <h4 class="mt-4">HABILIDADES</h4>
                    <p id="p-requirements-responsibilities-skills"><?= $job->skills ?></p>
                    <h4 class="mt-4">BENEFÍCIOS</h4>
                    <p id="p-requirements-responsibilities-skills"><?= $job->benefits ?></p>
                    <h4 class="mt-4">PERÍODO PARA CANDIDATURA</h4>
                    <p class="me-2"><?= $job->period ?></p>
                </div>
            </div>
        </div>
    </div>
<?php elseif ($userData) : ?>
    <?php $alreadyApplying = $applicationDao->hasAlreadyApplying($id, $userData->id); ?>
    <div class="container-fluid">
        <div class="row content-index initial-transition">
            <img class="img-fluid" id="full-screen-image" src="imgs/job-details-background.png" alt="">
            <div class="row" id="job-details-content">
                <div class="col-lg-12 mt-5">
                    <h2><?= $job->title ?></h2>
                    <small>Postado em <?= $job->date ?></small>
                </div>
                <div class="pb-4" id="first-content">
                    <div class="row w-50">
                        <div class="col-lg-6 mt-5">
                            <i class="fa-solid fa-location-dot"></i> <span class="ms-2"><?= $job->location ?></span>
                        </div>
                        <div class="col-lg-6 mt-5">
                            <i class="fa-solid fa-briefcase"></i> <span class="ms-2"><?= $job->contract ?></span>
                        </div>
                        <div class="col-lg-6 mt-4">
                            <i class="fa-solid fa-clock"></i> <span class="ms-2"><?= $job->workload ?></span>
                        </div>
                    </div>
                </div>
                <div class="mt-3" id="second-content">
                    <h4>DESCRIÇÃO DA VAGA</h4>
                    <p><?= $job->description ?></p>
                    <h4 class="mt-4">REQUISISTOS</h4>
                    <p id="p-requirements-responsibilities-skills"><?= $job->requirements ?></p>
                    <h4 class="mt-4">RESPONSABILIDADES</h4>
                    <p id="p-requirements-responsibilities-skills"><?= $job->responsibilities ?></p>
                    <h4 class="mt-4">HABILIDADES</h4>
                    <p id="p-requirements-responsibilities-skills"><?= $job->skills ?></p>
                    <h4 class="mt-4">BENEFÍCIOS</h4>
                    <p id="p-requirements-responsibilities-skills"><?= $job->benefits ?></p>
                    <h4 class="mt-4">PERÍODO PARA CANDIDATURA</h4>
                    <p class="me-2"><?= $job->period ?></p>

                    <?php if (!$alreadyApplying) : ?>
                        <a href="application.php?id=<?= $job->id ?>"><button class="btn btn-secondary mb-5">Candidatar-se a essa vaga</button></a>
                    <?php else : ?>
                        <!-- Button trigger modal -->
                        <button type="button" class="btn btn-secondary mb-5" data-bs-toggle="modal" data-bs-target="#jobDetailsDefault">
                            Candidatar-se a essa vaga
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif ?>





<script>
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

    // Obtém todos os elementos <p> que contêm os parágrafos
    const paragraphs = document.querySelectorAll('#p-requirements-responsibilities-skills');

    // Itera sobre cada parágrafo
    for (let i = 0; i < paragraphs.length; i++) {
        const paragraph = paragraphs[i];

        // Divide o texto original em frases separadas pelo ponto e vírgula ";"
        const frases = paragraph.textContent.split('.');

        // Limpa o conteúdo original do parágrafo
        paragraph.textContent = '';

        // Itera sobre as frases divididas
        for (let j = 0; j < frases.length; j++) {
            // Remove espaços em branco adicionais no início e no fim de cada frase
            const frase = frases[j].trim();

            // Ignora frases vazias
            if (frase !== '') {
                // Cria um elemento <li> para cada frase
                const listItem = document.createElement('li');

                // Define o texto da frase no elemento <li>
                listItem.textContent = frase;

                // Adiciona o elemento <li> ao parágrafo
                paragraph.appendChild(listItem);
            }
        }

        // Define a formatação visual do parágrafo para exibir como uma lista
        paragraph.style.listStyleType = 'disc';
        paragraph.style.marginLeft = '1em';
    }
</script>