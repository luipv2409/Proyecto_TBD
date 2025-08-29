<?php
// Incluir la conexión a la base de datos
require_once 'includes/db_connection.php';

$error_message = '';
$success_message = '';

// Lógica para procesar el formulario cuando se envía
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_cita = $_POST['id_cita'];

    if (empty($id_cita)) {
        $error_message = "Debe seleccionar una cita para generar la factura.";
    } else {
        try {
            // Llamar al procedimiento almacenado para generar la factura
            $stmt = $pdo->prepare("CALL sp_factura_generar(?)");
            $stmt->execute([$id_cita]);
            
            $success_message = "Factura generada exitosamente para la cita seleccionada.";

        } catch (PDOException $e) {
            $error_message = "Error al generar la factura: " . $e->getMessage();
        }
    }
}

// Consulta para obtener las citas "atendidas" que aún no tienen una factura
try {
    $sql = "SELECT 
                c.id_cita, 
                c.fecha_cita,
                p.nombre AS nombre_paciente, 
                p.apellido AS apellido_paciente, 
                m.nombre AS nombre_medico,
                m.apellido AS apellido_medico
            FROM cita c
            JOIN paciente p ON c.id_paciente = p.id_paciente
            JOIN medico m ON c.id_medico = m.id_medico
            LEFT JOIN factura f ON c.id_cita = f.id_cita
            WHERE c.estado = 'atendida' AND f.id_factura IS NULL
            ORDER BY c.fecha_cita DESC";
    
    $citas_facturables = $pdo->query($sql)->fetchAll();

} catch (PDOException $e) {
    $error_message = "Error al cargar las citas facturables: " . $e->getMessage();
    $citas_facturables = [];
}
?>

<?php include 'includes/header.php'; ?>

<h2>Generar Factura de Cita</h2>
<p>Seleccione una cita completada para generar su correspondiente factura.</p>

<?php if (!empty($success_message)): ?>
    <div class="message success"><?php echo $success_message; ?></div>
<?php endif; ?>
<?php if (!empty($error_message)): ?>
    <div class="message error"><?php echo $error_message; ?></div>
<?php endif; ?>

<form action="generar_factura.php" method="POST" class="data-form">
    <div class="form-group">
        <label for="id_cita">Cita para Facturar:</label>
        <select id="id_cita" name="id_cita" required>
            <option value="">-- Seleccione una cita --</option>
            <?php if (count($citas_facturables) > 0): ?>
                <?php foreach ($citas_facturables as $cita): ?>
                    <option value="<?php echo htmlspecialchars($cita['id_cita']); ?>">
                        <?php echo htmlspecialchars($cita['fecha_cita'] . " - " . $cita['nombre_paciente'] . " " . $cita['apellido_paciente'] . " (Dr. " . $cita['apellido_medico'] . ")"); ?>
                    </option>
                <?php endforeach; ?>
            <?php else: ?>
                <option value="" disabled>No hay citas pendientes de facturación</option>
            <?php endif; ?>
        </select>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn">Generar Factura</button>
        <a href="index.php" class="btn-secondary">Volver al Menú</a>
    </div>
</form>

<?php include 'includes/footer.php'; ?>