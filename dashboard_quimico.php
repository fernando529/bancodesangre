<?php
session_start();
include 'conexion.php';

// Seguridad: solo para usuarios tipo "quimico"
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'quimico') {
    header("Location: login_quimico.html");
    exit();
}

$nombre_quimico = $_SESSION['usuario_nombre'];
$ciudad_quimico = $_SESSION['usuario_ciudad'];

// Consulta de muestras pendientes de análisis
$query_pendientes = $conexion->prepare("
    SELECT m.id, d.nombre AS donador, d.tipo_sangre, m.estado
    FROM muestras m
    JOIN donadores d ON m.id_donador = d.id
    WHERE m.estado = 'Pendiente' AND d.ciudad = ?
");
$query_pendientes->bind_param("s", $ciudad_quimico);
$query_pendientes->execute();
$pendientes = $query_pendientes->get_result();

// Consulta del inventario de sangre procesada
$query_inventario = $conexion->prepare("
    SELECT tipo_sangre, COUNT(*) AS unidades
    FROM inventario_sangre
    WHERE estado='Disponible' AND ciudad = ?
    GROUP BY tipo_sangre
");
$query_inventario->bind_param("s", $ciudad_quimico);
$query_inventario->execute();
$inventario = $query_inventario->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Dashboard Químico</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
<style>
    body { font-family: 'Inter', sans-serif; }
    .sidebar { width: 240px; }
    .active-link { background-color: #dc2626; color: white; }
</style>
<script>
function openSection(sectionId) {
    document.querySelectorAll('.section').forEach(s => s.classList.add('hidden'));
    document.getElementById(sectionId).classList.remove('hidden');
    document.querySelectorAll('.nav-link').forEach(b => b.classList.remove('active-link'));
    document.getElementById('btn-' + sectionId).classList.add('active-link');
}
</script>
</head>
<body class="bg-gray-100 flex">

<!-- SIDEBAR -->
<aside class="sidebar bg-gray-900 text-gray-100 min-h-screen flex flex-col">
    <div class="p-6 text-center border-b border-gray-800">
        <h1 class="text-2xl font-bold text-white">Banco SIBAN</h1>
        <p class="text-sm text-gray-400">Panel del Químico</p>
    </div>
    <nav class="flex-1 p-4 space-y-2">
        <button id="btn-inicio" onclick="openSection('inicio')" class="nav-link w-full flex items-center px-4 py-2 rounded-md hover:bg-red-600 transition">
            <i class="ri-home-4-line mr-2"></i> Inicio
        </button>
        <button id="btn-pendientes" onclick="openSection('pendientes')" class="nav-link w-full flex items-center px-4 py-2 rounded-md hover:bg-red-600 transition">
            <i class="ri-test-tube-line mr-2"></i> Muestras Pendientes
        </button>
        <button id="btn-inventario" onclick="openSection('inventario')" class="nav-link w-full flex items-center px-4 py-2 rounded-md hover:bg-red-600 transition">
            <i class="ri-drop-fill mr-2"></i> Inventario
        </button>
        <button id="btn-reportes" onclick="openSection('reportes')" class="nav-link w-full flex items-center px-4 py-2 rounded-md hover:bg-red-600 transition">
            <i class="ri-bar-chart-2-line mr-2"></i> Reportes
        </button>
    </nav>
    <div class="p-4 border-t border-gray-800">
        <a href="logout.php" class="flex items-center px-4 py-2 rounded-md bg-red-700 hover:bg-red-800 w-full justify-center">
            <i class="ri-logout-box-line mr-2"></i> Cerrar Sesión
        </a>
    </div>
</aside>

<!-- MAIN PANEL -->
<main class="flex-1 p-6 overflow-auto">
    <header class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Panel del Químico</h2>
        <div class="text-right">
            <p class="text-gray-600 text-sm">Usuario: <strong><?php echo htmlspecialchars($nombre_quimico); ?></strong></p>
            <p class="text-gray-600 text-sm">Ciudad: <strong><?php echo htmlspecialchars($ciudad_quimico); ?></strong></p>
        </div>
    </header>

    <!-- SECCIÓN INICIO -->
    <section id="inicio" class="section">
        <h3 class="text-xl font-semibold text-gray-700 mb-4">Bienvenido 👋</h3>
        <p>Desde este panel puedes procesar muestras, actualizar resultados y verificar el inventario de sangre.</p>
    </section>

    <!-- SECCIÓN MUESTRAS PENDIENTES -->
    <section id="pendientes" class="section hidden">
        <h3 class="text-xl font-semibold text-gray-700 mb-4">Muestras Pendientes de Análisis</h3>
        <div class="bg-white p-6 rounded-lg shadow">
            <?php if ($pendientes->num_rows > 0): ?>
            <table class="w-full text-left border border-gray-200 rounded-lg">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2">Donador</th>
                        <th class="p-2">Tipo de Sangre</th>
                        <th class="p-2">Estado</th>
                        <th class="p-2">Acción</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($m = $pendientes->fetch_assoc()): ?>
                    <tr class="border-t hover:bg-gray-50">
                        <td class="p-2"><?php echo htmlspecialchars($m['donador']); ?></td>
                        <td class="p-2"><?php echo htmlspecialchars($m['tipo_sangre']); ?></td>
                        <td class="p-2 text-yellow-600 font-medium"><?php echo htmlspecialchars($m['estado']); ?></td>
                        <td class="p-2">
                            <form action="procesar_muestra.php" method="POST" class="flex space-x-2">
                                <input type="hidden" name="muestra_id" value="<?php echo $m['id']; ?>">
                                <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded-md hover:bg-green-700 text-sm">
                                    Procesar
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p class="text-gray-600">No hay muestras pendientes por analizar.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- SECCIÓN INVENTARIO -->
    <section id="inventario" class="section hidden">
        <h3 class="text-xl font-semibold text-gray-700 mb-4">Inventario de Sangre Procesada</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-4">
            <?php
            $tipos = ["A+", "A-", "B+", "B-", "AB+", "AB-", "O+", "O-"];
            $conteo = [];
            while($row = $inventario->fetch_assoc()) {
                $conteo[$row['tipo_sangre']] = $row['unidades'];
            }
            foreach ($tipos as $t):
                $cantidad = isset($conteo[$t]) ? $conteo[$t] : 0;
            ?>
            <div class="bg-white shadow rounded-lg p-4 text-center border-t-4 
                <?php echo ($cantidad > 0) ? 'border-green-500' : 'border-gray-300'; ?>">
                <h4 class="text-2xl font-bold text-gray-800 mb-2"><?php echo $t; ?></h4>
                <p class="text-gray-600"><?php echo $cantidad; ?> Unidades</p>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- SECCIÓN REPORTES -->
    <section id="reportes" class="section hidden">
        <h3 class="text-xl font-semibold text-gray-700 mb-4">Reportes del Laboratorio</h3>
        <div class="bg-white p-6 rounded-lg shadow">
            <p>Aquí podrás generar y descargar reportes de análisis y resultados.</p>
        </div>
    </section>
</main>

<script>
openSection('inicio');
</script>
</body>
</html>
