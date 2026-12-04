<?php

/** @var string|null $error */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Support\View $view */

$view->setLayout('auth');
?>

<div class="container">
    <div class="row">
        <div class="col-sm-9 col-md-7 col-lg-5 mx-auto">
            <div class="card card-signin my-5">
                <div class="card-body">
                    <h5 class="card-title text-center">Registrácia autora</h5>
                    <?php if ($error !== null): ?>
                        <div class="text-center text-danger mb-3"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                    <?php endif; ?>
                    <form method="post" action="<?= $link->url('auth.register') ?>">
                        <div class="mb-3">
                            <label for="username" class="form-label">Používateľské meno</label>
                            <input name="username" type="text" id="username" class="form-control" minlength="3" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Heslo</label>
                            <input name="password" type="password" id="password" class="form-control" minlength="8" required>
                        </div>
                        <div class="mb-3">
                            <label for="password_confirm" class="form-label">Potvrdenie hesla</label>
                            <input name="password_confirm" type="password" id="password_confirm" class="form-control" minlength="8" required>
                        </div>
                        <div class="text-center">
                            <button class="btn btn-primary" type="submit" name="submit">Registrovať</button>
                        </div>
                    </form>
                    <div class="text-center mt-3">
                        <a href="<?= $link->url('auth.login') ?>">Už mám účet</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
