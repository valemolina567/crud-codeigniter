<?= $this->extend('admin/layout') ?>
<?= $this->section('contenido') ?>

<div class="tarjeta">
    <div class="barra">
        <h1 style="margin:0"><?= esc($anime['title']) ?></h1>
        <a class="btn gris" href="<?= base_url('anime') ?>">← Volver</a>
    </div>

    <div class="resultado">
        <div class="resultado-img" style="flex-basis:180px">
            <?php if (! empty($anime['cover_url'])): ?>
                <img style="width:180px;height:250px" src="<?= base_url($anime['cover_url']) ?>" alt="<?= esc($anime['title']) ?>">
            <?php else: ?>
                <div class="sin-imagen" style="width:180px;height:250px;font-size:16px">Sin portada</div>
            <?php endif; ?>
        </div>
        <div class="resultado-info">
            <div class="chips" style="margin:0 0 12px">
                <?php foreach ($generos as $g): ?><span class="chip"><?= esc($g) ?></span><?php endforeach; ?>
            </div>
            <p><?= esc($anime['synopsis'] ?: 'Sin sinopsis registrada.') ?></p>
            <table style="max-width:360px">
                <tr><th>Episodios</th><td><?= (int) $anime['episodes'] ?></td></tr>
                <tr><th>Año de estreno</th><td><?= esc($anime['release_year']) ?></td></tr>
                <tr><th>Calificación</th><td>★ <?= esc(number_format((float) $anime['rating'], 1)) ?></td></tr>
                <tr><th>Coincidencia con tu perfil</th>
                    <td><?php if ($coincidencia): ?><strong><?= esc(number_format((float) $coincidencia['coincidencia'], 0)) ?>%</strong>
                        (<?= esc(implode(', ', $coincidencia['coinciden'])) ?>)<?php else: ?>Sin coincidencias<?php endif; ?></td></tr>
            </table>
        </div>
    </div>
</div>

<?php if (! empty($detalle)): ?>
<?php
    $sumaPesos = array_sum(array_column($detalle, 'peso'));
    $nGeneros  = count($detalle);
?>
<div class="tarjeta">
    <h2>¿Cómo se calculó la coincidencia con tu perfil?</h2>
    <p class="ayuda">Se recorren las tablas <strong>usuarios → user_genres → genres → anime_genres → animes</strong>:
        para cada género del anime se toma el peso que tú tienes en él (0 si no lo tienes).</p>
    <table style="max-width:460px">
        <thead><tr><th>Género del anime</th><th style="text-align:center">Tu peso</th></tr></thead>
        <tbody>
        <?php foreach ($detalle as $d): ?>
            <tr><td><?= esc($d['genero']) ?></td>
                <td style="text-align:center"><span class="chip <?= $d['peso'] > 0 ? 'verde' : 'gris' ?>"><?= esc(number_format($d['peso'], 2)) ?></span></td></tr>
        <?php endforeach; ?>
        <tr><th>Suma</th><th style="text-align:center"><?= esc(number_format($sumaPesos, 2)) ?></th></tr>
        </tbody>
    </table>
    <p style="margin-top:12px"><strong>Coincidencia = <?= esc(number_format($sumaPesos, 2)) ?> ÷ <?= (int) $nGeneros ?> × 100 =
        <?= esc(number_format($sumaPesos / $nGeneros * 100, 1)) ?>%</strong></p>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
