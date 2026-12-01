<?= $this->extend('admin/layout') ?>
<?= $this->section('contenido') ?>

<div class="tarjeta">
    <h1>Usuarios y grupos con intereses afines</h1>
    <p class="ayuda">Calculados comparando tu perfil de intereses con el de los demás miembros.</p>

    <?php if (! $tienePerfil): ?>
        <div class="ok">Aún no tienes perfil. <a href="<?= base_url('test') ?>">Haz el test</a> o
            <a href="<?= base_url('perfil/editar') ?>">elige tus intereses</a> para ver usuarios afines.</div>
    <?php else: ?>
        <h2>Usuarios recomendados</h2>
        <?php if (empty($usuarios)): ?>
            <p class="ayuda">Todavía no hay usuarios con una afinidad mínima del 30 % contigo.</p>
        <?php endif; ?>
        <?php foreach ($usuarios as $u): ?>
            <div class="anime-fila">
                <div class="avatar"><?= esc(mb_strtoupper(mb_substr($u['usuario'], 0, 1))) ?></div>
                <div style="flex:1">
                    <strong><?= esc($u['usuario']) ?></strong>
                    <div class="ayuda">Intereses compartidos: <?= esc(implode(', ', $u['compartidos'])) ?></div>
                </div>
                <div class="coincidencia"><strong><?= esc(number_format($u['afinidad'], 0)) ?>%</strong><span>afinidad</span></div>
            </div>
        <?php endforeach; ?>

        <h2 style="margin-top:22px">Grupos de interés sugeridos</h2>
        <div class="chips">
            <?php foreach ($grupos as $g): ?>
                <span class="chip grande <?= $g['es_mio'] ? 'verde' : '' ?>"><?= esc($g['nombre']) ?> (<?= (int) $g['miembros'] ?>)</span>
            <?php endforeach; ?>
        </div>
        <p class="ayuda">Los grupos se forman automáticamente según el interés dominante (el de mayor peso) de cada usuario.
            El resaltado es el de tu interés dominante.</p>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
