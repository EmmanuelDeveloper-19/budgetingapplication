<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Prestamos App</title>
    <link href="<?= PATH . 'build/css/custom.css?v=' . rand(0, 999999) ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="container-login">
        <div class="card card-sm">

            <h1 class="text-title text-center">Registro de usuario</h1>
            <p class="text-secondary text-sm text-center">
                Completa los campos del formulario
            </p>

            <?php if (isset($data['error']) && $data['error']): ?>
                <div class="glass-alert text-danger text-sm font-medium">
                    <?= htmlspecialchars($data['error']) ?>
                </div>
            <?php endif; ?>


            <form method="POST" action="<?= PATH . 'login/register' ?>" id="registerForm" class="mt-10">
                <input type="hidden" name="type" value="register">

                <div class="field-group">
                    <label for="name" class="field-label">Nombre:</label>
                    <input type="text" id="name" name="name" class="field-control" placeholder="Ingresa tu nombre"
                        required autocomplete="given-name">
                </div>

                <div class="field-group">
                    <label for="last_name" class="field-label">Apellido:</label>
                    <input type="text" id="last_name" name="last_name" class="field-control"
                        placeholder="Ingresa tu apellido" required autocomplete="family-name">
                </div>

                <div class="field-group">
                    <label for="username" class="field-label">Usuario / Correo:</label>
                    <input type="text" id="username" name="username" class="field-control"
                        placeholder="Ingresa tu usuario o email" required minlength="3" autocomplete="username">
                </div>

                <div class="field-group">
                    <label for="password" class="field-label text-primary font-medium">
                        Contraseña
                    </label>

                    <div class="field-control-wrap">
                        <input type="password" id="password" name="password" class="field-control"
                            placeholder="Introduce tu contraseña" required autocomplete="current-password">

                        <button type="button" class="field-icon-btn" onclick="togglePassword()">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                <div class="field-group">
                    <button type="submit" class="btn btn-primary w100">
                        <span class="text-white font-semibold">
                            Ingresar
                        </span>
                    </button>
                </div>

                <div class="link-row">
                    <span class="text-secondary text-sm">
                        ¿Ya tienes cuenta?
                        <a href="<?= PATH ?>login" class="text-brand font-semibold">
                            Inicia sesión
                        </a>
                    </span>
                </div>
            </form>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const icon = document.querySelector('.toggle-password i');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.className = 'fas fa-eye-slash';
            } else {
                passwordInput.type = 'password';
                icon.className = 'fas fa-eye';
            }
        }

        // Enfocar automáticamente el primer input (Nombre)
        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('name').focus();
        });
    </script>
</body>

</html>