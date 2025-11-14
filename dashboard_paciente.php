<?php
session_start();
setlocale(LC_TIME, 'es_ES.UTF-8');
include 'conexion.php'; 

// 2. Seguridad
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'paciente') {
    header("Location: login_paciente.html");
    exit();
}

// 3. Obtener el ID del paciente
$paciente_id = $_SESSION['usuario_id'];
$nombre_paciente = $_SESSION['usuario_nombre'];

// --- 4. CONSULTA PARA DATOS DEL PACIENTE ---
// (Esta consulta ya trae el correo, teléfono y fecha_nacimiento)
$stmt_paciente = $conexion->prepare("SELECT * FROM pacientes WHERE id = ?");
$stmt_paciente->bind_param("i", $paciente_id);
$stmt_paciente->execute();
$paciente_data = $stmt_paciente->get_result()->fetch_assoc();
$stmt_paciente->close();

$curp_paciente = $paciente_data['curp'];

// --- 5. CONSULTA PARA LA SOLICITUD DE DONACIÓN ---
$stmt_solicitud = $conexion->prepare(
    "SELECT s.fecha_cita_propuesta, s.estado, s.ciudad 
     FROM solicitudes_donacion s
     JOIN donadores d ON s.donador_id = d.id
     WHERE d.curp = ?
     ORDER BY s.fecha_solicitud DESC 
     LIMIT 1" 
);
$stmt_solicitud->bind_param("s", $curp_paciente);
$stmt_solicitud->execute();
$solicitud_data = $stmt_solicitud->get_result()->fetch_assoc();
$stmt_solicitud->close();

$conexion->close();

// --- 6. FORMATEAR LA FECHA MANUALMENTE EN ESPAÑOL ---
$fecha_formateada_es = '';
if ($solicitud_data) {
    $fecha_objeto = new DateTime($solicitud_data['fecha_cita_propuesta']);
    $dias_espanol = ["Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"];
    $meses_espanol = [
        1 => "enero", 2 => "febrero", 3 => "marzo", 4 => "abril", 5 => "mayo", 6 => "junio",
        7 => "julio", 8 => "agosto", 9 => "septiembre", 10 => "octubre", 11 => "noviembre", 12 => "diciembre"
    ];
    $dia_semana = $dias_espanol[$fecha_objeto->format('w')];
    $dia_num = $fecha_objeto->format('d');
    $mes = $meses_espanol[(int)$fecha_objeto->format('n')];
    $ano = $fecha_objeto->format('Y');
    $fecha_formateada_es = "$dia_semana, $dia_num de $mes de $ano";
}

// --- 7. (NUEVO) CALCULAR EDAD ---
$edad = 'No especificada';
if (!empty($paciente_data['fecha_nacimiento'])) {
    $fecha_nac = new DateTime($paciente_data['fecha_nacimiento']);
    $hoy = new DateTime();
    $diferencia = $hoy->diff($fecha_nac);
    $edad = $diferencia->y; // 'y' saca los años de la diferencia
}
// --- FIN DEL NUEVO CÓDIGO ---

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background-color: #f9fafb; /* gray-50 */
        }
    </style>
</head>
<body class="bg-gray-100">

    <nav class="bg-white shadow-md">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div>
                <h1 class="text-xl font-bold text-red-700">Portal del Paciente</h1>
                <p class="text-sm text-gray-500">Bienvenido, <?php echo htmlspecialchars($nombre_paciente); ?>.</p>
            </div>
            <a href="logout.php" class="px-4 py-2 text-sm font-semibold text-white bg-red-600 rounded-md hover:bg-red-700">
                Cerrar Sesión
            </a>
        </div>
    </nav>

    <div class="container mx-auto p-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="md:col-span-1 bg-white p-6 rounded-lg shadow-lg">
                <h2 class="text-2xl font-bold mb-4 text-gray-800">Mis Datos</h2>
                <div class="space-y-3">
                    <div>
                        <label class="text-xs font-semibold text-gray-500 uppercase">Nombre</label>
                        <p class="text-lg text-gray-700"><?php echo htmlspecialchars($paciente_data['nombre']); ?></p>
                    </div>
                    
                    <div>
                        <label class="text-xs font-semibold text-gray-500 uppercase">Edad</label>
                        <p class="text-lg text-gray-700"><?php echo $edad; ?> años</p>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-500 uppercase">Correo Electrónico</label>
                        <p class="text-lg text-gray-700"><?php echo htmlspecialchars($paciente_data['correo']); ?></p>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-500 uppercase">Teléfono</label>
                        <p class="text-lg text-gray-700"><?php echo htmlspecialchars($paciente_data['telefono']); ?></p>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-500 uppercase">CURP</label>
                        <p class="text-lg text-gray-700"><?php echo htmlspecialchars($paciente_data['curp']); ?></p>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-500 uppercase">Tipo de Sangre</label>
                        <p class="text-lg font-bold text-red-600"><?php echo htmlspecialchars($paciente_data['tipo_sangre'] ?? 'No especificado'); ?></p>
                    </div>
                </div>
            </div>

            <div class="md:col-span-2 bg-white p-6 rounded-lg shadow-lg">
                <h2 class="text-2xl font-bold mb-4 text-gray-800">Estado de mi Solicitud</h2>
                
                <?php if ($solicitud_data): // Si se encontró una solicitud ?>
                    
                    <div class="p-4 rounded-lg 
                        <?php 
                            if ($solicitud_data['estado'] == 'Pendiente') echo 'bg-yellow-50 border-yellow-200';
                            elseif ($solicitud_data['estado'] == 'Aprobada') echo 'bg-green-50 border-green-200';
                            elseif ($solicitud_data['estado'] == 'Rechazada') echo 'bg-red-50 border-red-200';
                            else echo 'bg-gray-50 border-gray-200';
                        ?>
                    ">
                        <h3 class="text-lg font-semibold 
                            <?php 
                                if ($solicitud_data['estado'] == 'Pendiente') echo 'text-yellow-800';
                                elseif ($solicitud_data['estado'] == 'Aprobada') echo 'text-green-800';
                                elseif ($solicitud_data['estado'] == 'Rechazada') echo 'text-red-800';
                                else echo 'text-gray-800';
                            ?>
                        ">
                            Estado: <?php echo htmlspecialchars($solicitud_data['estado']); ?>
                        </h3>
                        
                        <p class="mt-2 text-gray-700">
                            Tu cita propuesta para donar en <strong><?php echo htmlspecialchars($solicitud_data['ciudad']); ?></strong> el día:
                        </p>
                        <p class="text-2xl font-bold text-red-600 mt-2">
                            <?php echo $fecha_formateada_es; ?>
                        </p>

                        <?php if ($solicitud_data['estado'] == 'Pendiente'): ?>
                            <p class="mt-3 text-sm text-yellow-700">
                                Un médico está revisando tu historial. Recibirás una confirmación pronto.
                            </p>
                        <?php elseif ($solicitud_data['estado'] == 'Aprobada'): ?>
                             <p class="mt-3 text-sm text-green-700">
                                ¡Felicidades! Tu solicitud fue aprobada. Te esperamos en la fecha y lugar indicados.
                            </p>
                        <?php elseif ($solicitud_data['estado'] == 'Rechazada' || $solicitud_data['estado'] == 'Completada'): ?>
                             <p class="mt-3 text-sm text-gray-700">
                                Esta solicitud ya ha sido procesada.
                            </p>
                        <?php endif; ?>

                    </div>
                    
                <?php else: // Si no se encontró ninguna solicitud ?>
                    
                    <div class="p-6 bg-gray-50 rounded-lg text-center">
                        <p class="text-gray-600">No hemos encontrado ninguna solicitud de donación asociada a tu cuenta.</p>
                    </div>

                <?php endif; ?>
                
            </div>

        </div>
    </div>
</body>
</html>