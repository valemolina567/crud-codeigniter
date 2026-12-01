<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cuenta · JoJo Fandom Hub</title>
    <style>
        body { display: flex; align-items: center; justify-content: center; padding: 20px; font-family: Arial, sans-serif; }
        .login { width: 100%; max-width: 420px; padding: 35px; }
        .login h1, .login p { text-align: center; }
        .enlace { text-align: center; margin-top: 18px; font-size: 14px; }
        .login ul { margin: 6px 0 0; padding-left: 18px; }
    </style>
    <link rel="stylesheet" href="<?= base_url('css/jojo-theme.css') ?>">
</head>
<body>
    <div class="login">
        <h1>Crear cuenta</h1>
        <p>Únete a JoJo Fandom Hub.</p>

        <?php if ($errores = session()->getFlashdata('errores')): ?>
            <div class="error">
                <ul>
                    <?php foreach ((array) $errores as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('registro') ?>" method="post" autocomplete="off">
            <?= csrf_field() ?>

            <label for="usuario">Usuario</label>
            <input type="text" id="usuario" name="usuario" maxlength="50" value="<?= esc(old('usuario', null, false)) ?>" required>

            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" maxlength="72" autocomplete="new-password" required>

            <label for="password_confirm">Confirmar contraseña</label>
            <input type="password" id="password_confirm" name="password_confirm" maxlength="72" autocomplete="new-password" required>

            <p class="ayuda" style="text-align:left">Mínimo 8 caracteres, con mayúscula, minúscula y número.</p>

            <button type="submit">Crear cuenta</button>
        </form>

        <p class="enlace">¿Ya tienes cuenta? <a href="<?= base_url('login') ?>">Inicia sesión</a></p>
    </div>
</body>
</html>
