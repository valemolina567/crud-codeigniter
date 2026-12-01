<?= $this->extend('admin/layout') ?>
<?= $this->section('contenido') ?>

<div class="tarjeta">
    <h1>Test de compatibilidad con personajes de JoJo</h1>
    <p>Responde con sinceridad: calcularemos con qué personaje tienes mayor afinidad según tu forma de ser.
       Tus resultados alimentan tu <a href="<?= base_url('perfil') ?>">perfil de intereses</a> y las
       <a href="<?= base_url('anime') ?>">recomendaciones de anime</a>.</p>

    <?php if ($totalPreguntas > 0): ?>
        <p class="ayuda">El test tiene <strong><?= (int) $totalPreguntas ?></strong> preguntas. Puedes repetirlo cuantas veces quieras.</p>
        <form method="post" action="<?= base_url('test/iniciar') ?>" style="margin-top:16px">
            <?= csrf_field() ?>
            <button class="btn" type="submit"><?= empty($historial) ? 'Comenzar el test' : 'Repetir el test' ?></button>
        </form>
    <?php else: ?>
        <div class="err">El test todavía no está disponible: el administrador debe activar las preguntas.</div>
    <?php endif; ?>
</div>

<?php if (! empty($historial)): ?>
<div class="tarjeta">
    <h2>Historial de intentos</h2>
    <table>
        <thead><tr><th>Fecha</th><th>Personaje principal</th><th>Compatibilidad</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($historial as $h): ?>
            <tr>
                <td><?= esc(date('d/m/Y H:i', strtotime($h['taken_at']))) ?></td>
                <td><strong><?= esc($h['personaje'] ?? '—') ?></strong></td>
                <td><span class="chip verde"><?= esc(number_format((float) $h['top_compatibility'], 1)) ?>%</span></td>
                <td><a class="btn chico gris" href="<?= base_url('test/resultado/' . $h['id']) ?>">Ver resultado</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
