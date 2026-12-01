<?= $this->extend('admin/layout') ?>
<?= $this->section('contenido') ?>

<div class="tarjeta">
    <h1>Catálogo de anime</h1>
    <div class="pestanas">
        <a href="<?= base_url('anime') ?>">Recomendados para ti</a>
        <a href="<?= base_url('anime/catalogo') ?>" class="activa">Catálogo completo</a>
    </div>

    <?php if (empty($animes)): ?>
        <div class="ok">El catálogo está vacío por ahora.</div>
    <?php endif; ?>

    <?php foreach ($animes as $a): ?>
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
                <div class="ayuda"><?= (int) $a['episodes'] ?> episodios · <?= esc($a['release_year']) ?> · ★ <?= esc(number_format((float) $a['rating'], 1)) ?></div>
            </div>
            <a class="btn chico gris" href="<?= base_url('anime/' . $a['id']) ?>">Ver ficha</a>
        </div>
    <?php endforeach; ?>
</div>

<?= $this->endSection() ?>
