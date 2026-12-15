<?php
$meses = [
    1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
    5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
    9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre'
];
$dias = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];

$fechaLarga = function (int $ts) use ($meses): string {
    return date('j', $ts) . ' de ' . $meses[(int) date('n', $ts)] . ' de ' . date('Y', $ts);
};

$etiquetaDia = function (int $ts) use ($meses, $dias): string {
    $dia = date('Y-m-d', $ts);
    if ($dia === date('Y-m-d')) {
        return 'Hoy';
    }
    if ($dia === date('Y-m-d', strtotime('-1 day'))) {
        return 'Ayer';
    }
    return ucfirst($dias[(int) date('w', $ts)]) . ' ' . date('j', $ts) . ' de ' . $meses[(int) date('n', $ts)];
};

// Agrupa por día y calcula el balance de cada día
$grupos = [];
foreach (($data['transactions'] ?? []) as $t) {
    $ts = strtotime($t['transaction_date']);
    $key = date('Y-m-d', $ts);
    $grupos[$key]['ts'] = $ts;
    $grupos[$key]['items'][] = $t;
    $grupos[$key]['balance'] = ($grupos[$key]['balance'] ?? 0)
        + ($t['type'] === 'EXPENSE' ? -abs($t['amount']) : abs($t['amount']));
}
?>

<?php if (empty($grupos)): ?>

    <div class="empty-state tx-empty">
        <i class="fa-solid fa-receipt"></i>
        <strong>Todavía no hay transacciones</strong>
        <p>Cuando registres un ingreso o un gasto, aparecerá aquí.</p>
    </div>

<?php else: ?>

    <div class="page-column">
        <div class="tx-list">

            <?php foreach ($grupos as $grupo): ?>
                <?php
                $balance = $grupo['balance'];
                $balanceClass = $balance < 0 ? 'expense' : 'income';
                $balanceSign = $balance < 0 ? '-' : '+';
                ?>

                <section class="tx-group">
                    <header class="tx-group-header">
                        <h3 class="tx-group-title"><?= htmlspecialchars($etiquetaDia($grupo['ts'])); ?></h3>
                        <span class="tx-group-balance <?= $balanceClass; ?>">
                            <?= $balanceSign; ?>$<?= number_format(abs($balance), 2); ?>
                        </span>
                    </header>

                    <div class="tx-group-body">
                        <?php foreach ($grupo['items'] as $t): ?>
                            <?php
                            $isExpense = $t['type'] === 'EXPENSE';
                            $amountClass = $isExpense ? 'expense' : 'income';
                            $sign = $isExpense ? '-' : '+';
                            $icon = $isExpense ? 'fa-arrow-up' : 'fa-arrow-down';
                            $ts = strtotime($t['transaction_date']);

                            $payload = [
                                'id'          => $t['id'] ?? null,
                                'name'        => $t['name'],
                                'description' => $t['description'] ?? '',
                                'amount'      => abs((float) $t['amount']),
                                'amountText'  => $sign . '$' . number_format(abs($t['amount']), 2),
                                'type'        => $isExpense ? 'EXPENSE' : 'INCOME',
                                'date'        => date('Y-m-d', $ts),
                                'dateText'    => $fechaLarga($ts),
                            ];
                            ?>

                            <button type="button" class="tx-item"
                                data-tx="<?= htmlspecialchars(json_encode($payload, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8'); ?>"
                                aria-haspopup="dialog">

                                <span class="tx-icon <?= $amountClass; ?>" aria-hidden="true">
                                    <i class="fa-solid <?= $icon; ?>"></i>
                                </span>

                                <span class="tx-info">
                                    <span class="tx-name"><?= htmlspecialchars($t['name']); ?></span>
                                    <span class="tx-desc">
                                        <?= htmlspecialchars($t['description'] ?: 'Sin descripción'); ?>
                                    </span>
                                </span>

                                <span class="tx-amount <?= $amountClass; ?>">
                                    <?= $sign; ?>$<?= number_format(abs($t['amount']), 2); ?>
                                </span>

                                <i class="fa-solid fa-chevron-right tx-chevron" aria-hidden="true"></i>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </section>

            <?php endforeach; ?>

        </div>
    </div>

    <!-- ========== MODAL: DETALLE ========== -->
    <dialog id="tx-detail" class="app-modal tx-modal" aria-labelledby="tx-detail-title">
        <div class="modal-header">
            <div class="tx-modal-heading">
                <span class="tx-icon" id="tx-detail-icon" aria-hidden="true"><i class="fa-solid"></i></span>
                <div>
                    <h2 id="tx-detail-title"></h2>
                    <p id="tx-detail-date"></p>
                </div>
            </div>
            <button type="button" class="modal-close" data-close aria-label="Cerrar">&times;</button>
        </div>

        <div class="modal-body">
            <div class="tx-hero">
                <span class="tx-hero-amount" id="tx-detail-amount"></span>
                <span class="tx-badge" id="tx-detail-badge"></span>
            </div>

            <dl class="tx-facts">
                <div>
                    <dt>Descripción</dt>
                    <dd id="tx-detail-desc"></dd>
                </div>
                <div>
                    <dt>Fecha</dt>
                    <dd id="tx-detail-date-long"></dd>
                </div>
            </dl>
        </div>

        <div class="modal-footer tx-footer-split">
            <button type="button" class="btn btn-ghost-danger" id="tx-open-delete">
                <i class="fa-solid fa-trash-can"></i> Eliminar
            </button>
            <button type="button" class="btn btn-primary" id="tx-open-edit">
                <i class="fa-solid fa-pen"></i> Editar
            </button>
        </div>
    </dialog>

    <!-- ========== MODAL: EDITAR ========== -->
    <dialog id="tx-edit" class="app-modal tx-modal" aria-labelledby="tx-edit-title">
        <form method="post" action="/transactions/update">
            <?php /* Agrega aquí tu token CSRF: <input type="hidden" name="csrf" value="..."> */ ?>
            <input type="hidden" name="id" id="tx-edit-id">

            <div class="modal-header">
                <div>
                    <h2 id="tx-edit-title">Editar transacción</h2>
                    <p>Los cambios se guardan al presionar «Guardar cambios».</p>
                </div>
                <button type="button" class="modal-close" data-close aria-label="Cerrar">&times;</button>
            </div>

            <div class="modal-body">
                <div class="field-group">
                    <label for="tx-edit-name">Nombre</label>
                    <input class="field-control" type="text" id="tx-edit-name" name="name" maxlength="80" required>
                </div>

                <div class="field-group">
                    <label for="tx-edit-amount">Monto</label>
                    <div class="field-control-wrap--amount">
                        <span class="field-prefix">$</span>
                        <input class="field-control field-control--amount" type="number" id="tx-edit-amount"
                            name="amount" min="0.01" step="0.01" required>
                    </div>
                </div>

                <div class="field-group">
                    <span class="tx-label">Tipo</span>
                    <div class="tx-segment">
                        <label>
                            <input type="radio" name="type" value="EXPENSE">
                            <span class="expense"><i class="fa-solid fa-arrow-up"></i> Gasto</span>
                        </label>
                        <label>
                            <input type="radio" name="type" value="INCOME">
                            <span class="income"><i class="fa-solid fa-arrow-down"></i> Ingreso</span>
                        </label>
                    </div>
                </div>

                <div class="field-group">
                    <label for="tx-edit-date">Fecha</label>
                    <input class="field-control" type="date" id="tx-edit-date" name="transaction_date" required>
                </div>

                <div class="field-group">
                    <label for="tx-edit-desc">Descripción</label>
                    <textarea class="field-control" id="tx-edit-desc" name="description" maxlength="255"></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="tx-edit-back">Volver</button>
                <button type="submit" class="btn btn-primary">Guardar cambios</button>
            </div>
        </form>
    </dialog>

    <!-- ========== MODAL: ELIMINAR ========== -->
    <dialog id="tx-delete" class="app-modal tx-modal" aria-labelledby="tx-delete-title">
        <form method="post" action="/transactions/delete">
            <?php /* Agrega aquí tu token CSRF */ ?>
            <input type="hidden" name="id" id="tx-delete-id">

            <div class="modal-body tx-delete-body">
                <div class="delete-warning-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <h2 id="tx-delete-title">¿Eliminar esta transacción?</h2>
                <p class="tx-delete-summary">
                    <strong id="tx-delete-name"></strong><br>
                    <span id="tx-delete-amount"></span>
                </p>
                <p class="text-secondary">Esta acción no se puede deshacer.</p>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="tx-delete-cancel">Cancelar</button>
                <button type="submit" class="btn btn-danger">Sí, eliminar</button>
            </div>
        </form>
    </dialog>

    <script>
        (() => {
            const $ = (id) => document.getElementById(id);
            const detail = $('tx-detail');
            const edit = $('tx-edit');
            const del = $('tx-delete');
            let current = null;

            const swap = (from, to) => { from.close(); to.showModal(); };

            function fillDetail(t) {
                const isExpense = t.type === 'EXPENSE';
                const kind = isExpense ? 'expense' : 'income';

                $('tx-detail-title').textContent = t.name;
                $('tx-detail-date').textContent = t.dateText;
                $('tx-detail-date-long').textContent = t.dateText;
                $('tx-detail-desc').textContent = t.description || 'Sin descripción';

                const amount = $('tx-detail-amount');
                amount.textContent = t.amountText;
                amount.className = 'tx-hero-amount ' + kind;

                const badge = $('tx-detail-badge');
                badge.textContent = isExpense ? 'Gasto' : 'Ingreso';
                badge.className = 'tx-badge ' + kind;

                const icon = $('tx-detail-icon');
                icon.className = 'tx-icon ' + kind;
                icon.firstElementChild.className = 'fa-solid ' + (isExpense ? 'fa-arrow-up' : 'fa-arrow-down');
            }

            function fillEdit(t) {
                $('tx-edit-id').value = t.id ?? '';
                $('tx-edit-name').value = t.name;
                $('tx-edit-amount').value = t.amount.toFixed(2);
                $('tx-edit-date').value = t.date;
                $('tx-edit-desc').value = t.description || '';
                edit.querySelector('input[name="type"][value="' + t.type + '"]').checked = true;
            }

            function fillDelete(t) {
                $('tx-delete-id').value = t.id ?? '';
                $('tx-delete-name').textContent = t.name;
                $('tx-delete-amount').textContent = t.amountText + ' el ' + t.dateText;
            }

            document.querySelectorAll('.tx-item').forEach((btn) => {
                btn.addEventListener('click', () => {
                    current = JSON.parse(btn.dataset.tx);
                    fillDetail(current);
                    detail.showModal();
                });
            });

            $('tx-open-edit').addEventListener('click', () => { fillEdit(current); swap(detail, edit); });
            $('tx-open-delete').addEventListener('click', () => { fillDelete(current); swap(detail, del); });
            $('tx-edit-back').addEventListener('click', () => swap(edit, detail));
            $('tx-delete-cancel').addEventListener('click', () => swap(del, detail));

            // Cerrar con la X o al hacer clic en el fondo
            [detail, edit, del].forEach((dlg) => {
                dlg.addEventListener('click', (e) => {
                    if (e.target === dlg || e.target.closest('[data-close]')) dlg.close();
                });
            });
        })();
    </script>

<?php endif; ?>