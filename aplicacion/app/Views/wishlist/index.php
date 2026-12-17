<?php
/*
 * LISTA DE DESEOS + COCHINITO DE AHORRO
 *
 * Datos que espera la vista en $data:
 *
 *  $data['wishes'] = [
 *      ['id' => 1, 'name' => 'Laptop', 'cost' => 18500.00, 'saved' => 6200.00],
 *  ];
 *  $data['monthly_saving'] = 500;   // opcional: ahorro mensual sugerido por defecto
 *
 * Formularios (POST):
 *  /wishlist/add      -> name, cost
 *  /wishlist/deposit  -> id, amount
 *
 * Si no existe $data['wishes'], se muestran datos de ejemplo.
 */

$money = fn(float $n): string => '$' . number_format($n, 2);
$moneyShort = fn(float $n): string => '$' . number_format($n, 0);

$wishes = $data['wishes'] ?? null;
if ($wishes === null) {
    $wishes = [
        ['id' => 1, 'name' => 'Laptop para la escuela', 'cost' => 18500.00, 'saved' => 6200.00],
        ['id' => 2, 'name' => 'Viaje a Oaxaca',         'cost' => 9000.00,  'saved' => 4500.00],
        ['id' => 3, 'name' => 'Audífonos inalámbricos', 'cost' => 2800.00,  'saved' => 2800.00],
        ['id' => 4, 'name' => 'Bicicleta de montaña',   'cost' => 7200.00,  'saved' => 800.00],
    ];
}
$monthlyDefault = (int) ($data['monthly_saving'] ?? 500);

// Primero los pendientes más cercanos a completarse, al final los ya logrados
foreach ($wishes as &$w) {
    $w['remaining'] = max(0, $w['cost'] - $w['saved']);
    $w['pct'] = $w['cost'] > 0 ? min(100, (int) floor($w['saved'] / $w['cost'] * 100)) : 0;
    $w['done'] = $w['remaining'] <= 0;
}
unset($w);
usort($wishes, fn($a, $b) => [$a['done'], $a['remaining']] <=> [$b['done'], $b['remaining']]);

$totalCost = array_sum(array_column($wishes, 'cost'));
$totalSaved = array_sum(array_column($wishes, 'saved'));
$totalRemaining = max(0, $totalCost - $totalSaved);
$totalPct = $totalCost > 0 ? (int) floor($totalSaved / $totalCost * 100) : 0;
$pending = array_values(array_filter($wishes, fn($w) => !$w['done']));
$doneCount = count($wishes) - count($pending);

$jsData = array_map(fn($w) => [
    'id' => $w['id'], 'name' => $w['name'], 'cost' => (float) $w['cost'], 'saved' => (float) $w['saved'],
], $wishes);
?>

<div class="wl-page">

    <!-- ========== ENCABEZADO ========== -->
    <header class="wl-header">
        <div>
            <h1 class="wl-heading">Lista de deseos</h1>
            <p class="wl-lead">Anota lo que quieres, abona a tu cochinito y mira cuándo lo lograrás.</p>
        </div>
    </header>

    <!-- ========== RESUMEN ========== -->
    <section class="wl-summary" aria-label="Resumen del cochinito">
        <article class="wl-piggy">
            <span class="wl-piggy-icon" aria-hidden="true"><i class="fa-solid fa-piggy-bank"></i></span>
            <div class="wl-piggy-body">
                <span class="wl-piggy-label">En tu cochinito</span>
                <strong class="wl-piggy-amount"><?= $money((float) $totalSaved); ?></strong>
                <div class="wl-piggy-track" role="progressbar" aria-valuenow="<?= $totalPct; ?>" aria-valuemin="0"
                    aria-valuemax="100" aria-label="Avance total">
                    <span style="width: <?= $totalPct; ?>%"></span>
                </div>
                <small><?= $totalPct; ?>% de lo que cuestan todos tus deseos</small>
            </div>
        </article>

        <article class="wl-stat">
            <span class="wl-stat-label">Te falta ahorrar</span>
            <strong class="wl-stat-value"><?= $money((float) $totalRemaining); ?></strong>
            <small>Para completar toda la lista</small>
        </article>

        <article class="wl-stat">
            <span class="wl-stat-label">Metas logradas</span>
            <strong class="wl-stat-value"><?= $doneCount; ?> de <?= count($wishes); ?></strong>
            <small><?= $doneCount === 1 ? 'Ya puedes comprarla' : 'Listas para comprar'; ?></small>
        </article>
    </section>

    <!-- ========== AGREGAR DESEO ========== -->
    <section class="wl-card" aria-labelledby="wl-add-title">
        <h2 id="wl-add-title" class="wl-title">Agregar un deseo</h2>

        <form class="wl-add" method="post" action="/wishlist/add">
            <?php /* Agrega aquí tu token CSRF: <input type="hidden" name="csrf" value="..."> */ ?>
            <div class="wl-field wl-field--grow">
                <label for="wl-name">¿Qué quieres?</label>
                <input class="field-control" type="text" id="wl-name" name="name" maxlength="80"
                    placeholder="Ej. Cámara, tenis, curso de inglés" required>
            </div>

            <div class="wl-field">
                <label for="wl-cost">¿Cuánto cuesta?</label>
                <div class="field-control-wrap--amount">
                    <span class="field-prefix">$</span>
                    <input class="field-control field-control--amount" type="number" id="wl-cost" name="cost"
                        min="1" step="0.01" placeholder="0.00" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary wl-add-btn">
                <i class="fa-solid fa-plus"></i> Agregar
            </button>
        </form>
    </section>

    <!-- ========== MIS DESEOS ========== -->
    <section aria-labelledby="wl-list-title">
        <div class="wl-section-head">
            <h2 id="wl-list-title" class="wl-title">Mis deseos</h2>
            <span class="wl-count"><?= count($wishes); ?></span>
        </div>

        <?php if (empty($wishes)): ?>
            <div class="wl-empty">
                <i class="fa-solid fa-gift"></i>
                <strong>Tu lista está vacía</strong>
                <span>Agrega lo primero que quieras comprarte y empieza a ahorrar.</span>
            </div>
        <?php else: ?>
            <div class="wl-grid">
                <?php foreach ($wishes as $w): ?>
                    <article class="wl-item <?= $w['done'] ? 'is-done' : ''; ?>">
                        <header class="wl-item-head">
                            <span class="wl-item-icon" aria-hidden="true">
                                <i class="fa-solid <?= $w['done'] ? 'fa-circle-check' : 'fa-gift'; ?>"></i>
                            </span>
                            <div class="wl-item-title">
                                <h3><?= htmlspecialchars($w['name']); ?></h3>
                                <span>Cuesta <?= $money((float) $w['cost']); ?></span>
                            </div>
                            <?php if ($w['done']): ?>
                                <span class="badge-pill success">Lista para comprar</span>
                            <?php else: ?>
                                <span class="wl-pct"><?= $w['pct']; ?>%</span>
                            <?php endif; ?>
                        </header>

                        <div class="wl-saved">
                            <strong><?= $money((float) $w['saved']); ?></strong>
                            <span>ahorrados</span>
                        </div>

                        <div class="wl-bar <?= $w['done'] ? 'is-done' : ''; ?>" role="progressbar"
                            aria-valuenow="<?= $w['pct']; ?>" aria-valuemin="0" aria-valuemax="100"
                            aria-label="Avance de <?= htmlspecialchars($w['name']); ?>">
                            <span style="width: <?= $w['pct']; ?>%"></span>
                        </div>

                        <?php if (!$w['done']): ?>
                            <p class="wl-left">Te faltan <strong><?= $money((float) $w['remaining']); ?></strong></p>
                            <p class="wl-eta" data-eta="card" data-remaining="<?= $w['remaining']; ?>"></p>

                            <button type="button" class="btn btn-primary wl-deposit-btn"
                                data-id="<?= (int) $w['id']; ?>">
                                <i class="fa-solid fa-piggy-bank"></i> Abonar al cochinito
                            </button>
                        <?php else: ?>
                            <p class="wl-left">¡Lo lograste! Ya tienes todo el dinero.</p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- ========== RECOMENDACIONES ========== -->
    <?php if (!empty($pending)): ?>
        <section class="wl-card" aria-labelledby="wl-rec-title">
            <div class="wl-section-head">
                <div>
                    <h2 id="wl-rec-title" class="wl-title">Recomendaciones para ahorrar</h2>
                    <p class="wl-sub">Dinos cuánto puedes guardar al mes y te decimos cuándo llegas a cada meta.</p>
                </div>
            </div>

            <div class="wl-monthly">
                <label for="wl-monthly">Puedo ahorrar al mes</label>
                <div class="field-control-wrap--amount wl-monthly-input">
                    <span class="field-prefix">$</span>
                    <input class="field-control field-control--amount" type="number" id="wl-monthly" min="1"
                        step="50" value="<?= $monthlyDefault; ?>">
                </div>
                <div class="wl-chips" id="wl-monthly-chips">
                    <?php foreach ([300, 500, 1000, 2000] as $v): ?>
                        <button type="button" class="wl-chip" data-set="<?= $v; ?>"><?= $moneyShort($v); ?></button>
                    <?php endforeach; ?>
                </div>
            </div>

            <p class="wl-insight" id="wl-all">
                <i class="fa-solid fa-lightbulb" aria-hidden="true"></i>
                <span id="wl-all-text"></span>
            </p>

            <ul class="wl-rec-list">
                <?php foreach ($pending as $w): ?>
                    <li class="wl-rec">
                        <div class="wl-rec-main">
                            <strong><?= htmlspecialchars($w['name']); ?></strong>
                            <span class="wl-rec-left">Faltan <?= $money((float) $w['remaining']); ?></span>
                            <p class="wl-rec-eta" data-eta="rec" data-remaining="<?= $w['remaining']; ?>"
                                data-name="<?= htmlspecialchars($w['name']); ?>"></p>
                        </div>

                        <div class="wl-plans" aria-label="Planes para <?= htmlspecialchars($w['name']); ?>">
                            <?php foreach ([3, 6, 12] as $meses): ?>
                                <?php $cuota = (int) ceil($w['remaining'] / $meses); ?>
                                <button type="button" class="wl-plan" data-set="<?= $cuota; ?>"
                                    title="Usar este ahorro mensual">
                                    <span><?= $meses; ?> meses</span>
                                    <strong><?= $moneyShort($cuota); ?>/mes</strong>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>
</div>

<!-- ========== MODAL: ABONAR ========== -->
<dialog id="wl-modal" class="app-modal wl-modal" aria-labelledby="wl-modal-title">
    <form method="post" action="/wishlist/deposit">
        <?php /* Agrega aquí tu token CSRF */ ?>
        <input type="hidden" name="id" id="wl-modal-id">

        <div class="modal-header">
            <div class="wl-modal-heading">
                <span class="wl-item-icon" aria-hidden="true"><i class="fa-solid fa-piggy-bank"></i></span>
                <div>
                    <h2 id="wl-modal-title">Abonar al cochinito</h2>
                    <p id="wl-modal-name"></p>
                </div>
            </div>
            <button type="button" class="modal-close" data-close aria-label="Cerrar">&times;</button>
        </div>

        <div class="modal-body">
            <div class="wl-modal-progress">
                <div class="wl-modal-nums">
                    <span><strong id="wl-modal-saved"></strong> ahorrados</span>
                    <span id="wl-modal-cost"></span>
                </div>
                <div class="wl-bar"><span id="wl-modal-bar"></span></div>
            </div>

            <div class="field-group">
                <label for="wl-modal-amount">¿Cuánto vas a abonar?</label>
                <div class="field-control-wrap--amount">
                    <span class="field-prefix">$</span>
                    <input class="field-control field-control--amount" type="number" id="wl-modal-amount"
                        name="amount" min="0.01" step="0.01" placeholder="0.00" required>
                </div>
            </div>

            <div class="wl-chips" id="wl-modal-chips">
                <button type="button" class="wl-chip" data-add="100">+$100</button>
                <button type="button" class="wl-chip" data-add="500">+$500</button>
                <button type="button" class="wl-chip" data-add="1000">+$1,000</button>
                <button type="button" class="wl-chip" data-rest>Lo que falta</button>
            </div>

            <p class="wl-preview" id="wl-modal-preview" aria-live="polite"></p>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-close>Cancelar</button>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-piggy-bank"></i> Abonar
            </button>
        </div>
    </form>
</dialog>

<script type="application/json" id="wl-data"><?= json_encode($jsData, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP); ?></script>

<script>
    (() => {
        const $ = (id) => document.getElementById(id);
        const wishes = JSON.parse($('wl-data').textContent);
        const byId = Object.fromEntries(wishes.map((w) => [String(w.id), w]));
        const money = (n) => '$' + n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        /* ---------- Recomendaciones ---------- */

        const monthly = $('wl-monthly');

        function span(months) {
            if (months < 12) return months === 1 ? '1 mes' : months + ' meses';
            const y = Math.floor(months / 12);
            const r = months % 12;
            const ys = y === 1 ? '1 año' : y + ' años';
            return r === 0 ? ys : ys + ' y ' + (r === 1 ? '1 mes' : r + ' meses');
        }

        function when(months) {
            const d = new Date();
            d.setMonth(d.getMonth() + months);
            return d.toLocaleDateString('es-MX', { month: 'long', year: 'numeric' });
        }

        function refreshEta() {
            if (!monthly) return;
            const m = parseFloat(monthly.value) || 0;

            document.querySelectorAll('[data-eta]').forEach((el) => {
                const remaining = parseFloat(el.dataset.remaining);
                if (m <= 0) { el.textContent = 'Escribe cuánto puedes ahorrar al mes.'; return; }
                const months = Math.ceil(remaining / m);

                if (el.dataset.eta === 'card') {
                    el.textContent = 'A ' + money(m) + ' al mes: ' + span(months);
                } else {
                    el.innerHTML = 'Si ahorras <strong>' + money(m) + '</strong> al mes, podrás comprarte <strong>'
                        + el.dataset.name.replace(/</g, '&lt;') + '</strong> en <strong>' + span(months)
                        + '</strong> (' + when(months) + ').';
                }
            });

            const all = document.getElementById('wl-all-text');
            if (all) {
                const rest = wishes.reduce((s, w) => s + Math.max(0, w.cost - w.saved), 0);
                all.textContent = m > 0
                    ? 'Para completar toda tu lista con ' + money(m) + ' al mes necesitas ' + span(Math.ceil(rest / m)) + '.'
                    : '';
            }
        }

        if (monthly) {
            monthly.addEventListener('input', refreshEta);
            document.querySelectorAll('[data-set]').forEach((btn) => {
                btn.addEventListener('click', () => { monthly.value = btn.dataset.set; refreshEta(); });
            });
            refreshEta();
        }

        /* ---------- Modal de abono ---------- */

        const modal = $('wl-modal');
        const amount = $('wl-modal-amount');
        let current = null;

        function preview() {
            const add = parseFloat(amount.value) || 0;
            const out = $('wl-modal-preview');
            const rest = Math.max(0, current.cost - current.saved);

            if (add <= 0) { out.textContent = ''; out.className = 'wl-preview'; return; }

            const total = Math.min(current.cost, current.saved + add);
            const pct = Math.floor(total / current.cost * 100);

            if (current.saved + add >= current.cost) {
                out.className = 'wl-preview is-success';
                out.textContent = '¡Con este abono completas tu meta!' + (add > rest ? ' Te sobrarían ' + money(add - rest) + '.' : '');
            } else {
                out.className = 'wl-preview';
                out.textContent = 'Con este abono llevarás ' + money(total) + ' (' + pct + '%) y te faltarán ' + money(current.cost - total) + '.';
            }
        }

        document.querySelectorAll('.wl-deposit-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                current = byId[btn.dataset.id];
                const pct = Math.floor(current.saved / current.cost * 100);

                $('wl-modal-id').value = current.id;
                $('wl-modal-name').textContent = current.name;
                $('wl-modal-saved').textContent = money(current.saved);
                $('wl-modal-cost').textContent = 'de ' + money(current.cost);
                $('wl-modal-bar').style.width = pct + '%';
                amount.value = '';
                amount.max = Math.max(0.01, current.cost - current.saved);
                preview();
                modal.showModal();
                amount.focus();
            });
        });

        $('wl-modal-chips').addEventListener('click', (e) => {
            const chip = e.target.closest('button');
            if (!chip) return;
            const rest = Math.max(0, current.cost - current.saved);

            if (chip.hasAttribute('data-rest')) {
                amount.value = rest.toFixed(2);
            } else {
                const next = (parseFloat(amount.value) || 0) + parseFloat(chip.dataset.add);
                amount.value = Math.min(next, rest).toFixed(2);
            }
            preview();
        });

        amount.addEventListener('input', preview);

        modal.addEventListener('click', (e) => {
            if (e.target === modal || e.target.closest('[data-close]')) modal.close();
        });
    })();
</script>