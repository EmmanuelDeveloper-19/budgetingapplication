<?php
/*
 * PANEL DE DEUDAS (zona principal)
 *
 * Datos que espera la vista en $data (cámbialos cuando termines tu lógica):
 *
 *  $data['upcoming_debts'] = [
 *      ['creditor' => 'Carlos Mendoza', 'concept' => 'Préstamo', 'amount' => 1200.00,
 *       'due_date' => '2026-12-17', 'kind' => 'contact' | 'card'],
 *  ];
 *  $data['month_items'] = [   // lo que toca pagar este mes
 *      ['creditor' => 'Carlos Mendoza', 'total' => 1200.00, 'paid' => 600.00],
 *  ];
 *  $data['debt_history'] = [  // pagos y abonos realizados
 *      ['date' => '2026-12-01', 'creditor' => 'Ana López', 'concept' => 'Renta',
 *       'amount' => 800.00, 'status' => 'paid' | 'partial' | 'pending'],
 *  ];
 *
 * Si alguna de las tres llaves no existe, se muestran datos de ejemplo.
 */

$meses = [
    1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
    5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
    9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre'
];

$money = fn(float $n): string => '$' . number_format($n, 2);
$mesCorto = fn(int $ts): string => ucfirst(mb_substr($meses[(int) date('n', $ts)], 0, 3));
$mesLargo = fn(int $ts): string => ucfirst($meses[(int) date('n', $ts)]) . ' ' . date('Y', $ts);
$iniciales = function (string $nombre): string {
    $partes = preg_split('/\s+/', trim($nombre));
    $ini = mb_substr($partes[0] ?? '', 0, 1);
    if (count($partes) > 1) {
        $ini .= mb_substr($partes[1], 0, 1);
    }
    return mb_strtoupper($ini);
};

/* ---------- Datos (reales o de ejemplo) ---------- */

$upcoming   = $data['upcoming_debts'] ?? null;
$monthItems = $data['month_items'] ?? null;
$history    = $data['debt_history'] ?? null;

if ($upcoming === null || $monthItems === null || $history === null) {
    $dia = fn(int $atras, int $d): string => date('Y-m-d', mktime(0, 0, 0, (int) date('n') - $atras, $d, (int) date('Y')));

    $upcoming = [
        ['creditor' => 'Marta Ruiz',      'concept' => 'Boletos de concierto', 'amount' => 300.00,  'due_date' => date('Y-m-d', strtotime('-1 day')),  'kind' => 'contact'],
        ['creditor' => 'Carlos Mendoza',  'concept' => 'Préstamo laptop',      'amount' => 600.00,  'due_date' => date('Y-m-d', strtotime('+2 days')), 'kind' => 'contact'],
        ['creditor' => 'Tarjeta BBVA',    'concept' => 'Pago mínimo',          'amount' => 2450.00, 'due_date' => date('Y-m-d', strtotime('+6 days')), 'kind' => 'card'],
        ['creditor' => 'Luis Pérez',      'concept' => 'Cena de equipo',       'amount' => 450.00,  'due_date' => date('Y-m-d', strtotime('+18 days')), 'kind' => 'contact'],
    ];
    $monthItems = [
        ['creditor' => 'Carlos Mendoza', 'total' => 1200.00, 'paid' => 600.00],
        ['creditor' => 'Ana López',      'total' => 800.00,  'paid' => 800.00],
        ['creditor' => 'Tarjeta BBVA',   'total' => 3450.00, 'paid' => 1000.00],
        ['creditor' => 'Luis Pérez',     'total' => 450.00,  'paid' => 0.00],
    ];
    $history = [
        ['date' => $dia(0, 1),  'creditor' => 'Ana López',      'concept' => 'Renta compartida',  'amount' => 800.00,  'status' => 'paid'],
        ['date' => $dia(0, 2),  'creditor' => 'Carlos Mendoza', 'concept' => 'Préstamo laptop',   'amount' => 600.00,  'status' => 'partial'],
        ['date' => $dia(0, 3),  'creditor' => 'Tarjeta BBVA',   'concept' => 'Abono a tarjeta',   'amount' => 1000.00, 'status' => 'partial'],
        ['date' => $dia(1, 26), 'creditor' => 'Tarjeta BBVA',   'concept' => 'Pago mínimo',       'amount' => 2100.00, 'status' => 'paid'],
        ['date' => $dia(1, 18), 'creditor' => 'Luis Pérez',     'concept' => 'Cena de equipo',    'amount' => 380.00,  'status' => 'paid'],
        ['date' => $dia(1, 10), 'creditor' => 'Carlos Mendoza', 'concept' => 'Préstamo laptop',   'amount' => 600.00,  'status' => 'paid'],
        ['date' => $dia(1, 1),  'creditor' => 'Ana López',      'concept' => 'Renta compartida',  'amount' => 800.00,  'status' => 'paid'],
        ['date' => $dia(2, 27), 'creditor' => 'Tarjeta BBVA',   'concept' => 'Pago mínimo',       'amount' => 1900.00, 'status' => 'paid'],
        ['date' => $dia(2, 14), 'creditor' => 'Marta Ruiz',     'concept' => 'Boletos de concierto', 'amount' => 300.00, 'status' => 'paid'],
        ['date' => $dia(2, 5),  'creditor' => 'Ana López',      'concept' => 'Renta compartida',  'amount' => 800.00,  'status' => 'paid'],
    ];
}

/* ---------- Próximos vencimientos ---------- */

usort($upcoming, fn($a, $b) => strcmp($a['due_date'], $b['due_date']));
$upcoming = array_slice($upcoming, 0, 4);
$hoy = new DateTimeImmutable('today');

/* ---------- Pagos de este mes ---------- */

$mesTotal = array_sum(array_column($monthItems, 'total'));
$mesPagado = array_sum(array_column($monthItems, 'paid'));
$mesRestante = max(0, $mesTotal - $mesPagado);
$mesPct = $mesTotal > 0 ? (int) round($mesPagado / $mesTotal * 100) : 0;
$mesNombre = ucfirst($meses[(int) date('n')]);

/* ---------- Gráfica: a quién le pago más ---------- */

$porAcreedor = [];
foreach ($history as $h) {
    if ($h['status'] === 'pending') {
        continue;
    }
    $porAcreedor[$h['creditor']] = ($porAcreedor[$h['creditor']] ?? 0) + (float) $h['amount'];
}
arsort($porAcreedor);

$top = array_slice($porAcreedor, 0, 5, true);
$otros = array_sum(array_slice($porAcreedor, 5));
if ($otros > 0) {
    $top['Otros'] = $otros;
}
$granTotal = array_sum($porAcreedor);
$maxBarra = $top ? max($top) : 0;

/* ---------- Histórico por meses ---------- */

usort($history, fn($a, $b) => strcmp($b['date'], $a['date']));

$mesesHist = [];
foreach ($history as $h) {
    $mesesHist[date('Y-m', strtotime($h['date']))] = strtotime($h['date']);
}
krsort($mesesHist);
$mesesHist = array_slice($mesesHist, 0, 6, true);

$mesActual = date('Y-m');
$filtroInicial = isset($mesesHist[$mesActual]) ? $mesActual : (array_key_first($mesesHist) ?? 'all');

$estados = [
    'paid'    => ['label' => 'Pagado',    'badge' => 'badge-success'],
    'partial' => ['label' => 'Abono',     'badge' => 'badge-info'],
    'pending' => ['label' => 'Pendiente', 'badge' => 'badge-warning'],
];
?>

<div class="db-panel">

    <!-- ========== PRÓXIMOS VENCIMIENTOS ========== -->
    <section class="db-section" aria-labelledby="db-due-title">
        <div class="db-section-head">
            <div>
                <h2 id="db-due-title" class="db-title">Próximos vencimientos</h2>
                <p class="db-subtitle">Lo que vence primero, para que no se te pase.</p>
            </div>
        </div>

        <?php if (empty($upcoming)): ?>
            <div class="db-empty">
                <i class="fa-solid fa-circle-check"></i>
                <strong>No tienes vencimientos próximos</strong>
                <span>Cuando registres una deuda con fecha, aparecerá aquí.</span>
            </div>
        <?php else: ?>
            <div class="db-due-grid">
                <?php foreach ($upcoming as $d): ?>
                    <?php
                    $venc = new DateTimeImmutable($d['due_date']);
                    $dias = (int) $hoy->diff($venc)->format('%r%a');

                    if ($dias < 0) {
                        $tono = 'danger';
                        $cuando = 'Venció hace ' . abs($dias) . ($dias === -1 ? ' día' : ' días');
                    } elseif ($dias === 0) {
                        $tono = 'danger';
                        $cuando = 'Vence hoy';
                    } elseif ($dias === 1) {
                        $tono = 'warning';
                        $cuando = 'Vence mañana';
                    } else {
                        $tono = $dias <= 7 ? 'warning' : 'calm';
                        $cuando = 'Vence en ' . $dias . ' días';
                    }
                    $esTarjeta = ($d['kind'] ?? 'contact') === 'card';
                    ?>
                    <article class="db-due">
                        <header class="db-due-head">
                            <span class="db-avatar <?= $esTarjeta ? 'is-card' : ''; ?>" aria-hidden="true">
                                <?php if ($esTarjeta): ?>
                                    <i class="fa-solid fa-credit-card"></i>
                                <?php else: ?>
                                    <?= htmlspecialchars($iniciales($d['creditor'])); ?>
                                <?php endif; ?>
                            </span>
                            <div class="db-due-who">
                                <strong><?= htmlspecialchars($d['creditor']); ?></strong>
                                <span><?= htmlspecialchars($d['concept']); ?></span>
                            </div>
                        </header>

                        <p class="db-due-amount"><?= $money((float) $d['amount']); ?></p>

                        <footer class="db-due-foot">
                            <span class="db-when <?= $tono; ?>"><?= $cuando; ?></span>
                            <span class="db-due-date">
                                <?= date('j', $venc->getTimestamp()) . ' ' . $mesCorto($venc->getTimestamp()); ?>
                            </span>
                        </footer>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- ========== PAGOS DEL MES + GRÁFICA ========== -->
    <div class="db-grid">

        <section class="db-card" aria-labelledby="db-month-title">
            <div class="db-section-head">
                <div>
                    <h2 id="db-month-title" class="db-title">Pagos de <?= $mesNombre; ?></h2>
                    <p class="db-subtitle">Lo que has abonado y lo que te falta.</p>
                </div>
            </div>

            <div class="db-month-hero">
                <span class="db-month-label">Te falta pagar</span>
                <strong class="db-month-remaining"><?= $money((float) $mesRestante); ?></strong>
            </div>

            <div class="db-progress" role="progressbar" aria-valuenow="<?= $mesPct; ?>" aria-valuemin="0"
                aria-valuemax="100" aria-label="Avance de pagos del mes">
                <span class="db-progress-fill" style="width: <?= $mesPct; ?>%"></span>
            </div>

            <dl class="db-month-stats">
                <div>
                    <dt>Abonado</dt>
                    <dd class="is-success"><?= $money((float) $mesPagado); ?></dd>
                </div>
                <div>
                    <dt>Total del mes</dt>
                    <dd><?= $money((float) $mesTotal); ?></dd>
                </div>
                <div>
                    <dt>Avance</dt>
                    <dd><?= $mesPct; ?>%</dd>
                </div>
            </dl>

            <ul class="db-month-list">
                <?php foreach ($monthItems as $m): ?>
                    <?php
                    $pct = $m['total'] > 0 ? min(100, (int) round($m['paid'] / $m['total'] * 100)) : 0;
                    $listo = $m['total'] > 0 && $m['paid'] >= $m['total'];
                    ?>
                    <li class="db-month-item">
                        <div class="db-month-row">
                            <span class="db-month-name">
                                <?= htmlspecialchars($m['creditor']); ?>
                                <?php if ($listo): ?>
                                    <i class="fa-solid fa-circle-check db-done" title="Liquidado" aria-label="Liquidado"></i>
                                <?php endif; ?>
                            </span>
                            <span class="db-month-amounts">
                                <?= $money((float) $m['paid']); ?>
                                <span>de <?= $money((float) $m['total']); ?></span>
                            </span>
                        </div>
                        <div class="db-progress db-progress--sm <?= $listo ? 'is-done' : ''; ?>">
                            <span class="db-progress-fill" style="width: <?= $pct; ?>%"></span>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="db-card" aria-labelledby="db-chart-title">
            <div class="db-section-head">
                <div>
                    <h2 id="db-chart-title" class="db-title">¿A quién le pago más?</h2>
                    <p class="db-subtitle">
                        Total pagado en los últimos <?= count($mesesHist); ?> meses:
                        <strong><?= $money((float) $granTotal); ?></strong>
                    </p>
                </div>
            </div>

            <?php if (empty($top)): ?>
                <div class="db-empty">
                    <i class="fa-solid fa-chart-simple"></i>
                    <strong>Todavía no hay pagos para graficar</strong>
                </div>
            <?php else: ?>
                <ol class="db-bars">
                    <?php $n = 0; foreach ($top as $nombre => $monto): ?>
                        <?php
                        $ancho = $maxBarra > 0 ? max(4, (int) round($monto / $maxBarra * 100)) : 0;
                        $parte = $granTotal > 0 ? round($monto / $granTotal * 100) : 0;
                        ?>
                        <li class="db-bar">
                            <div class="db-bar-row">
                                <span class="db-bar-name"><?= htmlspecialchars($nombre); ?></span>
                                <span class="db-bar-value">
                                    <?= $money((float) $monto); ?>
                                    <span><?= $parte; ?>%</span>
                                </span>
                            </div>
                            <div class="db-bar-track">
                                <span class="db-bar-fill <?= $n === 0 ? 'is-top' : ''; ?>" style="width: <?= $ancho; ?>%"></span>
                            </div>
                        </li>
                        <?php $n++; ?>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
        </section>
    </div>

    <!-- ========== HISTÓRICO ========== -->
    <section class="db-card" aria-labelledby="db-history-title">
        <div class="db-section-head db-section-head--wrap">
            <div>
                <h2 id="db-history-title" class="db-title">Histórico de pagos</h2>
                <p class="db-subtitle">Filtra por mes para revisar lo que ya pagaste.</p>
            </div>

            <?php if (!empty($mesesHist)): ?>
                <div class="db-filters" role="group" aria-label="Filtrar por mes">
                    <?php foreach ($mesesHist as $key => $ts): ?>
                        <?php $activo = $key === $filtroInicial; ?>
                        <button type="button" class="db-filter <?= $activo ? 'is-active' : ''; ?>"
                            data-month="<?= $key; ?>" aria-pressed="<?= $activo ? 'true' : 'false'; ?>">
                            <?= $mesCorto($ts) . ' ' . date('Y', $ts); ?>
                        </button>
                    <?php endforeach; ?>
                    <button type="button" class="db-filter <?= $filtroInicial === 'all' ? 'is-active' : ''; ?>"
                        data-month="all" aria-pressed="<?= $filtroInicial === 'all' ? 'true' : 'false'; ?>">
                        Todos
                    </button>
                </div>
            <?php endif; ?>
        </div>

        <div class="db-table-wrap">
            <table class="table db-table">
                <caption class="visually-hidden">Histórico de pagos de deudas</caption>
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Acreedor</th>
                        <th>Concepto</th>
                        <th>Monto</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody id="db-body">
                    <?php foreach ($history as $h): ?>
                        <?php
                        $ts = strtotime($h['date']);
                        $est = $estados[$h['status']] ?? $estados['paid'];
                        $cuenta = $h['status'] === 'pending' ? 0 : (float) $h['amount'];
                        ?>
                        <tr data-month="<?= date('Y-m', $ts); ?>" data-paid="<?= $cuenta; ?>">
                            <td class="db-date"><?= date('d/m/Y', $ts); ?></td>
                            <td>
                                <span class="db-who">
                                    <span class="db-avatar db-avatar--sm" aria-hidden="true"><?= htmlspecialchars($iniciales($h['creditor'])); ?></span>
                                    <?= htmlspecialchars($h['creditor']); ?>
                                </span>
                            </td>
                            <td class="db-concept"><?= htmlspecialchars($h['concept']); ?></td>
                            <td class="amount-col"><?= $money((float) $h['amount']); ?></td>
                            <td><span class="badge <?= $est['badge']; ?>"><?= $est['label']; ?></span></td>
                        </tr>
                    <?php endforeach; ?>

                    <tr id="db-no-results" hidden>
                        <td colspan="5" class="empty-row">No hay pagos en este mes.</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3">Total pagado en el periodo</td>
                        <td colspan="2" class="amount-col" id="db-total">$0.00</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>
</div>

<script>
    (() => {
        const rows = Array.from(document.querySelectorAll('#db-body tr[data-month]'));
        const filters = document.querySelectorAll('.db-filter');
        const empty = document.getElementById('db-no-results');
        const total = document.getElementById('db-total');

        const money = (n) => '$' + n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        function apply(month) {
            let visible = 0;
            let sum = 0;

            rows.forEach((row) => {
                const show = month === 'all' || row.dataset.month === month;
                row.hidden = !show;
                if (show) {
                    visible++;
                    sum += parseFloat(row.dataset.paid) || 0;
                }
            });

            empty.hidden = visible !== 0;
            total.textContent = money(sum);
        }

        filters.forEach((btn) => {
            btn.addEventListener('click', () => {
                filters.forEach((b) => {
                    const on = b === btn;
                    b.classList.toggle('is-active', on);
                    b.setAttribute('aria-pressed', on);
                });
                apply(btn.dataset.month);
            });
        });

        const initial = document.querySelector('.db-filter.is-active');
        apply(initial ? initial.dataset.month : 'all');
    })();
</script>