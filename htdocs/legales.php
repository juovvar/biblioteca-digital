<?php
require_once 'config/conexion.php';
require_once 'config/parameters.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Legales</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="shortcut icon" href="assets/images/logo.webp">
    <style>
            .container-legales {
                width: 90%;
                max-width: 900px;
                min-height: 520px;
                margin: 40px auto;
                padding: 30px;
                background: transparent !important;
                border: none !important;
                box-shadow: none !important;
                box-sizing: border-box;
                display: flex;
                flex-direction: column;
            }
            .nav-tabs {
                display: flex;
                flex-direction: row;
                flex-wrap: nowrap;
                justify-content: space-between;
                gap: 8px;
                border-bottom: 2px solid #e2e8f0;
                margin-bottom: 12px !important;
                width: 100%;
            }
            .tab-btn {
                flex: 1;
                white-space: nowrap;
                padding: 10px 12px;
                border: none;
                background: none;
                font-size: clamp(10px, 1.8vw, 14px);
                font-weight: 600;
                color: #64748b;
                cursor: pointer;
                border-bottom: 3px solid transparent;
                margin-bottom: -2px;
                text-align: center;
                transition: all 0.2s ease;
            }
            .tab-btn.active {
                color: #004884;
                border-bottom-color: #004884;
            }
            .tab-content {
                display: none;
                line-height: 1.6;
                color: #334155;
                width: 100% !important;
                max-width: 100% !important;
                text-align: left !important;
                margin-top: -15px !important;
                box-sizing: border-box !important;
                overflow-wrap: break-word;
                word-break: break-word;
            }
            .tab-content.active {
                display: block;
            }
            .tab-content h2 {
                color: #0f172a;
                font-size: 18px;
                margin-top: 0 !important;
                padding-top: 0 !important;
                margin-bottom: 8px;
            }
            @media (max-width: 768px) {
                .container-legales {
                    width: 95% !important;
                    padding: 15px 15px 30px 15px !important;
                    overflow: hidden;
                }
                .tab-content h2 {
                    font-size: clamp(0.95rem, 3.2vw, 1.1rem) !important;
                    white-space: nowrap !important;
                    overflow: hidden;
                    text-overflow: ellipsis;
                }
		  }
          .tab-content p, 
                .tab-content div {
                    font-size: 14px !important;
          		}        
            body.dark-mode .nav-tabs {
                border-bottom-color: #334155;
            }

            body.dark-mode .tab-btn {
                color: #ffffff !important;
            }

            body.dark-mode .tab-btn.active {
                color: #38bdf8 !important;
                border-bottom-color: #38bdf8 !important;
            }

            body.dark-mode .tab-content,
            body.dark-mode .tab-content p,
            body.dark-mode .tab-content li {
                color: #cbd5e1 !important;
            }

            body.dark-mode .tab-content h2,
            body.dark-mode .tab-content strong {
                color: #ffffff !important;
            }
    </style>
</head>
<body>
<?php
    if (isset($_SESSION['id_usuario'])) {
        require_once 'views/header.php';
    } else {
        require_once 'views/header_publico.php';
    }
?>
<main class="container-legales">
    <div class="nav-tabs">
        <button class="tab-btn active" data-tab="terminos">Términos de Uso</button>
        <button class="tab-btn" data-tab="privacidad">Privacidad</button>
        <button class="tab-btn" data-tab="soporte">Soporte Técnico</button>
    </div>
    <!-- Terminos -->
    <section id="terminos" class="tab-content active">
        <h2>Términos y Condiciones de Uso</h2>
        <p>Al acceder y utilizar este sistema, aceptas cumplir con los siguientes términos:</p>
        <ul>
            <li>• Tu como usuario eres responsable de mantener la confidencialidad de tu contraseña y datos de acceso.</li>
            <li>• El contenido del catálogo se puede descargar sin problema alguno (son libros de prueba).</li>            
        </ul>
    </section>
    <!-- Privacidad -->
    <section id="privacidad" class="tab-content">
        <h2>Política de Privacidad y Tratamiento de Datos</h2>
        <p>Nos tomamos en serio la privacidad de tus datos personales:</p>
        <ul>
            <li><strong>Recolección:</strong> Únicamente almacenamos tu nombre de usuario, correo electrónico y contraseña.</li>
            <li><strong>Uso de datos:</strong> Tu información no será compartida con terceros y solo se utiliza para la autenticación en el sistema.</li>
            <li><strong>Cancelación:</strong> Puedes solicitar la eliminación de tu cuenta en cualquier momento desde cuenta.</li>
        </ul>
    </section>
    <!-- Soporte -->
    <section id="soporte" class="tab-content">
        <h2>Centro de Soporte Técnico</h2>
        <p>¿Tienes problemas con tu cuenta o necesitas reportar un error?</p>
        <p>Puedes ponerte en contacto conmigo a través de:</p>
        <ul>
            <li><strong>Correo de contacto:</strong> juovvar@gmail.com</li>
        </ul>
    </section>
</main>
<?php include 'views/footer.php'; ?>
<script src="assets/js/legales.js"></script>
</body>
</html>