<?php
session_start();
include 'conexion.php';

// Seguridad
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'admin') {
    header("Location: login_admin.html");
    exit();
}

$nombre_admin = $_SESSION['usuario_nombre'];
$rol_admin = $_SESSION['usuario_rol'];
$ciudad_admin = $_SESSION['usuario_ciudad'];

// Consulta de pacientes (para Paramedico)
$query_pacientes = $conexion->prepare("SELECT id, nombre, tipo_sangre, ciudad FROM donadores ORDER BY ciudad, nombre");
$query_pacientes->execute();
$pacientes = $query_pacientes->get_result();

// Consulta de inventario
$query_inventario = $conexion->prepare("
    SELECT tipo_sangre, COUNT(*) as unidades
    FROM inventario_sangre
    WHERE estado='Disponible'
    GROUP BY tipo_sangre
");
$query_inventario->execute();
$inventario = $query_inventario->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>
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
    </div>
    <nav class="flex-1 p-4 space-y-2">
        <button id="btn-inicio" onclick="openSection('inicio')" class="nav-link w-full flex items-center px-4 py-2 rounded-md hover:bg-red-600 transition">
            <i class="ri-home-4-line mr-2"></i> Inicio
        </button>
        <button id="btn-paramedico" onclick="openSection('paramedico')" class="nav-link w-full flex items-center px-4 py-2 rounded-md hover:bg-red-600 transition">
            <i class="ri-user-heart-line mr-2"></i> Paramedico
        </button>
        <button id="btn-quimico" onclick="openSection('quimico')" class="nav-link w-full flex items-center px-4 py-2 rounded-md hover:bg-red-600 transition">
            <i class="ri-flask-line mr-2"></i> Químico
        </button>
        <button id="btn-inventario" onclick="openSection('inventario')" class="nav-link w-full flex items-center px-4 py-2 rounded-md hover:bg-red-600 transition">
            <i class="ri-drop-fill mr-2"></i> Inventario
        </button>
        <button id="btn-donantes" onclick="openSection('donantes')" class="nav-link w-full flex items-center px-4 py-2 rounded-md hover:bg-red-600 transition">
            <i class="ri-group-line mr-2"></i> Donantes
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
        <h2 class="text-2xl font-bold text-gray-800">Panel del Administrador</h2>
        <div class="text-right">
            <p class="text-gray-600 text-sm">Usuario: <strong><?php echo htmlspecialchars($nombre_admin); ?></strong></p>
            <p class="text-gray-600 text-sm">Ciudad: <strong><?php echo htmlspecialchars($ciudad_admin); ?></strong></p>
        </div>
    </header>

    <!-- SECCIÓN INICIO -->
    <section id="inicio" class="section">
        <h3 class="text-xl font-semibold text-gray-700 mb-4">Bienvenido 👋</h3>
        <p>Selecciona una opción del menú para gestionar el sistema del banco de sangre.</p>
    </section>

    <!-- SECCIÓN PARAMEDICO -->
    <section id="paramedico" class="section hidden">
        <h3 class="text-xl font-semibold text-gray-700 mb-4">Panel Paramedico</h3>
        <div class="bg-white p-6 rounded-lg shadow">
            <h4 class="font-semibold mb-4 text-red-700">Pacientes registrados</h4>
            <table class="w-full text-left border border-gray-200 rounded-lg">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2">Nombre</th>
                        <th class="p-2">Tipo de Sangre</th>
                        <th class="p-2">Ciudad Actual</th>
                        <th class="p-2">Transferir</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($p = $pacientes->fetch_assoc()): ?>
                    <tr class="border-t hover:bg-gray-50">
                        <td class="p-2"><?php echo htmlspecialchars($p['nombre']); ?></td>
                        <td class="p-2"><?php echo htmlspecialchars($p['tipo_sangre']); ?></td>
                        <td class="p-2"><?php echo htmlspecialchars($p['ciudad']); ?></td>
                        <td class="p-2">
                            <form action="transferir_paciente.php" method="POST" class="flex space-x-2">
                                <input type="hidden" name="paciente_id" value="<?php echo $p['id']; ?>">
                                <select name="nueva_ciudad" class="border-gray-300 rounded-md text-sm px-2 py-1">
                                    <option value="">Seleccionar</option>
                                    <option>Tuxtla</option>
                                    <option>San Cristóbal</option>
                                    <option>Comitan</option>
                                </select>
                                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded-md hover:bg-red-700 text-sm">
                                    Transferir
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- SECCIÓN QUÍMICO -->
    <section id="quimico" class="section hidden">
        <h3 class="text-xl font-semibold text-gray-700 mb-4">Panel Químico</h3>
        <div class="bg-white p-6 rounded-lg shadow">
            <p>Desde aquí el personal químico puede validar pruebas de laboratorio y registrar resultados.</p>
        </div>
    </section>

    <!-- SECCIÓN INVENTARIO -->
    <section id="inventario" class="section hidden">
        <h3 class="text-xl font-semibold text-gray-700 mb-4">Inventario de Sangre Disponible</h3>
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

    <!-- SECCIÓN DONANTES -->
    <section id="donantes" class="section hidden">
        <h3 class="text-xl font-semibold text-gray-700 mb-4">Listado de Donantes</h3>
        <div class="bg-white p-6 rounded-lg shadow">
            <p>Aquí podrás ver y gestionar los donantes registrados.</p>
        </div>
    </section>
</main>

<script>
openSection('inicio');
</script>
</body>
</html>
