<style>
    .content-index992px {
        opacity: 0;
        transform: translateY(20px);
        transition: opacity 0.5s ease-in, transform 0.5s ease-in;
    }

    .content-index992px.show992px {
        opacity: 1;
        transform: translateY(0);
    }
</style>

<?php if ($adminData) : ?>
    <div class="container-fluid">
        <div class="row content-index992px initial-transition">
            <img class="img-fluid" id="full-screen-image" src="imgs/job-details-background.png" alt="">
            <div class="row p-4">
                <div class="col-12">
                    <h2 class="bold" style="font-size: 48px;"><?= $job->title ?></h2>
                    <small>
                        <p>Postado em <?= $job->date ?></p>
                    </small>
                </div>
                <div class="col-12 mt-3">
                    <i class="fa-solid fa-location-dot"></i> <span class="ms-2"><?= $job->location ?></span>
                </div>
                <div class="col-12 mt-3">
                    <i class="fa-solid fa-briefcase"></i> <span class="ms-2"><?= $job->contract ?></span>
                </div>
                <div class="col-12 mt-3 pb-3" style="border-bottom: 2px solid #dddddd;">
                    <i class="fa-solid fa-clock"></i> <span class="ms-2"><?= $job->workload ?></span>
                </div>
            </div>
            <div class="row ps-4">
                <div class="col-12">
                    <h4 class="ps-2" style="border-left: 2px solid #1CA68D">Descrição da vaga</h4>
                    <p class="mt-3 text-justify"><?= $job->description ?></p>
                </div>
                <div class="col-12 mt-5">
                    <h4 class="ps-2" style="border-left: 2px solid #1CA68D">Requisitos</h4>
                    <p class="mt-3 text-justify" id="p-requirements-responsibilities-skills992px"><?= $job->requirements ?></p>
                </div>
                <div class="col-12 mt-5 content-index992px">
                    <h4 class="ps-2" style="border-left: 2px solid #1CA68D">Responsabilidades</h4>
                    <p class="mt-3 text-justify" id="p-requirements-responsibilities-skills992px"><?= $job->responsibilities ?></p>
                </div>
                <div class="col-12 mt-5 content-index992px">
                    <h4 class="ps-2" style="border-left: 2px solid #1CA68D">Habilidades</h4>
                    <p class="mt-3 text-justify" id="p-requirements-responsibilities-skills992px"><?= $job->skills ?></p>
                </div>
                <div class="col-12 mt-5 content-index992px">
                    <h4 class="ps-2" style="border-left: 2px solid #1CA68D">Benefícios</h4>
                    <p class="mt-3 text-justify" id="p-requirements-responsibilities-skills992px"><?= $job->benefits ?></p>
                </div>
                <div class="col-12 mt-5 content-index992px">
                    <h4 class="ps-2" style="border-left: 2px solid #1CA68D">Período para candidatura</h4>
                    <p class="mt-3 text-justify"><?= $job->period ?></p>
                </div>
            </div>
        </div>
    </div>
<?php elseif ($userData) : ?>
    <?php $alreadyApplying = $applicationDao->hasAlreadyApplying($id, $userData->id); ?>
    <div class="container-fluid">
        <div class="row content-index992px initial-transition">
            <img class="img-fluid" id="full-screen-image" src="imgs/job-details-background.png" alt="">
            <div class="row p-4">
                <div class="col-12">
                    <h2 class="bold" style="font-size: 48px;"><?= $job->title ?></h2>
                    <small>
                        <p>Postado em <?= $job->date ?></p>
                    </small>
                </div>
                <div class="col-12 mt-3">
                    <i class="fa-solid fa-location-dot"></i> <span class="ms-2"><?= $job->location ?></span>
                </div>
                <div class="col-12 mt-3">
                    <i class="fa-solid fa-briefcase"></i> <span class="ms-2"><?= $job->contract ?></span>
                </div>
                <div class="col-12 mt-3 pb-3" style="border-bottom: 2px solid #dddddd;">
                    <i class="fa-solid fa-clock"></i> <span class="ms-2"><?= $job->workload ?></span>
                </div>
            </div>
            <div class="row ps-4">
                <div class="col-12">
                    <h4 class="ps-2" style="border-left: 2px solid #1CA68D">Descrição da vaga</h4>
                    <p class="mt-3 text-justify"><?= $job->description ?></p>
                </div>
                <div class="col-12 mt-5">
                    <h4 class="ps-2" style="border-left: 2px solid #1CA68D">Requisitos</h4>
                    <p class="mt-3 text-justify" id="p-requirements-responsibilities-skills992px"><?= $job->requirements ?></p>
                </div>
                <div class="col-12 mt-5 content-index992px">
                    <h4 class="ps-2" style="border-left: 2px solid #1CA68D">Responsabilidades</h4>
                    <p class="mt-3 text-justify" id="p-requirements-responsibilities-skills992px"><?= $job->responsibilities ?></p>
                </div>
                <div class="col-12 mt-5 content-index992px">
                    <h4 class="ps-2" style="border-left: 2px solid #1CA68D">Habilidades</h4>
                    <p class="mt-3 text-justify" id="p-requirements-responsibilities-skills992px"><?= $job->skills ?></p>
                </div>
                <div class="col-12 mt-5 content-index992px">
                    <h4 class="ps-2" style="border-left: 2px solid #1CA68D">Benefícios</h4>
                    <p class="mt-3 text-justify" id="p-requirements-responsibilities-skills992px"><?= $job->benefits ?></p>
                </div>
                <div class="col-12 mt-5 content-index992px">
                    <h4 class="ps-2" style="border-left: 2px solid #1CA68D">Período para candidatura</h4>
                    <p class="mt-3 text-justify"><?= $job->period ?></p>
                </div>
                <div class="col">
                <?php if (!$alreadyApplying) : ?>
                    <a href="application.php?id=<?= $job->id ?>" style="text-decoration: none !important;">
                        <button class="btn btn-secondary" type="button">Candidatar-se a essa vaga</button>
                    </a>
                <?php else : ?>
                    <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#jobDetails992px">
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
        var reveals = document.querySelectorAll('.content-index992px');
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
                    reveals[i].classList.add('show992px');
                } else if (scrollDirection === -1 && revealTop > windowHeight - revealPoint) {
                    reveals[i].classList.remove('show992px');
                }
            }
        }

        // Transição inicial ao carregar a página
        reveals[0].classList.add('show992px');
        reveals[0].classList.remove('initial-transition');

        revealContent();
    });

    // Obtém todos os elementos <p> que contêm os parágrafos
    const paragraphs992px = document.querySelectorAll('#p-requirements-responsibilities-skills992px');

    // Itera sobre cada parágrafo
    for (let i = 0; i < paragraphs992px.length; i++) {
        const paragraph = paragraphs992px[i];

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