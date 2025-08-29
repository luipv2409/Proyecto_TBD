<?php 
// Incluimos la cabecera reutilizable
include 'includes/header.php'; 
?>

<h2>Menú Principal</h2>
<p>Seleccione una opción para comenzar a gestionar el consultorio.</p>

<nav class="main-nav">
    <ul>
        <li><a href="registrar_paciente.php">Registrar Paciente</a></li>
        <li><a href="agendar_cita.php">Agendar Cita</a></li>
        <li><a href="generar_factura.php">Generar Factura</a></li>
        <li><a href="reportes.php">Ver Reportes</a></li>
    </ul>
</nav>

<?php 
// Incluimos el pie de página reutilizable
include 'includes/footer.php'; 
?>