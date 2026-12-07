<?= $this->extend('admin/layout') ?>
<?= $this->section('contenido') ?>

<div class="tarjeta">
    <h1>Tu resultado</h1>
    <p class="ayuda">Test realizado el <?= esc(date('d/m/Y H:i', strtotime($intento['taken_at']))) ?></p>

    <?php if ($top): ?>
        <div class="resultado">
            <div class="resultado-img">
                <?php if (! empty($top['imagen'])): ?>
                    <img src="<?= base_url($top['imagen']) ?>" alt="<?= esc($top['name']) ?>">
                <?php else: ?>
                    <div class="sin-imagen"><?= esc(mb_substr($top['name'], 0, 1)) ?></div>
                <?php endif; ?>
            </div>
            <div class="resultado-info">
                <span class="ayuda">Mayor compatibilidad</span>
                <h2 style="font-size:28px; margin:2px 0">
                    <?= esc($top['name']) ?>
                </h2>
                <p class="ayuda" style="margin-top:0">
                    Parte <?= (int) $top['parte_numero'] ?> · <?= esc($top['parte_titulo']) ?>
                    <?php if (! empty($top['stand_name'])): ?> · Stand: <?= esc($top['stand_name']) ?><?php endif; ?>
                    · <span class="chip"><?= esc($top['role']) ?></span>
                </p>
                <div class="porcentaje-grande"><?= esc(number_format((float) $top['compatibility'], 0)) ?>%</div>
                <?php if (! empty($top['description'])): ?>
                    <p><?= esc($top['description']) ?></p>
                <?php endif; ?>

                <?php if (! empty($ranking)): ?>
                    <h3 style="margin:18px 0 8px; font-size:13px; letter-spacing:.5px; color:var(--morado-700)">RANKING DE COMPATIBILIDAD</h3>
                    <?php foreach ($ranking as $r): ?>
                        <div class="ranking-fila">
                            <a href="<?= base_url('test/resultado/' . $intento['id'] . '?personaje=' . (int) $r['id']) ?>#detalle"
                               title="Ver cómo se calculó"><?= esc($r['name']) ?></a>
                            <div class="progreso" style="height:8px"><div style="width: <?= (float) $r['compatibility'] ?>%"></div></div>
                            <strong><?= esc(number_format((float) $r['compatibility'], 0)) ?>%</strong>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="err">No hay resultados para este intento (puede que los personajes hayan sido eliminados).</div>
    <?php endif; ?>

    <p class="acciones" style="margin-top:22px; flex-wrap:wrap;">
        <a class="btn" href="<?= base_url('anime') ?>">Ver anime recomendados</a>
        <a class="btn gris" href="<?= base_url('afines') ?>">Ver usuarios afines</a>
        <a class="btn gris" href="<?= base_url('perfil') ?>">Mi perfil de intereses</a>
        <a class="btn gris" href="<?= base_url('test') ?>">Repetir test</a>
    </p>
</div>

<?php if ($seleccionado && ! empty($detalle)): ?>
<?php
    $sumaPeso   = array_sum(array_column($detalle, 'peso'));
    $sumaMaximo = array_sum(array_column($detalle, 'maximo'));
?>
<div class="tarjeta" id="detalle">
    <h2>¿Cómo se calculó tu compatibilidad con <?= esc($seleccionado['name']) ?>?</h2>
    <p class="ayuda">
        El sistema recorre las tablas desde tu intento:
        <strong>usuarios → quiz_attempts → attempt_answers → quiz_options → option_character_weights → characters</strong>.
        Para cada pregunta toma la opción que elegiste y el peso que esa opción da a este personaje.
        Toca otro personaje del ranking para ver su cálculo.
    </p>

    <table>
        <thead><tr><th>Pregunta</th><th>Tu respuesta</th><th style="text-align:center">Peso</th><th style="text-align:center">Máximo posible</th></tr></thead>
        <tbody>
        <?php foreach ($detalle as $d): ?>
            <tr>
                <td><?= esc($d['pregunta']) ?></td>
                <td><?= esc($d['opcion']) ?></td>
                <td style="text-align:center"><span class="chip <?= $d['peso'] > 0 ? 'verde' : 'gris' ?>"><?= (int) $d['peso'] ?></span></td>
                <td style="text-align:center"><?= (int) $d['maximo'] ?></td>
            </tr>
        <?php endforeach; ?>
        <tr>
            <th colspan="2">Totales</th>
            <th style="text-align:center"><?= (int) $sumaPeso ?></th>
            <th style="text-align:center"><?= (int) $sumaMaximo ?></th>
        </tr>
        </tbody>
    </table>

    <p style="margin-top:14px">
        <strong>Compatibilidad = <?= (int) $sumaPeso ?> ÷ <?= (int) $sumaMaximo ?> × 100 =
        <?= $sumaMaximo > 0 ? esc(number_format($sumaPeso / $sumaMaximo * 100, 1)) : '0' ?>%</strong>
    </p>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
