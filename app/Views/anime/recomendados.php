<?= $this->extend('admin/layout') ?>
<?= $this->section('contenido') ?>

<div class="tarjeta">
    <h1>Anime recomendados para ti</h1>
    <div class="pestanas">
        <a href="<?= base_url('anime') ?>" class="activa">Recomendados para ti</a>
        <a href="<?= base_url('anime/catalogo') ?>">Catálogo completo</a>
    </div>
    <p class="ayuda">Ordenados según el porcentaje de coincidencia con los géneros de tu perfil.</p>

    <?php if (! $tienePerfil): ?>
        <div class="ok">Primero necesitamos conocer tus gustos. <a href="<?= base_url('test') ?>">Haz el test de compatibilidad</a>
            o <a href="<?= base_url('perfil/editar') ?>">elige tus géneros</a>.</div>
    <?php elseif (empty($recomendaciones)): ?>
        <div class="ok">Por ahora no hay anime que coincida con tu perfil.</div>
    <?php else: ?>
        <?php foreach ($recomendaciones as $a): ?>
            <div class="anime-fila">
                <div>
                    <?php if (! empty($a['cover_url'])): ?>
                        <img class="miniatura" style="width:64px;height:90px" src="<?= base_url($a['cover_url']) ?>" alt="<?= esc($a['title']) ?>">
                    <?php else: ?>
                        <div class="miniatura sin-imagen" style="width:64px;height:90px;font-size:12px">Portada</div>
                    <?php endif; ?>
                </div>
                <div style="flex:1">
                    <strong style="font-size:16px"><?= esc($a['title']) ?></strong>
                    <div class="ayuda"><?= esc(implode(' · ', $a['generos'])) ?></div>
                    <div class="ayuda">Coincide en: <strong><?= esc(implode(', ', $a['coinciden'])) ?></strong>
                        · <?= (int) $a['episodes'] ?> episodios · <?= esc($a['release_year']) ?> · ★ <?= esc(number_format((float) $a['rating'], 1)) ?></div>
                </div>
                <div class="coincidencia"><strong><?= esc(number_format((float) $a['coincidencia'], 0)) ?>%</strong><span>coincidencia</span></div>
                <a class="btn chico gris" href="<?= base_url('anime/' . $a['id']) ?>">Ver ficha</a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
