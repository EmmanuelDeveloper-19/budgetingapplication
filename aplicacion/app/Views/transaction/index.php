<?php
/*
 * Tipos de transacción. Ajusta las llaves a los valores reales de tu columna `type`.
 * Los alias permiten seguir leyendo registros viejos ('expense' se muestra como pago).
 */
$tipos = [
    'income'  => ['label' => 'Ingreso',        'badge' => 'badge-success', 'sign' => '+', 'icon' => 'fa-arrow-down', 'tone' => 'income'],
    'payment' => ['label' => 'Pago',           'badge' => 'badge-error',   'sign' => '-', 'icon' => 'fa-arrow-up',   'tone' => 'payment'],
    'pending' => ['label' => 'Pago pendiente', 'badge' => 'badge-warning', 'sign' => '',  'icon' => 'fa-clock',      'tone' => 'pending'],
];
$alias = ['expense' => 'payment'];

$metodos = [
    'efectivo'      => 'fa-money-bill-wave',
    'tarjeta'       => 'fa-credit-card',
    'transferencia' => 'fa-building-columns',
    'deposito'      => 'fa-piggy-bank',
];

$transacciones = $data['transactions'] ?? [];

$totales = ['income' => 0, 'payment' => 0, 'pending' => 0];
$conteo  = ['income' => 0, 'payment' => 0, 'pending' => 0];

foreach ($transacciones as $t) {
    $k = $alias[$t['type']] ?? $t['type'];
    if (!isset($tipos[$k])) {
        $k = 'payment';
    }
    $totales[$k] += abs((float) $t['amount']);
    $conteo[$k]++;
}

// Los pagos pendientes todavía no salieron del bolsillo, por eso no restan al balance.
$balance = $totales['income'] - $totales['payment'];
$total   = count($transacciones);
?>

<?php if ($total === 0): ?>

    <div class="empty-state rp-empty">
        <i class="fa-solid fa-chart-simple"></i>
        <strong>No hay transacciones registradas</strong>
        <p>Tus ingresos, pagos y pagos pendientes aparecerán en este reporte.</p>
    </div>

<?php else: ?>

    <section class="rp-summary" aria-label="Resumen">
        <article class="rp-stat rp-stat--balance">
            <span class="rp-stat-label">Balance</span>
            <strong class="rp-stat-value"><?= $balance < 0 ? '-' : ''; ?>$<?= number_format(abs($balance), 2); ?></strong>
            <small>Ingresos menos pagos realizados</small>
        </article>

        <article class="rp-stat">
            <span class="rp-icon income" aria-hidden="true"><i class="fa-solid fa-arrow-down"></i></span>
            <span class="rp-stat-label">Ingresos</span>
            <strong class="rp-stat-value">$<?= number_format($totales['income'], 2); ?></strong>
            <small><?= $conteo['income']; ?> <?= $conteo['income'] === 1 ? 'movimiento' : 'movimientos'; ?></small>
        </article>

        <article class="rp-stat">
            <span class="rp-icon payment" aria-hidden="true"><i class="fa-solid fa-arrow-up"></i></span>
            <span class="rp-stat-label">Pagos</span>
            <strong class="rp-stat-value">$<?= number_format($totales['payment'], 2); ?></strong>
            <small><?= $conteo['payment']; ?> <?= $conteo['payment'] === 1 ? 'movimiento' : 'movimientos'; ?></small>
        </article>

        <article class="rp-stat">
            <span class="rp-icon pending" aria-hidden="true"><i class="fa-solid fa-clock"></i></span>
            <span class="rp-stat-label">Por pagar</span>
            <strong class="rp-stat-value">$<?= number_format($totales['pending'], 2); ?></strong>
            <small><?= $conteo['pending']; ?> <?= $conteo['pending'] === 1 ? 'pendiente' : 'pendientes'; ?></small>
        </article>
    </section>

    <div class="rp-toolbar">
        <div class="rp-filters" role="group" aria-label="Filtrar por tipo">
            <button type="button" class="rp-filter is-active" data-filter="all" aria-pressed="true">
                Todas <span class="rp-count"><?= $total; ?></span>
            </button>
            <button type="button" class="rp-filter" data-filter="income" aria-pressed="false">
                Ingresos <span class="rp-count"><?= $conteo['income']; ?></span>
            </button>
            <button type="button" class="rp-filter" data-filter="payment" aria-pressed="false">
                Pagos <span class="rp-count"><?= $conteo['payment']; ?></span>
            </button>
            <button type="button" class="rp-filter" data-filter="pending" aria-pressed="false">
                Pendientes <span class="rp-count"><?= $conteo['pending']; ?></span>
            </button>
        </div>

        <div class="rp-search">
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            <input type="search" id="rp-search" class="field-control" placeholder="Buscar por nombre o método"
                aria-label="Buscar transacciones" autocomplete="off">
        </div>
    </div>

    <div class="rp-table-wrap">
        <table class="table report-table">
            <caption class="visually-hidden">Reporte de transacciones</caption>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Monto</th>
                    <th>Tipo</th>
                    <th>Método de pago</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody id="rp-body">
                <?php foreach ($transacciones as $i => $t): ?>
                    <?php
                    $k = $alias[$t['type']] ?? $t['type'];
                    $cfg = $tipos[$k] ?? $tipos['payment'];
                    $k = isset($tipos[$k]) ? $k : 'payment';

                    $metodo = (string) ($t['payment_method'] ?? '');
                    $metodoKey = mb_strtolower($metodo);
                    $metodoIcon = $metodos[$metodoKey] ?? 'fa-wallet';
                    $busqueda = mb_strtolower($t['name'] . ' ' . $metodo);
                    ?>
                    <tr data-type="<?= $k; ?>" data-search="<?= htmlspecialchars($busqueda); ?>">
                        <td class="col-index"><?= $i + 1; ?></td>

                        <td class="rp-name-cell">
                            <span class="rp-name">
                                <span class="rp-icon <?= $cfg['tone']; ?>" aria-hidden="true">
                                    <i class="fa-solid <?= $cfg['icon']; ?>"></i>
                                </span>
                                <span class="rp-name-text">
                                    <strong><?= htmlspecialchars($t['name']); ?></strong>
                                    <span class="rp-sub"><?= htmlspecialchars(ucfirst($metodo)); ?></span>
                                </span>
                            </span>
                        </td>

                        <td class="amount-col <?= $cfg['tone']; ?>">
                            <?= $cfg['sign']; ?>$<?= number_format(abs($t['amount']), 2); ?>
                        </td>

                        <td>
                            <span class="badge <?= $cfg['badge']; ?>"><?= $cfg['label']; ?></span>
                        </td>

                        <td class="rp-method-cell">
                            <span class="rp-method">
                                <i class="fa-solid <?= $metodoIcon; ?>" aria-hidden="true"></i>
                                <?= htmlspecialchars(ucfirst($metodo)); ?>
                            </span>
                        </td>

                        <td class="rp-date"><?= date('d/m/Y', strtotime($t['transaction_date'])); ?></td>
                    </tr>
                <?php endforeach; ?>

                <tr class="rp-no-results" id="rp-no-results" hidden>
                    <td colspan="6" class="empty-row">Ninguna transacción coincide con tu búsqueda.</td>
                </tr>
            </tbody>
        </table>
    </div>

    <p class="rp-footnote" id="rp-footnote" aria-live="polite">
        Mostrando <?= $total; ?> de <?= $total; ?> transacciones
    </p>

    <script>
        (() => {
            const rows = Array.from(document.querySelectorAll('#rp-body tr[data-type]'));
            const filters = document.querySelectorAll('.rp-filter');
            const search = document.getElementById('rp-search');
            const empty = document.getElementById('rp-no-results');
            const footnote = document.getElementById('rp-footnote');
            let active = 'all';

            function apply() {
                const q = search.value.trim().toLowerCase();
                let visible = 0;

                rows.forEach((row) => {
                    const okType = active === 'all' || row.dataset.type === active;
                    const okText = !q || row.dataset.search.includes(q);
                    const show = okType && okText;
                    row.hidden = !show;
                    if (show) visible++;
                });

                empty.hidden = visible !== 0;
                footnote.textContent = 'Mostrando ' + visible + ' de ' + rows.length + ' transacciones';
            }

            filters.forEach((btn) => {
                btn.addEventListener('click', () => {
                    active = btn.dataset.filter;
                    filters.forEach((b) => {
                        const on = b === btn;
                        b.classList.toggle('is-active', on);
                        b.setAttribute('aria-pressed', on);
                    });
                    apply();
                });
            });

            search.addEventListener('input', apply);
        })();
    </script>

<?php endif; ?>