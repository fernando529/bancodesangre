<?php
session_start();

// Seguridad: Si no hay datos de sesión, no pueden ver esta página.
if (!isset($_SESSION['registro_exitoso_nombre'])) {
    header("Location: index.html");
    exit();
}

// Obtenemos los datos de la sesión
$nombre = htmlspecialchars($_SESSION['registro_exitoso_nombre']);
$fecha_cita = htmlspecialchars($_SESSION['registro_exitoso_fecha']);

// Limpiamos la sesión para que no se pueda recargar esta página
unset($_SESSION['registro_exitoso_nombre']);
unset($_SESSION['registro_exitoso_fecha']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>¡Registro Exitoso!</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(120deg, #fef2f2 0%, #fee2e2 100%);
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen">

    <div class="w-full max-w-lg p-8 md:p-12 space-y-6 bg-white rounded-xl shadow-2xl text-center">
        
        <svg class="w-20 h-20 mx-auto text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>

        <h1 class="text-3xl font-bold text-gray-800">¡Gracias por registrarte, <?php echo $nombre; ?>!</h1>

        <p class="text-lg text-gray-600">
            Tu cuenta ha sido creada con éxito.
        </p>

        <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
            <h2 class="font-semibold text-yellow-800">Tu solicitud de donación será validada</h2>
            <p class="text-sm text-yellow-700 mt-1">
                Un médico revisará la información de tu historial médico. Recibirás una confirmación por correo o teléfono.
            </p>
        </div>

        <div class="p-4 bg-gray-50 border border-gray-200 rounded-lg">
            <h2 class="font-semibold text-gray-800">Confirmación de tu cita</h2>
            <p class="text-gray-600 mt-1">
                Hemos agendado tu cita propuesta para el día:
            </p>
            <p class="text-xl font-bold text-red-600 mt-2">
                <?php echo date("l, d \d\e F \d\e Y", strtotime($fecha_cita)); ?>
            </p>
        </div>
        
        <div>
            <a href="login_paciente.html"
               class="w-full inline-block px-4 py-3 font-semibold text-white bg-red-600 rounded-lg shadow-sm hover:bg-red-700 transition duration-300">
                Ir a Iniciar Sesión
            </a>
        </div>

    </div>

</body>
</html>