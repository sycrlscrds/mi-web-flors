<?php 
@include('header.php');
@include('config.php');

// Verificar el inicio de sesión
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener los datos del formulario
    $nombre_usuario = $_POST['nombre_usuario'];
    $password = $_POST['password'];

    // Verificar la conexión
    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }

    // Consulta SQL para verificar el nombre de usuario y contraseña
    $sql = "SELECT id_usuario, nombreLogin, tipo FROM usuarios WHERE nombreLogin = '$nombre_usuario' AND password = '$password'";
    $resultado = $conexion->query($sql);

    if ($resultado->num_rows == 1) {
        // Inicio de sesión exitoso
        $fila = $resultado->fetch_assoc();

        // Iniciar la sesión
        session_start();

        // Guardar el tipo de usuario y el nombre de usuario en la sesión
        $_SESSION['id_usuario'] = $fila['id_usuario'];
        $_SESSION['nombre_usuario'] = $fila['nombreLogin'];
        $_SESSION['tipo_usuario'] = $fila['tipo'];
        if (!isset($_SESSION['numItems'])) {
            // $_SESSION['numItems'] no está definida, inicializarla a 0
            $_SESSION['numItems'] = 0;
        }

        // Redirigir al usuario a donde corresponda después del inicio de sesión
        header('Location: index.php');
    } else {
        // Error de inicio de sesión
        $error = "Nombre de usuario o contraseña incorrectos.";
        header('Location: login.php?error=' . urlencode($error));
    }

    // Cerrar la conexión a la base de datos
    $conexion->close();
} else {
    // Si se intenta acceder directamente a este archivo sin usar el formulario de inicio de sesión, redirigir a la página de inicio de sesión
    header('Location: login.php');
}
?>
