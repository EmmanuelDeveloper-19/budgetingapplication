<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - BudgetingApp</title>
    <link rel="stylesheet" href="<?= PATH . 'build/css/custom.css?v=' . rand(0, 999999) ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
</head>

<body>

    <div class="container-login">
        <div class="card bg-white card-sm">

            <h1 class="text-heading-lg text-primary text-center">
                Iniciar Sesión
            </h1>

            <p class="text-secondary text-sm text-center">
                Bienvenido de nuevo. Ingresa tus credenciales.
            </p>

            <?php if (isset($data['error']) && $data['error']): ?>
                <div class="glass-alert text-danger text-sm font-medium">
                    <?= htmlspecialchars($data['error']) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= PATH ?>login" class="mt-10">

                <input type="hidden" name="type" value="login">

                <div class="field-group">
                    <label for="username" class="field-label text-primary font-medium">
                        Usuario
                    </label>

                    <input type="text" id="username" name="username" class="field-control"
                        placeholder="usuario@ejemplo.com" required autocomplete="username">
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

                    <div class="row flex-end" style="margin-top: 10px;">
                        <a href="" class="text-brand text-sm font-medium">
                            ¿Olvidaste tu contraseña?
                        </a>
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
                        ¿No tienes cuenta?
                        <a href="<?= PATH ?>login/register" class="text-brand font-semibold">
                            Regístrate
                        </a>
                    </span>
                </div>

            </form>
        </div>
    </div>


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

        // Enfocar automáticamente el primer input
        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('username').focus();
        });
    </script>
</body>

</html>