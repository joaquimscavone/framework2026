<main class="login-box">
    <h1 class="login-logo">
    <?= config('app.application_name') ?>
    <?php $template->title = 'Login'; ?>
    </h1>
    <!-- /.login-logo -->
    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">Entre para iniciar sua sessã 2</p>

            <form action="<?= route('logar') ?>" method="post">
                <label class="visually-hidden" for="loginEmail">Email</label>
                <div class="input-group mb-3">
                    <input id="loginEmail" type="email" name="email" class="form-control<?=is_invalid('email')?>" placeholder="Email"/>
                    <div class="input-group-text">
                        <span class="bi bi-envelope"></span>
                    </div>
                    <span class="invalid-feedback">
                        <?=errors('email')?>
                    </span>
                </div>
                <label class="visually-hidden" for="loginPassword">Senha</label>
                <div class="input-group mb-3">
                    <input id="loginPassword" type="password" name="password" class="form-control <?=is_invalid('password')?>" placeholder="Senha"/>
                    <div class="input-group-text">
                        <span class="bi bi-lock-fill"></span>
                    </div>
                    <span class="invalid-feedback">
                        <?=errors('password')?>
                    </span>
                </div>
                <!--begin::Row-->
                <div class="row">
                    <div class="col-8">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="relembrar" value="" id="flexCheckDefault" />
                            <label class="form-check-label" for="flexCheckDefault"> Manter-me conectado </label>
                        </div>
                    </div>
                    <!-- /.col -->
                    <div class="col-4">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Entrar</button>
                        </div>
                    </div>
                    <!-- /.col -->
                </div>
                <!--end::Row-->
            </form>
            <!-- /.social-auth-links -->

            <p class="mb-1">
                <a href="forgot-password.html">Esqueci minha senha</a>
            </p>
        </div>
        <!-- /.login-card-body -->
    </div>
</main>