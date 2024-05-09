<style>
    #profile-image-992px {
        width: 100px;
        height: 100px;
        background-position: center;
        background-size: cover;
        border-radius: 100%;
    }

    .conteudo-992px {
        display: none;
    }
</style>

<?php if ($userData) : ?>
    <div class="container">
        <div class="row" style="border-bottom: 2px solid #dddddd;">
            <div class="col-12 pt-3 ps-3 d-flex justify-content-center">
                <div class="img-fluid" id="profile-image-992px" style="background-image: url('<?= $BASE_URL ?>imgs/users/<?= $userData->image ?>'); position: relative;">
                    <button class="btn" id="btn-edit-profile" type="button" data-bs-toggle="modal" data-bs-target="#profile992px">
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
        <div class="row mt-3" id="divInicial992px">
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
                        <button type="button" class="btn" id="btn-profile-form-1" onclick="ocultarDivInicial992px()">Alterar senha</button>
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
            <div class="row mt-3 conteudo-992px" id="divSecundaria992px">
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
                        <input class="form-control" type="password" name="password" id="senha992px" onkeyup="verificarSenha992px()" required>
                        <div class="aviso" id="avisoDiv992px">
                            <small>
                                <ul>
                                    <div class="row mt-3">
                                        <div class="col-6 aviso" id="avisoCaracteres992px">
                                            <li><span>A senha deve ter pelo menos 8 caracteres.</span></li>
                                        </div>
                                        <div class="col-6 aviso" id="avisonumero992px">
                                            <li><span>A senha deve conter pelo menos um número.</span></li>
                                        </div>
                                        <div class="col-6 aviso" id="avisoespecial992px">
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
                            <button class="btn" id="btn-profile-form-1" onclick="mostrarDivInicial992px()">Editar Informações</button>
                        </div>
                    </div>
                    <div class="col">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn" id="botaoenviar992px" disabled>Salvar alterações</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="modal fade" id="profile992px" tabindex="-1" aria-labelledby="profile992pxLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <strong>
                        <h2 class="modal-title fs-5 bold" id="profile992pxLabel">Foto de perfil</h2>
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
    function ocultarDivInicial992px() {
        var divInicial992px = document.getElementById("divInicial992px");
        var divSecundaria992px = document.getElementById("divSecundaria992px");

        divInicial992px.style.display = "none";
        divSecundaria992px.style.display = "block";
    }

    function mostrarDivInicial992px() {
        var divInicial992px = document.getElementById("divInicial992px");
        var divSecundaria992px = document.getElementById("divSecundaria992px");

        divInicial992px.style.display = "block";
        divSecundaria992px.style.display = "none";
    }

    // Função para verificar a senha em tempo real
    function verificarSenha992px() {
        var senha992px = document.getElementById("senha992px").value;
        var avisoCaracteres992px = document.getElementById("avisoCaracteres992px");
        var avisoDiv992px = document.getElementById("avisoDiv992px");
        var avisonumero992px = document.getElementById("avisonumero992px");
        var avisoEspecial = document.getElementById("avisoespecial992px");
        var botaoenviar992px = document.getElementById("botaoenviar992px");

        // Verificar o comprimento da senha992px
        if (senha992px.length < 8) {
            avisoCaracteres992px.style.display = "block";
            avisoDiv992px.style.display = "block";
        } else {
            avisoCaracteres992px.style.display = "none";
            avisoDiv992px.style.display = "none";
        }

        // Verificar a presença de pelo menos um número
        if (!/\d/.test(senha992px)) {
            avisonumero992px.style.display = "block";
            avisoDiv992px.style.display = "block";
        } else {
            avisonumero992px.style.display = "none";
            avisoDiv992px.style.display = "none";
        }

        // Verificar a presença de pelo menos um caractere especial
        if (!/[!@#$%^&*]/.test(senha992px)) {
            avisoespecial992px.style.display = "block";
            avisoDiv992px.style.display = "block";
        } else {
            avisoespecial992px.style.display = "none";
            avisoDiv992px.style.display = "none";
        }

        // Habilitar ou desabilitar o botão de envio com base nas condições
        if (senha992px.length >= 8 && /\d/.test(senha992px) && /[!@#$%^&*]/.test(senha992px)) {
            botaoenviar992px.disabled = false;
        } else {
            botaoenviar992px.disabled = true;
        }
    }
</script>