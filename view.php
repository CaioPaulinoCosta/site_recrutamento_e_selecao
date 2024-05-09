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
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <button type="button" class="btn btn-primary" onclick="exibirProximaDiv()">Próximo</button>
                                        </div>
                                    </div>
                                </div>
                        </div>

                        <div class="form ps-5 pe-5 pt-5" id="div2_<?= $index ?>" style="display: none;">
                            <div class="row mt-3">
                                <div class="col-12">
                                    <button type="button" class="btn btn-primary" onclick="exibirDivAnterior()">Voltar</button>
                                    <button type="button" class="btn btn-primary" onclick="exibirProximaDiv()">Próximo</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form ps-5 pe-5 pt-5" id="div3_<?= $index ?>" style="display: none;">
                        <div class="row mt-3">
                            <div class="col-12">
                                <button type="button" class="btn btn-primary" onclick="exibirDivAnterior()">Voltar</button>
                                <button type="button" class="btn btn-primary" onclick="exibirProximaDiv()">Próximo</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form ps-5 pe-5 pt-5" id="div4_<?= $index ?>" style="display: none;">
                    <div class="row mt-3">
                        <div class="col-12">
                            <button type="button" class="btn btn-primary" onclick="exibirDivAnterior()">Voltar</button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        </form>
    <?php endif; ?>
</div>

<script>
    var divAtual = 1;
    var divsDesordenadas = [4, 2, 3, 1];

    function inicializar() {
    document.getElementById('div1_' + divAtual).style.display = 'block';
}

function exibirProximaDiv() {
    var proximaDiv = divAtual + 1;
    if (proximaDiv <= 4) {
        document.getElementById('div' + divAtual + '_' + divAtual).style.display = 'none';
        document.getElementById('div' + proximaDiv + '_' + divAtual).style.display = 'block';
        divAtual = proximaDiv;
    }
}

function exibirDivAnterior() {
    var divAnterior = divAtual - 1;
    if (divAnterior >= 1) {
        document.getElementById('div' + divAtual + '_' + divAtual).style.display = 'none';
        document.getElementById('div' + divAnterior + '_' + divAtual).style.display = 'block';
        divAtual = divAnterior;
    }
}

    function toggleContent(divNumber) {
        var checkbox = document.getElementById("experience" + divNumber + "_status");
        var conteudo = document.getElementById("conteudo" + divNumber);

        if (checkbox.checked) {
            conteudo.style.display = "none";
        } else {
            conteudo.style.display = "block";
        }
    }
</script>

<?php
require_once("templates/footer.php");
?>