<?= $this->extend('admin/layout') ?>
<?= $this->section('contenido') ?>

<div class="tarjeta" style="max-width:720px; margin-left:auto; margin-right:auto;">
    <h1 style="margin-bottom:4px">Test de compatibilidad con personajes de JoJo</h1>
    <p class="ayuda" style="margin-bottom:16px">Responde con sinceridad: calcularemos con qué personaje tienes mayor afinidad.</p>

    <div class="progreso-info"><span>Pregunta <?= (int) $numero ?> de <?= (int) $total ?></span><span><?= (int) $porcentaje ?>%</span></div>
    <div class="progreso"><div style="width: <?= (int) $porcentaje ?>%"></div></div>

    <h2 style="margin-top:22px"><?= esc($pregunta['text']) ?></h2>

    <form method="post" action="<?= base_url('test/responder') ?>">
        <?= csrf_field() ?>

        <?php foreach ($opciones as $i => $o): ?>
            <label class="opcion">
                <input type="radio" name="option_id" value="<?= (int) $o['id'] ?>" <?= (int) $seleccion === (int) $o['id'] ? 'checked' : '' ?>>
                <span><strong><?= esc(chr(65 + $i)) ?>.</strong> <?= esc($o['text']) ?></span>
            </label>
        <?php endforeach; ?>

        <div class="barra" style="margin-top:22px; margin-bottom:0">
            <button class="btn gris" type="submit" name="accion" value="anterior" <?= $numero === 1 ? 'disabled' : '' ?>>‹ Anterior</button>
            <button class="btn" type="submit" name="accion" value="siguiente"><?= $esUltima ? 'Finalizar ›' : 'Siguiente ›' ?></button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
