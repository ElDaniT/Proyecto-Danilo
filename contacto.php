<?php
// Incluir conexión a la base de datos
include 'include/db.php';

// Variables para el mensaje de respuesta
$mensaje = '';
$tipo_mensaje = '';

// Procesar formulario solo si fue enviado por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Obtener y sanitizar datos del formulario
    $nombre  = trim(mysqli_real_escape_string($conexion, $_POST['nombre']));
    $correo  = trim(mysqli_real_escape_string($conexion, $_POST['correo']));
    $msg     = trim(mysqli_real_escape_string($conexion, $_POST['mensaje']));

    // Validación en servidor: campos vacíos
    if (empty($nombre) || empty($correo) || empty($msg)) {
        $mensaje = 'Por favor completa todos los campos.';
        $tipo_mensaje = 'error';

    // Validación en servidor: formato de correo
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensaje = 'El correo electrónico no es válido.';
        $tipo_mensaje = 'error';

    } else {
        // Insertar mensaje en la base de datos
        $query = "INSERT INTO contactos (nombre, correo, mensaje) 
                  VALUES ('$nombre', '$correo', '$msg')";

        if (mysqli_query($conexion, $query)) {
            $mensaje = '¡Mensaje enviado! Pronto me pondré en contacto contigo.';
            $tipo_mensaje = 'exito';
        } else {
            $mensaje = 'Hubo un error al enviar. Inténtalo de nuevo.';
            $tipo_mensaje = 'error';
        }
    }
}

$page_title = "Danilo Tonato | Contacto";
include 'include/header.php';
?>

    <!-- ===== SECCIÓN CONTACTO ===== -->
    <section class="contacto-section">
        <div class="contacto-wrapper">

            <!-- Columna izquierda: información personal -->
            <div class="contacto-info glass">
                <h2>Hablemos</h2>
                <p>
                    ¿Tienes alguna pregunta sobre equipos de montaña, 
                    tours guiados o simplemente quieres conectar? 
                    Escríbeme y te respondo pronto.
                </p>

                <div class="info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Quito, Ecuador</span>
                </div>
                <div class="info-item">
                    <i class="fas fa-briefcase"></i>
                    <span>CNT — Corporación Nacional de Telecomunicaciones</span>
                </div>
                <div class="info-item">
                    <i class="fas fa-graduation-cap"></i>
                    <span>Ingeniería en TI — 6to Semestre</span>
                </div>
                <div class="info-item">
                    <i class="fas fa-mountain"></i>
                    <span>Montañista — Rucu, Iliniza Norte, Sincholagua</span>
                </div>
            </div>

            <!-- Columna derecha: formulario de contacto -->
            <div class="contacto-form glass">
                <h3>Envíame un mensaje</h3>

                <?php if (!empty($mensaje)): ?>
                <div class="alerta <?= $tipo_mensaje ?>">
                    <i class="fas <?= $tipo_mensaje === 'exito' ? 'fa-check-circle' : 'fa-exclamation-circle' ?>"></i>
                    <?= $mensaje ?>
                </div>
                <?php endif; ?>

                <!-- Formulario con validación HTML5 en cliente -->
                <form method="POST" action="contacto.php">

                    <div class="form-group">
                        <label for="nombre">Nombre completo</label>
                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            placeholder="Tu nombre completo"
                            required
                            minlength="3"
                            maxlength="100"
                            value="<?= isset($_POST['nombre']) && $tipo_mensaje === 'error' ? htmlspecialchars($_POST['nombre']) : '' ?>">
                    </div>

                    <div class="form-group">
                        <label for="correo">Correo electrónico</label>
                        <input
                            type="email"
                            id="correo"
                            name="correo"
                            placeholder="tucorreo@ejemplo.com"
                            required
                            value="<?= isset($_POST['correo']) && $tipo_mensaje === 'error' ? htmlspecialchars($_POST['correo']) : '' ?>">
                    </div>

                    <div class="form-group">
                        <label for="mensaje">Mensaje</label>
                        <textarea
                            id="mensaje"
                            name="mensaje"
                            placeholder="Escribe tu mensaje aquí..."
                            required
                            minlength="10"
                            maxlength="1000"
                        ><?= isset($_POST['mensaje']) && $tipo_mensaje === 'error' ? htmlspecialchars($_POST['mensaje']) : '' ?></textarea>
                    </div>

                    <button type="submit" class="btn-enviar">
                        Enviar mensaje
                    </button>

                </form>
            </div>

        </div>
    </section>

<?php
// Cerrar conexión y cargar footer
mysqli_close($conexion);
include 'include/footer.php';
?>