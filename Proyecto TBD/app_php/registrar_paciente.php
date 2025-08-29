<?php
// Lógica para procesar el formulario cuando se envía
$error_message = '';
$success_message = '';

// Verificar si el formulario ha sido enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Incluir el archivo de conexión
    require_once 'includes/db_connection.php';

    // 2. Recoger y sanear los datos del formulario
    $nombre = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $telefono = trim($_POST['telefono']);
    $direccion = trim($_POST['direccion']);
    $email = trim($_POST['email']);

    // 3. Validar los datos (ejemplo básico)
    if (empty($nombre) || empty($apellido) || empty($fecha_nacimiento)) {
        $error_message = "Los campos Nombre, Apellido y Fecha de Nacimiento son obligatorios.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) && !empty($email)) {
        $error_message = "El formato del correo electrónico no es válido.";
    } else {
        // 4. Si los datos son válidos, llamar al procedimiento almacenado
        try {
            $sql = "CALL sp_paciente_crud('create', NULL, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            
            // Ejecutar el procedimiento con los datos del formulario
            $stmt->execute([$nombre, $apellido, $fecha_nacimiento, $telefono, $direccion, $email]);
            
            $success_message = "¡Paciente registrado exitosamente!";

        } catch (PDOException $e) {
            // Manejar errores, por ejemplo, un email duplicado
            if ($e->getCode() == '23000') { // Código de error para violación de integridad (como UNIQUE)
                $error_message = "Error: El correo electrónico ya está registrado. Por favor, utilice otro.";
            } else {
                $error_message = "Error al registrar el paciente: " . $e->getMessage();
            }
        }
    }
}
?>

<?php 
// Incluimos la cabecera de la página
include 'includes/header.php'; 
?>

<h2>Registrar Nuevo Paciente</h2>
<p>Complete el siguiente formulario para añadir un nuevo paciente al sistema.</p>

<?php if (!empty($success_message)): ?>
    <div class="message success"><?php echo $success_message; ?></div>
<?php endif; ?>
<?php if (!empty($error_message)): ?>
    <div class="message error"><?php echo $error_message; ?></div>
<?php endif; ?>


<form action="registrar_paciente.php" method="POST" class="data-form">
    <div class="form-group">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" required>
    </div>
    <div class="form-group">
        <label for="apellido">Apellido:</label>
        <input type="text" id="apellido" name="apellido" required>
    </div>
    <div class="form-group">
        <label for="fecha_nacimiento">Fecha de Nacimiento:</label>
        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required>
    </div>
    <div class="form-group">
        <label for="telefono">Teléfono:</label>
        <input type="tel" id="telefono" name="telefono">
    </div>
    <div class="form-group">
        <label for="direccion">Dirección:</label>
        <input type="text" id="direccion" name="direccion">
    </div>
    <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email">
    </div>
    <div class="form-actions">
        <button type="submit" class="btn">Registrar Paciente</button>
        <a href="index.php" class="btn-secondary">Volver al Menú</a>
    </div>
</form>

<?php 
// Incluimos el pie de página
include 'includes/footer.php'; 
?>