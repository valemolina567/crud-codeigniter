<?= $this->extend('admin/layout') ?>
<?= $this->section('contenido') ?>

<div class="tarjeta">
    <h1>Mi perfil de intereses</h1>
    <p class="ayuda">Se completa automáticamente con los resultados de tu test más reciente.</p>

    <?php if (empty($personajes) && empty($generos)): ?>
        <div class="ok">Aún no tienes intereses. <a href="<?= base_url('test') ?>">Haz el test de compatibilidad</a> para generar tu perfil.</div>
    <?php else: ?>
        <h2>Personajes afines</h2>
        <div class="chips">
            <?php foreach ($personajes as $p): ?>
                <span class="chip grande"><?= esc($p['name']) ?> · <?= esc(number_format((float) $p['weight'] * 100, 0)) ?>%
                    <?php if ($p['source'] === 'TEST'): ?><small>(test)</small><?php endif; ?></span>
            <?php endforeach; ?>
        </div>

        <h2 style="margin-top:20px">Géneros dominantes</h2>
        <div class="chips">
            <?php if (empty($generos)): ?>
                <span class="ayuda">Ningún género alcanzó el peso mínimo (0,5) en tu último test.</span>
            <?php endif; ?>
            <?php foreach ($generos as $g): ?>
                <span class="chip grande"><?= esc($g['name']) ?> · <?= esc(number_format((float) $g['weight'], 2)) ?>
                    <?php if ($g['source'] === 'TEST'): ?><small>(test)</small><?php endif; ?></span>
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
