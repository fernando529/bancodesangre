<?php
session_start();

// --- ¡SEGURIDAD! ---
// Proteger la página. Si no hay sesión de admin, redirigir al login.
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'admin') {
    header("Location: login_admin.html");
    exit();
}

include 'conexion.php';

// (Opcional) Consultar personal existente para mostrar en una tabla
$personal_existente = $conexion->query("SELECT nombre, rol, correo, ciudad FROM personal_medico");

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar Personal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto p-8">
        
        <div class="mb-6">
            <a href="dashboard_admin.php" class="text-blue-600 hover:underline">&larr; Volver al Dashboard</a>
            <h1 class="text-3xl font-bold text-gray-800 mt-2">Gestión de Personal</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <div class="md:col-span-1 bg-white p-6 rounded-lg shadow-lg">
                <h2 class="text-2xl font-bold mb-4">Añadir Nuevo Personal</h2>

                <?php if (isset($_GET['exito'])): ?>
                    <div class="p-3 bg-green-100 text-green-700 rounded-md mb-4">
                        ¡Personal agregado correctamente!
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_GET['error'])): ?>
                    <div class="p-3 bg-red-100 text-red-700 rounded-md mb-4">
                        <?php echo htmlspecialchars($_GET['error']); ?>
                    </div>
                <?php endif; ?>

                <form action="guardar_personal.php" method="POST" class="space-y-4">
                    <div>
                        <label for="nombre" class="block text-sm font-medium text-gray-700">Nombre Completo</label>
                        <input type="text" id="nombre" name="nombre" required class="w-full px-3 py-2 mt-1 border rounded-md">
                    </div>
                    <div>
                        <label for="correo" class="block text-sm font-medium text-gray-700">Correo Electrónico</label>
                        <input type="email" id="correo" name="correo" required class="w-full px-3 py-2 mt-1 border rounded-md">
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Contraseña Temporal</label>
                        <input type="password" id="password" name="password" required class="w-full px-3 py-2 mt-1 border rounded-md">
                    </div>
                    <div>
                        <label for="rol" class="block text-sm font-medium text-gray-700">Rol</label>
                        <select id="rol" name="rol" required class="w-full px-3 py-2 mt-1 border rounded-md">
                            <option value="Paramédico">Paramédico</option>
                            <option value="Químico">Químico</option>
                            <option value="Enfermero">Enfermero</option>
                            <option value="Médico">Médico</option>
                        </select>
                    </div>
                     <div>
                        <label for="ciudad" class="block text-sm font-medium text-gray-700">Ciudad Asignada</label>
                        <select id="ciudad" name="ciudad" required class="w-full px-3 py-2 mt-1 border rounded-md">
                            <option value="Tuxtla">Tuxtla</option>
                            <option value="San Cristobal">San Cristobal</option>
                            <option value="Comitan">Comitan</option>
                        </select>
                    </div>
                    <div>
                        <label for="cedula" class="block text-sm font-medium text-gray-700">Cédula Profesional (Opcional)</label>
                        <input type="text" id="cedula" name="cedula" class="w-full px-3 py-2 mt-1 border rounded-md">
                    </div>
                    <div>
                        <button type="submit" class="w-full px-4 py-3 font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                            Registrar Personal
                        </button>
                    </div>
                </form>
            </div>

            <div class="md:col-span-2 bg-white p-6 rounded-lg shadow-lg">
                <h2 class="text-2xl font-bold mb-4">Personal Actual</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rol</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Correo</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ciudad</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php while($fila = $personal_existente->fetch_assoc()): ?>
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($fila['nombre']); ?></td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($fila['rol']); ?></td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($fila['correo']); ?></td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($fila['ciudad']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</body>
</html>