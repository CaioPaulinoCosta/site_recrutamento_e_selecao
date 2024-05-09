<style>
    #profile-image-768px {
        width: 100px;
        height: 100px;
        background-position: center;
        background-size: cover;
        border-radius: 100%;
    }

    .conteudo-768px {
        display: none;
    }
</style>

<?php if ($userData) : ?>
    <div class="container">
        <div class="row" style="border-bottom: 2px solid #dddddd;">
            <div class="col-12 pt-3 ps-3 d-flex justify-content-center">
                <div class="img-fluid" id="profile-image-768px" style="background-image: url('<?= $BASE_URL ?>imgs/users/<?= $userData->image ?>'); position: relative;">
                    <button class="btn" id="btn-edit-profile" type="button" data-bs-toggle="modal" data-bs-target="#profile768px">
                        <i class="fa-sharp fa-solid fa-user-pen" style="position: absolute; bottom: 0; right: 0; font-size: 24px;color: #1CA68D; border: 0 !important;"></i></button>
                </div>
            </div>
            <form action="<?= $BASE_URL ?>user_process.php" method="POST">
                <input type="hidden" name="type" value="update">
                <div class="col-12 text-center">
                    <h2 class="bold mt-3"><?= $fullName ?></h2>
                </div>
        </div>
        <div class="row p-4" style="border-bottom: 2px solid #dddddd;">
            <div class="col-6">
                <p><i class="fa-sharp fa-solid fa-location-dot"></i><span class="ms-3"><?= $userData->adress ?></span></p>
            </div>
            <div class="col-6">
                <p><i class="fa-solid fa-phone"></i><span class="ms-3"><?= $userData->phone ?></span></p>
            </div>
            <div class="col-12">
                <div class="form-floating d-flex justify-content-center">
                    <textarea class="form-control" id="floatingTextarea2" style="height: 100px;" name="bio"><?= $userData->bio ?></textarea>
                    <label for="floatingTextarea2">Bio</label>
                </div>
            </div>
        </div>
        <div class="row mt-3" id="divInicial768px">
            <h2 class="bold text-center"><i class="fa-solid fa-pen-to-square"></i><span class="ms-2">Editar Informações</span></h2>
            <div class="row ps-4">
                <div class="col">
                    <strong><label class="bold" for="">Nome</label></strong>
                    <input class="form-control" type="text" name="name" value="<?= $userData->name ?>">
                </div>
            </div>
            <div class="row ps-4 mt-3">
                <div class="col">
                    <strong><label class="bold" for="">Sobrenome</label></strong>
                    <input class="form-control" type="text" name="lastname" value="<?= $userData->lastname ?>">
                </div>
            </div>
            <div class="row ps-4 mt-3">
                <div class="col">
                    <strong><label class="bold" for="">Email</label></strong>
                    <input class="form-control" type="text" name="email" value="<?= $userData->email ?>">
                </div>
            </div>
            <div class="row ps-4 mt-3">
                <div class="col">
                    <strong><label class="bold" for="">Endereço</label></strong>
                    <input class="form-control" type="text" name="adress" value="<?= $userData->adress ?>">
                </div>
                <div class="col">
                    <strong><label class="bold" for="">Telefone</label></strong>
                    <input class="form-control" type="text" name="phone" value="<?= $userData->phone ?>">
                </div>
            </div>
            <div class="row mt-3">
                <div class="col">
                    <div class="d-grid gap-2">
                        <button type="button" class="btn" id="btn-profile-form-1" onclick="ocultarDivInicial768px()">Alterar senha</button>
                    </div>
                </div>
                <div class="col">
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn" id="btn-profile-form-2">Salvar alterações</button>
                    </div>
                </div>
            </div>
        </div>
        </form>
        <form action="<?= $BASE_URL ?>user_process.php" method="POST">
            <input type="hidden" name="type" value="changepassword">
            <div class="row mt-3 conteudo-768px" id="divSecundaria768px">
                <h2 class="bold text-center"><i class="fa-solid fa-lock"></i><span class="ms-2">Editar senha</span></h2>
                <div class="row mt-3">
                    <div class="col">
                        <strong><label class="bold" for="">Digite sua senha atual</label></strong>
                        <input class="form-control" type="password" name="currentpassword">
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col">
                        <strong><label class="bold" for="">Digite sua nova senha</label></strong>
                        <input class="form-control" type="password" name="password" id="senha768px" onkeyup="verificarSenha768px()" required>
                        <div class="aviso" id="avisoDiv768px">
                            <small>
                                <ul>
                                    <div class="row mt-3">
                                        <div class="col-6 aviso" id="avisoCaracteres768px">
                                            <li><span>A senha deve ter pelo menos 8 caracteres.</span></li>
                                        </div>
                                        <div class="col-6 aviso" id="avisonumero768px">
                                            <li><span>A senha deve conter pelo menos um número.</span></li>
                                        </div>
                                        <div class="col-6 aviso" id="avisoespecial768px">
                                            <li><span>A senha deve conter pelo menos um caractere especial (!@#$%^&*).</span></li>
                                        </div>
                                    </div>
                                </ul>
                            </small>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col">
                        <strong><label class="bold" for="">Confirme sua nova senha</label></strong>
                        <input class="form-control" type="password" name="confirmpassword">
                    </div>
                </div>
                <div class="row mt-5">
                    <div class="col">
                        <div class="d-grid gap-2">
                            <button class="btn" id="btn-profile-form-1" onclick="mostrarDivInicial768px()">Editar Informações</button>
                        </div>
                    </div>
                    <div class="col">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn" id="botaoenviar768px" disabled>Salvar alterações</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="modal fade" id="profile768px" tabindex="-1" aria-labelledby="profile768pxLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <strong>
                        <h2 class="modal-title fs-5 bold" id="profile768pxLabel">Foto de perfil</h2>
                    </strong>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body d-flex justify-content-center">
                    <div id="modal-profile-image" style="background-image: url('<?= $BASE_URL ?>imgs/users/<?= $userData->image ?>'); position: relative;"></div>

                </div>
                <div class="modal-footer">
                    <form action="<?= $BASE_URL ?>user_process.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="type" value="img-update">
                        <input type="file" name="image" id="image">
                        <button type="button" class="btn" id="btn-profile-form-1"><label for="image">Alterar</label></button>
                        <button type="submit" class="btn" id="btn-profile-form-2">Salvar alterações</button>
                </div>
            </div>
            </form>
        </div>
    </div>
<?php endif ?>

<script>
    function ocultarDivInicial768px() {
        var divInicial768px = document.getElementById("divInicial768px");
        var divSecundaria768px = document.getElementById("divSecundaria768px");

        divInicial768px.style.display = "none";
        divSecundaria768px.style.display = "block";
    }

    function mostrarDivInicial768px() {
        var divInicial768px = document.getElementById("divInicial768px");
        var divSecundaria768px = document.getElementById("divSecundaria768px");

        divInicial768px.style.display = "block";
        divSecundaria768px.style.display = "none";
    }

    // Função para verificar a senha em tempo real
    function verificarSenha768px() {
        var senha768px = document.getElementById("senha768px").value;
        var avisoCaracteres768px = document.getElementById("avisoCaracteres768px");
        var avisoDiv768px = document.getElementById("avisoDiv768px");
        var avisonumero768px = document.getElementById("avisonumero768px");
        var avisoEspecial = document.getElementById("avisoespecial768px");
        var botaoenviar768px = document.getElementById("botaoenviar768px");

        // Verificar o comprimento da senha768px
        if (senha768px.length < 8) {
            avisoCaracteres768px.style.display = "block";
            avisoDiv768px.style.display = "block";
        } else {
            avisoCaracteres768px.style.display = "none";
            avisoDiv768px.style.display = "none";
        }

        // Verificar a presença de pelo menos um número
        if (!/\d/.test(senha768px)) {
            avisonumero768px.style.display = "block";
            avisoDiv768px.style.display = "block";
        } else {
            avisonumero768px.style.display = "none";
            avisoDiv768px.style.display = "none";
        }

        // Verificar a presença de pelo menos um caractere especial
        if (!/[!@#$%^&*]/.test(senha768px)) {
            avisoespecial768px.style.display = "block";
            avisoDiv768px.style.display = "block";
        } else {
            avisoespecial768px.style.display = "none";
            avisoDiv768px.style.display = "none";
        }

        // Habilitar ou desabilitar o botão de envio com base nas condições
        if (senha768px.length >= 8 && /\d/.test(senha768px) && /[!@#$%^&*]/.test(senha768px)) {
            botaoenviar768px.disabled = false;
        } else {
            botaoenviar768px.disabled = true;
        }
    }
</script>