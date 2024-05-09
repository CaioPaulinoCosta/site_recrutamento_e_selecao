<?php
require_once("templates/header.php");

require_once("models/Admin.php");
require_once("dao/AdminDAO.php");

$admin = new Admin();
$adminDao = new AdminDao($conn, $BASE_URL);

$adminData = $adminDao->verifyToken(true);
?>

<div class="container-fluid">
    <div class="container mt-5 pt-3 px-5 new-job-form">
        <div class="row mt-5 new-job-form-header pb-3">
            <div class="col">
                <strong>
                    <h2 class="bold bold-color"><i class="fa-solid fa-briefcase" style="color: #1CA68D;"></i><span class="ms-3">Insira uma nova vaga de emprego</span><br></h4>
                </strong>
                <h6>Por favor, preencha o formulário abaixo para adicionar uma nova oportunidade de emprego.</h6>
            </div>
        </div>
        <form action="<?= $BASE_URL ?>job_process.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="type" value="create">
            <div class="row mt-3">
                <div class="col-12">
                    <strong class="ms-1"><i class="fa-solid fa-heading"></i><label for="" class="bold ms-3">Título</label></strong>
                    <input type="text" class="form-control" name="title" id="new-job-form-title-input">
                    <small>
                        <p class="mt-1">Informe o título da vaga*</p>
                    </small>
                </div>
                <div class="col-12">
                <strong class="ms-1"><i class="fa-solid fa-tag"></i><label for="" class="bold ms-3">Categoria</label></strong>
                <select name="category" class="form-control">
                    <option value="">Selecione</option>
                    <option value="Auxiliar-administrativo">Auxiliar administrativo</option>
                    <option value="Auxiliar-de-escritório">Auxiliar de escritório</option>
                    <option value="Recepcionista ">Recepcionista </option>
                    <option value="Gerente-de-Departamento-Pessoal">Gerente de Departamento Pessoal</option>
                    <option value="Auxiliar-de-enfermagem">Auxiliar de enfermagem</option>
                    <option value="Auxiliar-de-limpeza">Auxiliar de limpeza </option>
                    <option value="Porteiro">Porteiro  </option>
                    <option value="Jardineiro">Jardineiro </option>
                    <option value="Técnico-logística ">Técnico logística </option>
                    <option value="Compras">Compras </option>
                    <option value="Vendedor(a)">Vendedor(a)</option>
                    <option value="Representante-comercial">Representante comercial</option>
                  </select>
                  <small>
                        <p class="mt-1">Informe a categoria dessa vaga*</p>
                    </small>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12">
                    <strong class="ms-1"><i class="fa-solid fa-calendar"></i><label for="" class="bold ms-3">Período para candidatura</label></strong>
                    <input type="text" class="form-control" name="period">
                    <small>
                        <p class="mt-1">Informe o período de disponibilidade da vaga para candidatura*</p>
                    </small>
                </div>
                <div class="col-12">
                    <strong class="ms-1"><i class="fa-sharp fa-solid fa-location-dot"></i><label for="" class="bold ms-3">Localização</label></strong>
                    <input type="text" class="form-control" name="location">
                    <small>
                        <p class="mt-1">Informe onde a empresa fica localizada*</p>
                    </small>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12">
                    <strong class="ms-1"><i class="fa-solid fa-file-signature"></i><label for="" class="bold ms-3">Contrato</label></strong>
                    <select name="contract" id="" class="form-control">
                        <option value="">Selecione</option>
                        <option value="CLT">CLT</option>
                        <option value="PJ">PJ</option>
                        <option value="Temporário">Temporário</option>
                        <option value="Estágio">Estágio</option>
                        <option value="Aprendizagem">Aprendizagem</option>
                        <option value="Intermitente">Intermitente</option>
                    </select>
                    <small>
                        <p class="mt-1">Informe o tipo de contrato*</p>
                    </small>
                </div>
                <div class="col-12">
                    <strong class="ms-1"><i class="fa-solid fa-clock"></i><label for="" class="bold ms-3">Carga horária</label></strong>
                    <input type="text" class="form-control" name="workload">
                    <small>
                        <p class="mt-1">Informe a carga horária para esta vaga*</p>
                    </small>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12">
                <strong class="ms-1 mb-1"><i class="fa-sharp fa-solid fa-clipboard-list"></i><label for="" class="bold ms-3">Requisistos</label></strong>
                    <div class="form-floating">
                        <textarea class="form-control" placeholder="Leave a comment here" id="floatingTextarea2" style="height: 100px" name="requirements"></textarea>
                        <label for="floatingTextarea2">Requisistos</label>
                    </div>
                    <small>
                        <p class="mt-1">Informe os requisitos necessários para essa vaga. <span class="bold">(Obs: termine cada requisito com um "." para deixar a formatação salva)</span>*</p>
                    </small>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12">
                <strong class="ms-1 mb-1"><i class="fa-solid fa-brain"></i><label for="" class="bold ms-3">Habilidades</label></strong>
                    <div class="form-floating">
                        <textarea class="form-control" placeholder="Leave a comment here" id="floatingTextarea2" style="height: 100px" name="skills"></textarea>
                        <label for="floatingTextarea2">Habilidades</label>
                    </div>
                    <small>
                        <p class="mt-1">Informe as habilidades desejadas para essa vaga. <span class="bold">(Obs: termine cada requisito com um "." para deixar a formatação salva)</span>*</p>
                    </small>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12">
                <strong class="ms-1 mb-1"><i class="fa-solid fa-hand-holding-heart"></i><label for="" class="bold ms-3">Responsabilidades</label></strong>
                    <div class="form-floating">
                        <textarea class="form-control" placeholder="Leave a comment here" id="floatingTextarea2" style="height: 100px" name="responsibilities"></textarea>
                        <label for="floatingTextarea2">Responsabilidades</label>
                    </div>
                    <small>
                        <p class="mt-1">Informe as responsabilidades desejadas para essa vaga. <span class="bold">(Obs: termine cada requisito com um "." para deixar a formatação salva)</span>*</p>
                    </small>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12">
                <strong class="ms-1 mb-1"><i class="fa-solid fa-hand-holding-dollar"></i><label for="" class="bold ms-3">Benefícios</label></strong>
                    <div class="form-floating">
                        <textarea class="form-control" placeholder="Leave a comment here" id="floatingTextarea2" style="height: 100px" name="benefits"></textarea>
                        <label for="floatingTextarea2">Benefícios</label>
                    </div>
                    <small>
                        <p class="mt-1">Informe os benefícios disponíveis para essa vaga. <span class="bold">(Obs: termine cada requisito com um "." para deixar a formatação salva)</span>*</p>
                    </small>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12">
                <strong class="ms-1 mb-1"><i class="fa-solid fa-pencil"></i><label for="" class="bold ms-3">Descrição</label></strong>
                    <div class="form-floating">
                        <textarea class="form-control" placeholder="Leave a comment here" id="floatingTextarea2" style="height: 100px" name="description"></textarea>
                        <label for="floatingTextarea2">Descrição </label>
                    </div>
                    <small>
                        <p class="mt-1">Adicione uma descrição para essa vaga*</p>
                    </small>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12 d-grid gap-2">
                <button type="submit" class="btn" id="new-job-button">Publicar vaga</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php
require_once("templates/footer.php");
?>