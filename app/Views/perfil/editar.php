<?= $this->extend('admin/layout') ?>
<?= $this->section('contenido') ?>

<div class="tarjeta">
    <h1>Editar mis intereses</h1>
    <p class="ayuda">Marca lo que te gusta. Lo que viene de tu test aparece marcado con «(test)» y puedes modificarlo.
        Lo que agregues aquí se guarda como selección manual y no se borra al repetir el test.</p>

    <form method="post" action="<?= base_url('perfil/editar') ?>">
        <?= csrf_field() ?>

        <h2 style="margin-top:20px">Personajes favoritos</h2>
        <?php foreach ($porParte as $encabezado => $lista): ?>
            <?php [$numero, $titulo] = explode('|', $encabezado, 2); ?>
            <p class="ayuda" style="margin:12px 0 4px"><strong>Parte <?= (int) $numero ?> · <?= esc($titulo) ?></strong></p>
            <div class="chips">
                <?php foreach ($lista as $c): ?>
                    <label class="chip-check">
                        <input type="checkbox" name="characters[]" value="<?= (int) $c['id'] ?>" <?= array_key_exists($c['id'], $selPersonajes) ? 'checked' : '' ?>>
                        <span><?= esc($c['name']) ?><?= ($selPersonajes[$c['id']] ?? '') === 'TEST' ? ' (test)' : '' ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>

        <h2 style="margin-top:24px">Partes de la saga</h2>
        <div class="chips">
            <?php foreach ($partes as $p): ?>
                <label class="chip-check">
                    <input type="checkbox" name="parts[]" value="<?= (int) $p['id'] ?>" <?= in_array($p['id'], $selPartes) ? 'checked' : '' ?>>
                    <span>Parte <?= (int) $p['number'] ?></span>
                </label>
            <?php endforeach; ?>
        </div>

        <h2 style="margin-top:24px">Géneros</h2>
        <div class="chips">
            <?php foreach ($generos as $g): ?>
                <label class="chip-check">
                    <input type="checkbox" name="genres[]" value="<?= (int) $g['id'] ?>" <?= array_key_exists($g['id'], $selGeneros) ? 'checked' : '' ?>>
                    <span><?= esc($g['name']) ?><?= ($selGeneros[$g['id']] ?? '') === 'TEST' ? ' (test)' : '' ?></span>
                </label>
            <?php endforeach; ?>
        </div>

        <p class="acciones" style="margin-top:26px">
            <button class="btn" type="submit">Guardar cambios</button>
            <a class="btn gris" href="<?= base_url('perfil') ?>">Cancelar</a>
        </p>
    </form>
</div>

<?= $this->endSection() ?>
