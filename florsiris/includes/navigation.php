<?php
if(!isset($_SESSION)) 
{ 
    session_start(); 
} 

// Verificar si el usuario ha iniciado sesión y obtener el tipo de usuario
if (isset($_SESSION['tipo_usuario'])) {
    $tipo_usuario = $_SESSION['tipo_usuario'];
} else {
    // Si el usuario no ha iniciado sesión, se considera visitante
    $tipo_usuario = "visitante";
}
?>


<nav>

    <!-- <div class="menu-toggle">
        <p>()</p>
    </div> -->


    <ul class="nav nav-pills">
        <li class="nav-item">
            <a class="nav-link <?php if ($CURRENT_PAGE == "Index") { ?>active<?php } ?>" href="<?php echo isset($_SESSION['username']) ? 'index-i.php' : 'index.php'; ?>">
                <span class="icon"><img src="img/simbolitos/home.png" alt="home"></span>
                <span class="text">Inicio</span>
            </a>
        </li>

        <li class="nav-item">
            <!-- <a class="nav-link <?php if ($CURRENT_PAGE == "Productos") { ?>active<?php } ?>" href="productos.php"> -->
            <a class="nav-link <?php if (in_array($CURRENT_PAGE, ["Productos", "Ramos", "Coronas", "Flores"])) { ?>active<?php } ?>" href="productos.php">
                <span class="icon"><img src="img/simbolitos/historia.png" alt="productos"></span>
                <span class="text">Productos</span>
            </a>

            <!-- <ul class="nav-sub-list" >
            <li class="nav-sub-item">
            <a class="nav-link <?php if ($CURRENT_PAGE == "Ramos") { ?>active<?php } ?>" href="ramos.php">
                <span class="icon"><img src="img/simbolitos/historia.png" alt="ramos"></span>
                <span class="text">Ramos</span>
            </a>
            </li>
            
            <li class="nav-sub-item">
            <a class="nav-link <?php if ($CURRENT_PAGE == "Coronas") { ?>active<?php } ?>" href="coronas.php">
                <span class="icon"><img src="img/simbolitos/historia.png" alt="coronas"></span>
                <span class="text">Coronas</span>
            </a>
            </li>

            <li class="nav-sub-item">
            <a class="nav-link <?php if ($CURRENT_PAGE == "Flores") { ?>active<?php } ?>" href="flores.php">
                <span class="icon"><img src="img/simbolitos/historia.png" alt="flores"></span>
                <span class="text">Flores</span>
            </a>
            </li>

            </ul> -->
        </li>

        <li class="nav-item">
            <a class="nav-link <?php if ($CURRENT_PAGE == "Galeria") { ?>active<?php } ?>" href="galeria.php">
                <span class="icon"><img src="img/simbolitos/historia.png" alt="galeria"></span>
                <span class="text">Galería</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link <?php if ($CURRENT_PAGE == "About") { ?>active<?php } ?>" href="about.php">
                <span class="icon"><img src="img/simbolitos/historia.png" alt="historia"></span>
                <span class="text">Nosotros</span>
            </a>
        </li>
        
        <li class="nav-item">
            <a class="nav-link <?php if ($CURRENT_PAGE == "Contact") { ?>active<?php } ?>" href="#">
                <span class="icon"></span>
                <span class="text">Contacto</span>
            </a>

            <ul class="nav-sub-list" >
            <li class="nav-sub-item">
            <a class="nav-link <?php if ($CURRENT_PAGE == "tlf") { ?>active<?php } ?>" href="tel:+34962823593">
                
                <span class="text">Teléfono</span>
            </a>
            </li>
        

            <li class="nav-sub-item">
            <a class="nav-link <?php if ($CURRENT_PAGE == "whatsapp") { ?>active<?php } ?>" href="https://wa.me/962823593">
                
                <span class="text">Whatsapp</span>
            </a>
            </li>

            </ul>

        </li>



        <?php if ($tipo_usuario == "Administrador") { ?>


            <li class="nav-item">
            <a class="nav-link <?php if ($CURRENT_PAGE == "Gestion") { ?>active<?php } ?>" href="admin.php">
                <span class="icon"><img src="img/simbolitos/historia.png" alt="gestion"></span>
                <span class="text">Gestión</span>
            </a>
        </li>


        <li class="nav-item">
            <a class="nav-link <?php if ($CURRENT_PAGE == "Pedidos") { ?>active<?php } ?>" href="pedidos.php">
                <span class="icon"><img src="img/simbolitos/historia.png" alt="pedidos"></span>
                <span class="text">Pedidos</span>
            </a>
        </li>
            
        <li class="nav-item">
            <a class="nav-link <?php if ($CURRENT_PAGE == "Carrito") { ?>active<?php } ?>" href="cart.php">
                <span class="icon"></span>
                <span class="text">Carrito</span>
            </a>
        </li>

        <?php } ?>


        <?php if ($tipo_usuario != "Administrador" && $tipo_usuario != "Cliente" ) { ?><li class="nav-item">
            <a class="nav-link <?php if ($CURRENT_PAGE == "Login") { ?>active<?php } ?>" href="login.php">
                <span class="icon"></span>
                <span class="text">Iniciar</span>
            </a>
        </li><?php } ?>

        <?php if ($tipo_usuario == "Administrador" || $tipo_usuario == "Cliente") { ?><li class="nav-item">
            <a class="nav-link <?php if ($CURRENT_PAGE == "Logout") { ?>active<?php } ?>" href="cerrar_sesion.php">
                <span class="icon"></span>
                <span class="text">Cerrar</span>
            </a>
        </li><?php } ?>



        <?php if ($tipo_usuario == "Cliente") { ?>

            <li class="nav-item">
            <a class="nav-link <?php if ($CURRENT_PAGE == "Carrito") { ?>active<?php } ?>" href="cart.php">
                <span class="icon"></span>
                <span class="text">Carrito</span>
            </a>
        </li>

        <?php } ?>


    </ul>
    <span id="nav-indicator"></span>
</nav>
