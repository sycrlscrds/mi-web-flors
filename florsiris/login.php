<?php include("includes/a_config.php");
@include 'config.php';
@include 'includes/loader.php';
?>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
   

    <?php include("includes/navigation.php");?>
    <?php include("includes/head-tag-contents.php");?>

    <!-- custom css file link  -->
    <link rel="stylesheet" href="general-style/styles.css">

</head>

<body>

<img src="img/fondos/login-background.png" class="background-image" alt="">

<div class="ambos">
    <div class="apartado-login" id="blur-background">
        <h1 class="titulo-log">Login</h1>
        <!-- Formulario de inicio de sesión -->
        <section class="checkout-form account-form">
            <form method="post" action="iniciosesion.php">
                <label for="nombre_usuario">Nombre de usuario:</label>
                <input type="text" id="nombre_usuario" name="nombre_usuario"><br><br>
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password"><br><br>
                <input type="submit" id="login_boton" value="Iniciar sesión">
            </form>
        </section>
    </div>
    <div class="apartado-registro" id="blur-background">
        <h1 class="titulo-log" id="registro-toggle">Registro</h1>
        <!-- Formulario de registro -->
        <section class="checkout-form account-form" id="registro-form">
            <form class="register-form" method="post" action="registrarse.php">
                <div class="column">
                    <label for="nombre_usuario">Nombre de usuario:</label>
                    <input type="text" id="nombre_usuario" name="nombre_usuario">
                    <label for="password">Contraseña:</label>
                    <input type="password" id="password" name="password">
                    <label for="nombre_real">Nombre:</label>
                    <input type="text" id="nombre_real" name="nombre_real">
                </div>
                
                <div class="column">

                <label for="telefono">Teléfono:</label>
                <input type="text" id="telefono" name="telefono">
                <label for="correo">Correo:</label>
                <input type="text" id="correo" name="correo">
                <label for="direccion_principal">Dirección principal:</label>
                <input type="text" id="direccion_principal" name="direccion_principal">

                </div>
                    
                <div class="column">
                    <!-- <label for="metodo_pago">Método de pago:</label>
                    <select name="metodo_pago" id="metodo_pago">
                        <option value="Efectivo">Efectivo</option>
                        <option value="PayPal">PayPal</option>
                        <option value="Tarjeta de crédito">Tarjeta de crédito</option>
                    </select> -->
                    
                    <!-- <label for="direccion_secundaria">Dirección secundaria:</label> -->
                    <!-- <input type="text" id="direccion_secundaria" name="direccion_secundaria"> -->
                    <label for="ciudad">Ciudad:</label>
                    <input type="text" id="ciudad" name="ciudad">
                    <label for="provincia">Provincia:</label>
                    <input type="text" id="provincia" name="provincia">
                    <label for="pais">País:</label>
                    <input type="text" id="pais" name="pais">
                    <input type="submit" id="reg_boton" value="Registrarse">
                </div>
            </form>
        </section>
    </div>
</div>


<script>
    document.getElementById('registro-toggle').addEventListener('click', function() {
        var form = document.getElementById('registro-form');
        if (form.style.display === 'none' || form.style.display === '') {
            form.style.display = 'block';
        } else {
            form.style.display = 'none';
        }
    });
</script>

</body>

</html>

<style>


body {
    font-family: 'Montserrat', sans-serif;
    margin: 0;
    height: 100vh; /* Ocupa toda la altura de la ventana */
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: #f0f0f0; /* Añadir un color de fondo para que el contenido sea visible */
}

.titulo-log {
    font-family: 'Fahkwang', sans-serif;
    font-style: normal;
    font-weight: 500;
    text-align: left;
    cursor: pointer; /* Añadir un cursor de puntero para indicar que es clicable */
    margin-left:20px;
}

.ambos {
    gap: 100px; /* Añade espacio entre las columnas */
    width: 80%; /* Ajustar el ancho del contenedor principal */
    height: auto;
    display: flex;
    justify-content: center; /* Alinea los elementos al centro del eje horizontal */
    align-items: flex-start; /* Alinea los elementos al principio del eje vertical */
}

.apartado-login, .apartado-registro {
    display: flex;
    flex-direction: column;
    align-items: stretch;
    
}

.apartado-login{
    width:30%;
}
.apartado-registro{
    width:50%;
}


.register-form{
    display:flex;
    justify-content: space-between;
}
.account-form {
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.column {
	padding: 10px;
    display: flex;
    flex-direction: column;
    width: 40%; /* Cada columna ocupa todo el ancho del contenedor */
}


.account-form label {
    font-size: 1.5rem; /* Aumentar el tamaño de la letra de los labels */
    margin-bottom: 5px; /* Añadir un pequeño margen inferior para separar del input */
}

.account-form input, .account-form select {
    font-size: 1.2rem; /* Aumentar el tamaño de la letra de los inputs y selects */
    padding: 10px;
    margin: 10px 0 20px 0; /* Añadir margen inferior para separar los elementos */
    border: 1px solid #ccc;
    border-radius: 20px;
    width: 100%; /* Hacer los inputs más largos ocupando el 100% del contenedor */
    box-sizing: border-box; /* Incluir el padding y border en el cálculo del ancho */
}



#login_boton, #reg_boton {
    font-family: Montserrat;
    font-size: 2rem; /* Aumentar el tamaño de la letra de los botones */
    font-weight: normal;
    text-decoration: none;
    cursor: pointer;
    display: inline-block;
    line-height: normal;
    padding: .5rem 1rem;
    margin: 0;
    height: auto;
    width: auto;
    border-style: none;
    border-radius: 30px;
    vertical-align: middle;
    -webkit-appearance: none;
    color: #555;
}

#login_boton:hover, #reg_boton:hover {
    background-color: #d4d4d4;
    color: #fff;
}

.background-image {
    filter: blur(5px);
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    z-index: 1;
    transition: top 0.3s;
}

#blur-background {
    position: relative;
    z-index: 3;
    padding: 15px;
    background-color: rgba(255, 255, 255, 0.5);
    backdrop-filter: blur(50px);
    border-radius: 30px;
}

/* Responsive Design */
@media only screen and (max-width: 1000px) {
    .ambos {
        flex-direction: column;
        align-items: center; /* Alinea los elementos al centro del eje vertical */
        gap: 50px; /* Espacio entre los apartados */
        width: auto; /* Ajusta el ancho al contenido */
        margin-top: 0; /* Elimina el margen superior en pantallas pequeñas */
    }

    .apartado-login, .apartado-registro {
        width: 80%; /* Ajusta el ancho para que cada apartado ocupe un 80% del contenedor */
    }

    .account-form {
        display: flex;
        flex-direction: column; /* Cambia a una sola columna en pantallas pequeñas */
    }

    .register-form{
    display:block;
    
}
.column {
    
    width: 100%; /* Cada columna ocupa todo el ancho del contenedor */
}
}

/* Ocultar el formulario de registro por defecto */
#registro-form {
    display: none;
}


</style>

