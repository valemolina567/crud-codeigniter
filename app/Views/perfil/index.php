<?= $this->extend('admin/layout') ?>
<?= $this->section('contenido') ?>

<div class="tarjeta">
    <div class="barra">
        <div>
            <h1 style="margin:0 0 4px">Mi perfil de intereses</h1>
            <span class="ayuda">Se completa con tu test y puedes ajustarlo manualmente.</span>
        </div>
        <a class="btn" href="<?= base_url('perfil/editar') ?>">Editar mis intereses</a>
    </div>

    <?php if (empty($personajes) && empty($partes) && empty($generos)): ?>
        <div class="ok">Aún no tienes intereses. <a href="<?= base_url('test') ?>">Haz el test de compatibilidad</a>
            o <a href="<?= base_url('perfil/editar') ?>">elige tus intereses manualmente</a>.</div>
    <?php else: ?>
        <h2>Personajes favoritos</h2>
        <div class="chips">
            <?php if (empty($personajes)): ?><span class="ayuda">Sin personajes seleccionados.</span><?php endif; ?>
            <?php foreach ($personajes as $p): ?>
                <span class="chip grande"><?= esc($p['name']) ?>
                    <?php if ($p['source'] === 'TEST'): ?><small>(test · <?= esc(number_format((float) $p['weight'] * 100, 0)) ?>%)</small><?php endif; ?></span>
            <?php endforeach; ?>
        </div>

        <h2 style="margin-top:20px">Partes de la saga</h2>
        <div class="chips">
            <?php if (empty($partes)): ?><span class="ayuda">Sin partes seleccionadas.</span><?php endif; ?>
            <?php foreach ($partes as $pt): ?>
                <span class="chip grande">Parte <?= (int) $pt['number'] ?> · <?= esc($pt['title']) ?></span>
            <?php endforeach; ?>
        </div>

        <h2 style="margin-top:20px">Géneros</h2>
        <div class="chips">
            <?php if (empty($generos)): ?><span class="ayuda">Sin géneros seleccionados.</span><?php endif; ?>
            <?php foreach ($generos as $g): ?>
                <span class="chip grande"><?= esc($g['name']) ?>
                    <?php if ($g['source'] === 'TEST'): ?><small>(test · <?= esc(number_format((float) $g['weight'], 2)) ?>)</small><?php endif; ?></span>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<div class="tarjeta">
    <h2>Historial de tests</h2>
    <?php if (empty($historial)): ?>
        <p class="ayuda">Todavía no has realizado ningún intento.</p>
    <?php else: ?>
        <table>
            <thead><tr><th>Fecha</th><th>Personaje principal</th><th>Compatibilidad</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($historial as $h): ?>
                <tr>
                    <td><?= esc(date('d/m/Y H:i', strtotime($h['taken_at']))) ?></td>
                    <td><strong><?= esc($h['personaje'] ?? '—') ?></strong></td>
                    <td><span class="chip verde"><?= esc(number_format((float) $h['top_compatibility'], 1)) ?>%</span></td>
                    <td><a class="btn chico gris" href="<?= base_url('test/resultado/' . $h['id']) ?>">Ver</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
