<div class="content profile-page">

    <!-- ENCABEZADO -->
    <div class="profile-header">
        <div>
            <span class="profile-eyebrow">CONFIGURACIÓN DE CUENTA</span>
            <h1 class="text-heading">Mi perfil</h1>
            <p class="profile-description">
                Administra tu información personal y tus métodos financieros.
            </p>
        </div>

        <div class="profile-avatar">
            <i class="fa-solid fa-user"></i>
        </div>
    </div>

    <?php require_once INCLUDES . "alerts.php"; ?>

    <div class="profile-layout">

        <div class="profile-main">

            <!-- INFORMACIÓN PERSONAL -->
            <section class="card profile-card">

                <div class="profile-section-heading">
                    <div class="profile-icon">
                        <i class="fa-solid fa-user-pen"></i>
                    </div>

                    <div>
                        <h2>Información personal</h2>
                        <p>Actualiza los datos de tu cuenta.</p>
                    </div>
                </div>

                <form method="POST"
                    action="<?= PATH . 'userprofilecontroller/updateUserInfo/' . $data['user']['id']; ?>">

                    <input type="hidden" name="id" value="<?= $data['user']['id'] ?>">

                    <div class="profile-fields">

                        <div class="field-group profile-field-full">
                            <label for="username" class="field-label">
                                Correo electrónico
                            </label>

                            <input type="text" class="field-control" name="username" id="username"
                                value="<?= $data['user']['username'] ?>" readonly>
                        </div>

                        <div class="field-group">
                            <label for="name" class="field-label">
                                Nombre
                            </label>

                            <input type="text" class="field-control" name="name" id="name"
                                value="<?= $data['user']['name'] ?>">
                        </div>

                        <div class="field-group">
                            <label for="last_name" class="field-label">
                                Apellidos
                            </label>

                            <input type="text" class="field-control" name="last_name" id="last_name"
                                value="<?= $data['user']['last_name'] ?>">
                        </div>

                        <div class="field-group profile-field-full">
                            <label for="balance" class="field-label">
                                Balance inicial
                            </label>

                            <div class="field-control-wrap field-control-wrap--amount">
                                <span class="field-prefix">$</span>

                                <input type="number" step="0.01" class="field-control field-control--amount"
                                    name="balance" id="balance" value="<?= $data['user']['balance'] ?? 0.00 ?>">
                            </div>

                            <small class="profile-help">
                                Configura el balance inicial de tu cuenta.
                            </small>
                        </div>

                    </div>

                    <div class="profile-form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-floppy-disk"></i>
                            Guardar cambios
                        </button>
                    </div>

                </form>
            </section>

            <!-- TARJETAS DE CRÉDITO -->
            <section class="card profile-card">

                <div class="profile-section-heading">
                    <div class="profile-icon">
                        <i class="fa-solid fa-credit-card"></i>
                    </div>

                    <div>
                        <h2>Tarjetas de crédito</h2>
                        <p>Administra tus líneas de crédito.</p>
                    </div>
                </div>

                <div class="profile-card-list">

                    <?php if (empty($data['creditCardData'])): ?>

                        <div class="profile-empty">
                            <i class="fa-regular fa-credit-card"></i>
                            <strong>No tienes tarjetas de crédito</strong>
                            <span>Agrega una tarjeta para comenzar a administrarla.</span>
                        </div>

                    <?php else: ?>

                        <?php foreach ($data['creditCardData'] as $d): ?>

                            <div class="profile-bank-item">
                                <div class="profile-bank-icon">
                                    <img class="img-icon" src="<?= PATH . 'assets/' . $d['bank'] . '.png'; ?>" alt="">
                                </div>

                                <div class="profile-bank-info">
                                    <strong><?= $d['bank']; ?></strong>
                                    <span>Tarjeta de crédito</span>
                                </div>

                                <i class="fa-solid fa-chevron-right profile-bank-arrow"></i>
                            </div>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </div>

                <a class="btn btn-outline-brand" href="<?= PATH . 'creditCardController/nuevo'; ?>">
                    <i class="fa-solid fa-plus"></i>
                    Agregar tarjeta
                </a>

            </section>

            <!-- TARJETAS DE DÉBITO -->
            <section class="card profile-card">

                <div class="profile-section-heading">
                    <div class="profile-icon profile-icon-secondary">
                        <i class="fa-solid fa-wallet"></i>
                    </div>

                    <div>
                        <h2>Tarjetas de débito</h2>
                        <p>Administra tus cuentas bancarias.</p>
                    </div>
                </div>

                <div class="profile-card-list">

                    <?php if (empty($data['debitData'])): ?>

                        <div class="profile-empty">
                            <i class="fa-solid fa-wallet"></i>
                            <strong>No tienes tarjetas de débito</strong>
                            <span>Agrega una cuenta bancaria para comenzar.</span>
                        </div>

                    <?php else: ?>

                        <?php foreach ($data['debitData'] as $d): ?>

                            <div class="profile-bank-item">
                                <div class="profile-bank-icon">
                                    <img class="img-icon" src="<?= PATH . 'assets/' . $d['bank'] . '.png'; ?>" alt="">
                                </div>

                                <div class="profile-bank-info">
                                    <strong><?= $d['bank']; ?></strong>
                                    <span>Tarjeta de débito</span>
                                </div>

                                <i class="fa-solid fa-chevron-right profile-bank-arrow"></i>
                            </div>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </div>

                <a class="btn btn-outline-brand" href="<?= PATH . 'debitCardController/nuevo'; ?>">
                    <i class="fa-solid fa-plus"></i>
                    Agregar tarjeta
                </a>

            </section>

            <!-- SEGURIDAD -->
            <section class="profile-logout-card">

                <div>
                    <strong>¿Quieres cerrar tu sesión?</strong>
                    <p>Finaliza tu sesión de forma segura.</p>
                </div>

                <a href="<?= PATH ?>login/logout" class="btn btn-danger">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Cerrar sesión
                </a>

            </section>

        </div>

    </div>
</div>