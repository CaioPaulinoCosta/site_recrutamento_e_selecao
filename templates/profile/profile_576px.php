<style>
    #profile-image-576px {
        width: 100px;
        height: 100px;
        background-position: center;
        background-size: cover;
        border-radius: 100%;
    }

    .conteudo-576px {
        display: none;
    }
</style>

<?php if ($userData) : ?>
    <div class="container">
        <div class="row" style="border-bottom: 2px solid #dddddd;">
            <div class="col-12 pt-3 ps-3 d-flex justify-content-center">
                <div class="img-fluid" id="profile-image-576px" style="background-image: url('<?= $BASE_URL ?>imgs/users/<?= $userData->image ?>'); position: relative;">
                    <button class="btn" id="btn-edit-profile" type="button" data-bs-toggle="modal" data-bs-target="#profile576px">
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
        <div class="row mt-3" id="divInicial576px">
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
                        <button type="button" class="btn" id="btn-profile-form-1" onclick="ocultarDivInicial576px()">Alterar senha</button>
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
            <div class="row mt-3 conteudo-576px" id="divSecundaria576px">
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
                        <input class="form-control" type="password" name="password" id="senha576px" onkeyup="verificarSenha576px()" required>
                        <div class="aviso" id="avisoDiv576px">
                            <small>
                                <ul>
                                    <div class="row mt-3">
                                        <div class="col-6 aviso" id="avisoCaracteres576px">
                                            <li><span>A senha deve ter pelo menos 8 caracteres.</span></li>
                                        </div>
                                        <div class="col-6 aviso" id="avisonumero576px">
                                            <li><span>A senha deve conter pelo menos um número.</span></li>
                                        </div>
                                        <div class="col-6 aviso" id="avisoespecial576px">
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
                            <button class="btn" id="btn-profile-form-1" onclick="mostrarDivInicial576px()">Editar Informações</button>
                        </div>
                    </div>
                    <div class="col">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn" id="botaoenviar576px" disabled>Salvar alterações</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="modal fade" id="profile576px" tabindex="-1" aria-labelledby="profile576pxLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <strong>
                        <h2 class="modal-title fs-5 bold" id="profile576pxLabel">Foto de perfil</h2>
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
    function ocultarDivInicial576px() {
        var divInicial576px = document.getElementById("divInicial576px");
        var divSecundaria576px = document.getElementById("divSecundaria576px");

        divInicial576px.style.display = "none";
        divSecundaria576px.style.display = "block";
    }

    function mostrarDivInicial576px() {
        var divInicial576px = document.getElementById("divInicial576px");
        var divSecundaria576px = document.getElementById("divSecundaria576px");

        divInicial576px.style.display = "block";
        divSecundaria576px.style.display = "none";
    }

    // Função para verificar a senha em tempo real
    function verificarSenha576px() {
        var senha576px = document.getElementById("senha576px").value;
        var avisoCaracteres576px = document.getElementById("avisoCaracteres576px");
        var avisoDiv576px = document.getElementById("avisoDiv576px");
        var avisonumero576px = document.getElementById("avisonumero576px");
        var avisoEspecial = document.getElementById("avisoespecial576px");
        var botaoenviar576px = document.getElementById("botaoenviar576px");

        // Verificar o comprimento da senha576px
        if (senha576px.length < 8) {
            avisoCaracteres576px.style.display = "block";
            avisoDiv576px.style.display = "block";
        } else {
            avisoCaracteres576px.style.display = "none";
            avisoDiv576px.style.display = "none";
        }

        // Verificar a presença de pelo menos um número
        if (!/\d/.test(senha576px)) {
            avisonumero576px.style.display = "block";
            avisoDiv576px.style.display = "block";
        } else {
            avisonumero576px.style.display = "none";
            avisoDiv576px.style.display = "none";
        }

        // Verificar a presença de pelo menos um caractere especial
        if (!/[!@#$%^&*]/.test(senha576px)) {
            avisoespecial576px.style.display = "block";
            avisoDiv576px.style.display = "block";
        } else {
            avisoespecial576px.style.display = "none";
            avisoDiv576px.style.display = "none";
        }

        // Habilitar ou desabilitar o botão de envio com base nas condições
        if (senha576px.length >= 8 && /\d/.test(senha576px) && /[!@#$%^&*]/.test(senha576px)) {
            botaoenviar576px.disabled = false;
        } else {
            botaoenviar576px.disabled = true;
        }
    }
</script>