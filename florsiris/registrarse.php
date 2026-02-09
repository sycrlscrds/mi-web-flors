<?php 
include("includes/a_config.php");
@include('config.php'); 

// Verificar si se ha enviado el formulario de registro
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener los datos del formulario
    $nombre_usuario = $_POST['nombre_usuario'];
    $password = $_POST['password'];
    $nombre_real = $_POST['nombre_real'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $metodo_pago = $_POST['metodo_pago'];
    $direccion_principal = $_POST['direccion_principal'];
    $direccion_secundaria = $_POST['direccion_secundaria'];
    $ciudad = $_POST['ciudad'];
    $provincia = $_POST['provincia'];
    $pais = $_POST['pais'];

    // Verificar la conexión
    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }

    // Consulta SQL para verificar si el nombre de usuario ya existe
    $sql = "SELECT * FROM usuarios WHERE nombreLogin = '$nombre_usuario'";
    $resultado = $conexion->query($sql);

    if ($resultado->num_rows == 0) {
        // El nombre de usuario no existe, se puede registrar

        // Consulta SQL para insertar el nuevo usuario en la base de datos
        $sql_insert = "INSERT INTO usuarios (nombreLogin, password, nombre, telefono, correo, metodo, direccion1, direccion2, ciudad, provincia, pais) 
        VALUES ('$nombre_usuario', '$password', '$nombre_real', '$telefono', '$correo', '$metodo_pago', '$direccion_principal', '$direccion_secundaria', '$ciudad', '$provincia', '$pais')";
        if ($conexion->query($sql_insert) === TRUE) {
            // Registro exitoso, redirigir al usuario a la página de inicio de sesión
            header('Location: login.php');
            exit;
        } else {
            // Error al registrar al usuario
            $error = "Error al registrar al usuario.";
        }
    } else {
        // El nombre de usuario ya existe
        $error = "El nombre de usuario ya está en uso.";
    }

    // Cerrar la conexión a la base de datos
    $conexion->close();
} else {
    // Si se intenta acceder directamente a este archivo sin usar el formulario de registro, redirigir a la página de registro
    header('Location: registro.php');
}
?>

<!-- Mostrar formulario de registro -->
<?php
if(isset($error)) {
    echo "<p>$error</p>";
}
?>


<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/styles.css">

</head>
<body>
<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
    <label for="nombre_usuario">Nombre de usuario:</label>
    <input type="text" id="nombre_usuario" name="nombre_usuario"><br><br>
    <label for="password">Contraseña:</label>
    <input type="password" id="password" name="password"><br><br>
    <label for="tipo_usuario">Tipo de usuario:</label>
    <select id="tipo_usuario" name="tipo_usuario">
        <option value="Cliente">Cliente</option>
        <option value="Administrador">Administrador</option>
    </select><br><br>
    <input type="submit" value="Registrarse">
</form>
</body>
</html>