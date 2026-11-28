<?php
// Vista compartida por login.php y registro.php cuando ya existe una sesion iniciada.
// Requiere que config/conexion.php se haya cargado antes (usa base_url y csrf_campo).
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sesión Activa</title>
    <script src="assets/js/theme-check.js"></script>
    <style>
        * {
            box-sizing: border-box;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        }
        :root {
            --bg-overlay: #f8fafc;
            --bg-card: #ffffff;
            --text-title: #0f172a;
            --text-body: #334155;
            --border-card: #e2e8f0;
            --btn-red-bg: #9f1239;
            --btn-red-hover: #881337;
            --btn-blue-bg: #1e40af;
            --btn-blue-hover: #1e3a8a;
        }
        body.dark-mode {
            --bg-overlay: #0b1120;
            --bg-card: #1e293b;
            --text-title: #ffffff;
            --text-body: #f8fafc;
            --border-card: #334155;
            --btn-red-bg: #9f1239;
            --btn-red-hover: #881337;
            --btn-blue-bg: #1d4ed8;
            --btn-blue-hover: #1e40af;
        }
        body {
            margin: 0;
            padding: 0;
            overflow: hidden;
            background-color: var(--bg-overlay);
        }
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background-color: var(--bg-overlay);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 99999;
        }
        .modal-card-standalone {
            background-color: var(--bg-card);
            border: 1px solid var(--border-card);
            border-radius: 16px;
            padding: 35px 30px;
            text-align: center;
            max-width: 400px;
            width: 90%;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.25);
        }
        .modal-card-standalone h4 {
            margin: 0 0 15px 0;
            font-size: 20px;
            font-weight: 700;
            color: var(--text-title);
        }
        .modal-card-standalone p {
            margin: 0 0 25px 0;
            font-size: 14px;
            line-height: 1.5;
            color: var(--text-body);
            opacity: 0.95;
        }
        .modal-actions {
            display: flex;
            justify-content: center;
            gap: 12px;
            width: 100%;
        }
        .modal-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            color: #ffffff !important;
            border: none;
            cursor: pointer;
            width: 130px;
            transition: background-color 0.2s ease;
        }
        .modal-actions form {
            margin: 0;
        }
        button.modal-btn {
            font-family: inherit;
        }
        .modal-btn-red {
            background-color: var(--btn-red-bg);
        }
        .modal-btn-red:hover {
            background-color: var(--btn-red-hover);
        }

        .modal-btn-blue {
            background-color: var(--btn-blue-bg);
        }
        .modal-btn-blue:hover {
            background-color: var(--btn-blue-hover);
        }
    </style>
</head>
<body>
    <div class="modal-overlay">
        <div class="modal-card-standalone">
            <h4>Sesión Activa</h4>
            <p>
                <?= htmlspecialchars($mensaje_sesion_activa ?? 'Tienes una sesión iniciada. ¿Deseas cerrarla para continuar?', ENT_QUOTES, 'UTF-8') ?>
            </p>
            <div class="modal-actions">
                <form action="<?= base_url ?>logout.php" method="post">
                    <?= csrf_campo() ?>
                    <button type="submit" class="modal-btn modal-btn-red">Cerrar Sesión</button>
                </form>
                <a href="<?= base_url ?>index.php" class="modal-btn modal-btn-blue">Cancelar</a>
            </div>
        </div>
    </div>
</body>
</html>