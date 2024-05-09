<?php if ($userData) : ?>
    <div class="container">
        <div class="row user-form m-5">
            <div class="row p-5">
                <div class="col-5 mt-3">
                    <div class="img-fluid" id="profile-image" style="background-image: url('<?= $BASE_URL ?>imgs/users/<?= $userData->image ?>'); position: relative;">
                        <button class="btn btn-editprofile-image" type="button" data-bs-toggle="modal" data-bs-target="#profileDefault">
                            <i class="fa-sharp fa-solid fa-user-pen" style="position: absolute; bottom: 0; right: 0; font-size: 30px;color: #1CA68D; border: 0 !important;"></i></button>
                    </div>
                    <form action="<?= $BASE_URL ?>user_process.php" method="POST">
                        <input type="hidden" name="type" value="update">
                    <h2 class="bold mt-3"><?= $fullName ?></h2>
                    <strong>
                        <p><i class="fa-sharp fa-solid fa-location-dot"></i><span class="ms-3"><?= $userData->adress ?></span></p>
                    </strong>
                    <strong>
                        <p><i class="fa-solid fa-phone"></i><span class="ms-3"><?= $userData->phone ?></span></p>
                    </strong>
                    <strong>
                        <p><i class="fa-solid fa-envelope"></i><span class="ms-3"><?= $userData->email ?></span></p>
                    </strong>
                    <div class="form-floating">
                        <textarea class="form-control w-75" id="floatingTextarea2" style="height: 100px" name="bio"><?= $userData->bio ?></textarea>
                        <label for="floatingTextarea2">Bio</label>
                    </div>
                </div>

                <div class="col-7 profile-form" id="divInicial">
                    <h2 class="bold text-center"><i class="fa-solid fa-pen-to-square"></i><span class="ms-2">Editar Informações</span></h2>
                        <div class="row mt-5">
                            <div class="col">
                                <strong><label class="bold" for="">Nome</label></strong>
                                <input class="form-control" type="text" name="name" value="<?= $userData->name ?>">
                            </div>
                            <div class="col">
                                <strong><label class="bold" for="">Sobrenome</label></strong>
                                <input class="form-control" type="text" name="lastname" value="<?= $userData->lastname ?>">
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col">
                                <strong><label class="bold" for="">Email</label></strong>
                                <input class="form-control" type="text" name="email" value="<?= $userData->email ?>">
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col">
                                <strong><label class="bold" for="">Endereço</label></strong>
                                <input class="form-control" type="text" name="adress" value="<?= $userData->adress ?>">
                            </div>
                            <div class="col">
                                <strong><label class="bold" for="">Telefone</label></strong>
                                <input class="form-control" type="text" name="phone" value="<?= $userData->phone ?>">
                            </div>
                        </div>
                        <div class="row mt-5">
                            <div class="col">
                                <div class="d-grid gap-2">
                                    <button type="button" class="btn" id="btn-profile-form-1" onclick="ocultarDivInicial()">Alterar senha</button>
                                </div>
                            </div>
                            <div class="col">
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn" id="btn-profile-form-2">Salvar alterações</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="col-7 profile-form conteudo" id="divSecundaria">
                    <h2 class="bold text-center"><i class="fa-solid fa-lock"></i><span class="ms-2">Editar senha</span></h2>
                    <form action="<?= $BASE_URL ?>user_process.php" method="POST">
                        <input type="hidden" name="type" value="changepassword">
                        <div class="row mt-5">
                            <div class="col">
                                <strong><label class="bold" for="">Digite sua senha atual</label></strong>
                                <input class="form-control" type="password" name="currentpassword">
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col">
                                <strong><label class="bold" for="">Digite sua nova senha</label></strong>
                                <input class="form-control" type="password" name="password" id="senha" onkeyup="verificarSenha()" required>
                                <div class="aviso" id="aviso-div">
                                   <small>
                                    <ul>
                                        <div class="row mt-3">
                                            <div class="col-6 aviso" id="aviso-caracteres">
                                            <li><span>A senha deve ter pelo menos 8 caracteres.</span></li>
                                            </div>
                                            <div class="col-6 aviso" id="aviso-numero">
                                            <li><span>A senha deve conter pelo menos um número.</span></li>
                                            </div>
                                            <div class="col-6 aviso" id="aviso-especial">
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
                                    <button class="btn" id="btn-profile-form-1" onclick="mostrarDivInicial()">Editar Informações</button>
                                </div>
                            </div>
                            <div class="col">
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn" id="botao-enviar" disabled>Salvar alterações</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="profileDefault" tabindex="-1" aria-labelledby="profileDefaultLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <strong>
                        <h2 class="modal-title fs-5 bold" id="profileDefaultLabel">Foto de perfil</h2>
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
    function ocultarDivInicial() {
        var divInicial = document.getElementById("divInicial");
        var divSecundaria = document.getElementById("divSecundaria");

        divInicial.style.display = "none";
        divSecundaria.style.display = "block";
    }

    function mostrarDivInicial() {
        var divInicial = document.getElementById("divInicial");
        var divSecundaria = document.getElementById("divSecundaria");

        divInicial.style.display = "block";
        divSecundaria.style.display = "none";
    }

    // Função para verificar a senha em tempo real
function verificarSenha() {
      var senha = document.getElementById("senha").value;
      var avisoCaracteres = document.getElementById("aviso-caracteres");
      var avisoDiv = document.getElementById("aviso-div");
      var avisoNumero = document.getElementById("aviso-numero");
      var avisoEspecial = document.getElementById("aviso-especial");
      var botaoEnviar = document.getElementById("botao-enviar");

      // Verificar o comprimento da senha
      if (senha.length < 8) {
        avisoCaracteres.style.display = "block";
        avisoDiv.style.display = "block";
      } else {
        avisoCaracteres.style.display = "none";
        avisoDiv.style.display = "none";
      }

      // Verificar a presença de pelo menos um número
      if (!/\d/.test(senha)) {
        avisoNumero.style.display = "block";
        avisoDiv.style.display = "block";
      } else {
        avisoNumero.style.display = "none";
        avisoDiv.style.display = "none";
      }

      // Verificar a presença de pelo menos um caractere especial
      if (!/[!@#$%^&*]/.test(senha)) {
        avisoEspecial.style.display = "block";
        avisoDiv.style.display = "block";
      } else {
        avisoEspecial.style.display = "none";
        avisoDiv.style.display = "none";
      }

      // Habilitar ou desabilitar o botão de envio com base nas condições
      if (senha.length >= 8 && /\d/.test(senha) && /[!@#$%^&*]/.test(senha)) {
        botaoEnviar.disabled = false;
      } else {
        botaoEnviar.disabled = true;
      }
    }
</script>