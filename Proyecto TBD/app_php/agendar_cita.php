<?php
// Incluir la conexión a la base de datos
require_once 'includes/db_connection.php';

$error_message = '';
$success_message = '';

// Lógica para procesar el formulario cuando se envía
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recoger los datos del formulario
    $id_paciente = $_POST['id_paciente'];
    $id_medico = $_POST['id_medico'];
    $fecha_cita = $_POST['fecha_cita'];
    $hora_cita = $_POST['hora_cita'];

    // Validar que los campos no estén vacíos
    if (empty($id_paciente) || empty($id_medico) || empty($fecha_cita) || empty($hora_cita)) {
        $error_message = "Todos los campos son obligatorios.";
    } else {
        try {
            // Preparar y ejecutar el procedimiento almacenado
            $stmt = $pdo->prepare("CALL sp_cita_agendar(?, ?, ?, ?, @resultado)");
            $stmt->bindParam(1, $id_paciente, PDO::PARAM_INT);
            $stmt->bindParam(2, $id_medico, PDO::PARAM_INT);
            $stmt->bindParam(3, $fecha_cita, PDO::PARAM_STR);
            $stmt->bindParam(4, $hora_cita, PDO::PARAM_STR);
            $stmt->execute();

            // Obtener el resultado del parámetro de salida
            $sql_resultado = $pdo->query("SELECT @resultado AS resultado")->fetch(PDO::FETCH_ASSOC);
            $mensaje_bd = $sql_resultado['resultado'];

            // Comprobar si el mensaje de la BD indica éxito o error
            if (strpos($mensaje_bd, 'exitosamente') !== false) {
                $success_message = $mensaje_bd;
            } else {
                $error_message = $mensaje_bd;
            }

        } catch (PDOException $e) {
            $error_message = "Error al agendar la cita: " . $e->getMessage();
        }
    }
}


// Consultas para obtener la lista de pacientes y médicos para los menús desplegables
try {
    $pacientes = $pdo->query("SELECT id_paciente, CONCAT(nombre, ' ', apellido) AS nombre_completo FROM paciente ORDER BY nombre_completo ASC")->fetchAll();
    $medicos = $pdo->query("SELECT id_medico, CONCAT(nombre, ' ', apellido) AS nombre_completo FROM medico ORDER BY nombre_completo ASC")->fetchAll();
} catch (PDOException $e) {
    // Manejar el error si no se pueden cargar los datos
    $error_message = "No se pudieron cargar los datos de pacientes o médicos: " . $e->getMessage();
    $pacientes = [];
    $medicos = [];
}

?>

<?php include 'includes/header.php'; ?>

<h2>Agendar Nueva Cita</h2>
<p>Seleccione el paciente, el médico y la fecha/hora deseada para la cita.</p>

<?php if (!empty($success_message)): ?>
    <div class="message success"><?php echo $success_message; ?></div>
<?php endif; ?>
<?php if (!empty($error_message)): ?>
    <div class="message error"><?php echo $error_message; ?></div>
<?php endif; ?>

<form action="agendar_cita.php" method="POST" class="data-form">
    <div class="form-group">
        <label for="id_paciente">Paciente:</label>
        <select id="id_paciente" name="id_paciente" required>
            <option value="">-- Seleccione un paciente --</option>
            <?php foreach ($pacientes as $paciente): ?>
                <option value="<?php echo htmlspecialchars($paciente['id_paciente']); ?>">
                    <?php echo htmlspecialchars($paciente['nombre_completo']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="id_medico">Médico:</label>
        <select id="id_medico" name="id_medico" required>
            <option value="">-- Seleccione un médico --</option>
            <?php foreach ($medicos as $medico): ?>
                <option value="<?php echo htmlspecialchars($medico['id_medico']); ?>">
                    <?php echo htmlspecialchars($medico['nombre_completo']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="fecha_cita">Fecha de la Cita:</label>
        <input type="date" id="fecha_cita" name="fecha_cita" required min="<?php echo date('Y-m-d'); ?>">
    </div>

    <div class="form-group">
        <label for="hora_cita">Hora de la Cita:</label>
        <input type="time" id="hora_cita" name="hora_cita" required>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn">Agendar Cita</button>
        <a href="index.php" class="btn-secondary">Volver al Menú</a>
    </div>
</form>

<?php include 'includes/footer.php'; ?>