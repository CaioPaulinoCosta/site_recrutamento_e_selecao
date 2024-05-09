<div class="container-fluid">
    <form action="<?= $BASE_URL ?>auth_process.php" method="POST">
                <input type="hidden" name="type" value="login">
        <div class="row">
                <div class="col-6" id="auth-menu">
                <div class="row">
                <?php if(!empty($flassMessage["msg"])): ?>
                <p class="msg <?= $flassMessage["type"] ?>"><?= $flassMessage["msg"] ?></p>
                <?php endif; ?>
                </div>
                    <div class="row d-flex align-items-center" style="background-color: #025959da; height: 89vh;">
                        <div class="col d-flex justify-content-center">
                            <div class="d-block" style="width: 350px;">
                                <h2 class="text-center bold pb-3" style="color: #fff;font-size: 42px; border-bottom: 2px solid #fff;">Entrar</h2>
                                <div class="input-group mt-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="input-auth" style="height: 45px; color: #737373;"><i class="fas fa-envelope"></i></span>
                                    </div>
                                    <input class="form-control" type="text" placeholder="Email" id="input-auth" name="email">
                                </div>
                                <div class="input-group mt-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="input-auth" style="height: 45px; color: #737373;"><i class="fa-solid fa-lock"></i></span>
                                    </div>
                                    <input class="form-control" type="password" placeholder="Senha" id="input-auth" name="password">
                                </div>
                                <div class="d-grid gap-2">
                                    <button class="btn mt-3" id="btn-auth">Entrar</button>
                                </div>
                                <div class="text-center mt-3">
                                    <span style="color: #fff;">Caso ainda não tenha se cadastrado, <a href="<?= $BASE_URL ?>register.php" style="color: #fff;">clique aqui</a> para cadastrar.</span>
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