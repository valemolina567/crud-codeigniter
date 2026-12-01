<?= $this->extend('admin/layout') ?>
<?= $this->section('contenido') ?>

<div class="tarjeta" style="text-align:center; padding:40px 26px;">
    <h1>¡Bienvenido, <?= esc($usuario) ?>!</h1>
    <p style="font-size:17px; margin:0 auto 14px; max-width:620px;">
        Te damos la bienvenida a <strong>JoJo Fandom Hub</strong>, la comunidad para los fans de
        JoJo's Bizarre Adventure.
    </p>
    <p class="ayuda" style="font-size:15px; max-width:620px; margin:0 auto 24px;">
        Descubre con qué personaje eres más compatible, construye tu perfil de intereses y recibe
        recomendaciones de anime según tus gustos.
    </p>
    <p class="acciones" style="justify-content:center;">
        <a class="btn" href="<?= base_url('test') ?>">Hacer el test de compatibilidad</a>
        <a class="btn gris" href="<?= base_url('perfil') ?>">Mi perfil</a>
    </p>
</div>

<?= $this->endSection() ?>
