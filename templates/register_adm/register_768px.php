<div class="container-fluid">
    <form action="<?= $BASE_URL ?>auth_process.php" method="POST">
                <input type="hidden" name="type" value="register-admin">
        <div class="row">
                <div class="col" id="auth-menu">
                <div class="row">
                <?php if(!empty($flassMessage["msg"])): ?>
                <p class="msg <?= $flassMessage["type"] ?>"><?= $flassMessage["msg"] ?></p>
                <?php endif; ?>
                </div>
                    <div class="row d-flex align-items-center" style="background-color: #025959da; height: 89vh;">
                        <div class="col d-flex justify-content-center">
                            <div class="d-block" style="width: 350px;">
                                <h2 class="text-center bold pb-3" style="color: #fff;font-size: 42px; border-bottom: 2px solid #fff;">Criar Conta</h2>
                                <div class="input-group mt-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="input-auth" style="height: 45px; color: #737373;"><i class="fa-solid fa-user"></i></span>
                                    </div>
                                    <input class="form-control" type="text" placeholder="Nome" id="input-auth" name="name" required>
                                </div>
                                <div class="input-group mt-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="input-auth" style="height: 45px; color: #737373;"><i class="fa-solid fa-user"></i></span>
                                    </div>
                                    <input class="form-control" type="text" placeholder="Sobrenome" id="input-auth" name="lastname" required>
                                </div>
                                <div class="input-group mt-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="input-auth" style="height: 45px; color: #737373;"><i class="fa-solid fa-phone"></i></span>
                                    </div>
                                    <input class="form-control" type="text" placeholder="Telefone" id="telefone" name="phone" maxlength="11" onkeyup="formatarTelefone()" required>
                                </div>
                                <div class="input-group mt-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="input-auth" style="height: 45px; color: #737373;"><i class="fa-sharp fa-solid fa-location-dot"></i></span>
                                    </div>
                                    <input class="form-control" type="text" placeholder="Cidade" id="input-auth" name="adress" required>
                                </div>
                                <div class="input-group mt-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="input-auth" style="height: 45px; color: #737373;"><i class="fa-solid fa-envelope"></i></span>
                                    </div>
                                    <input class="form-control" type="text" placeholder="Email" id="input-auth" name="email" required>
                                </div>
                                <div class="input-group mt-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="input-auth" style="height: 45px; color: #737373;"><i class="fa-sharp fa-solid fa-unlock"></i></span>
                                    </div>
                                    <input class="form-control" type="password" placeholder="Senha" id="password" name="password" oninput="checkPassword()" required>
                                </div>
                                <div class="row hidden" id="passwordRequirements" style="color: #fff;">
                                    <div class="col-12" id="lengthRequirement"><span>A senha precisa ter no mínimo 6 caracteres</span></div>
                                    <div class="col-12" id="numberRequirement"><span>A senha precisa conter pelo menos um número</span></div>
                                    <div class="col-12" id="specialCharRequirement"><span>A senha precisa conter pelo menos um caractere especial</span></div>
                                </div>
                                <div class="input-group mt-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="input-auth" style="height: 45px; color: #737373;"><i class="fa-sharp fa-solid fa-unlock"></i></span>
                                    </div>
                                    <input class="form-control" type="password" placeholder="Confirmar Senha" id="input-auth" name="confirmpassword" required>
                                </div>
                                <div class="d-grid gap-2">
                                    <button class="btn mt-3" id="btn-auth">Entrar</button>
                                </div>
                                <div class="text-center mt-3">
                                    <span style="color: #fff;">Eu tenho uma conta e gostaria de fazer <a href="<?= $BASE_URL ?>login.php" style="color: #fff;">login.</a></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col footer-login text-center">
                            <p style="color: #dddddd;">&copy;2023 Patrícia Paulino - Recrutamento e Seleção</p>
                        </div>
                    </div>
                </div>
        </div>
        </form>
    </div>
    </div>