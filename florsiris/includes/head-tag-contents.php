<title><?php print $PAGE_TITLE;?></title>

<?php if ($CURRENT_PAGE == "Index") { ?>
	<meta name="description" content="" />
	<meta name="keywords" content="" /> 
    
<?php } ?>


<style>
	 nav {
        z-index: 100;
		display: flex;
        justify-content:space-evenly;
        place-items: center;
        width:100%;
        position: fixed;
        border-radius: 50px;
        left:50%;
        top:0;
        transform:translate(-50%);
    }


    #nav-indicator {
    position: absolute;
    height: 40px;
    width: 100px;
    background:rgba(173, 194, 128, 0.28);
    border-radius: 25px;
    transition: left 0.3s ease; 
    }



    li.nav-item{
        position: relative;
        margin: 10px 40px;
        text-decoration: none;
        z-index: 1;
        transition: .3s;
        list-style-type: none;
        display: inline-block; 
     }

ul.nav-list {
    display: flex;
    margin: 0;
    padding: 0;
}

ul.nav.nav-pills{
  margin:20px;
  padding:0px;
}

ul.nav-sub-list {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    list-style-type: none;
    border-radius: 10px;

    z-index: 1;
    padding: 10px 0;
}
.nav-sub-item a:hover{
    color:#ADC280;
}

li.nav-item:hover > ul.nav-sub-list {
    display: block;
}


     a.nav-link{
     font-family: 'Monserrat', sans-serif;
     font-weight: 200;
     font-size:clamp(1rem, 2.5vw, 2rem);
     color: #4D410F;
     text-decoration:none;
     }
	.nav-pills .active{
	  color: black;
      
	}
	.nav-pills .nav-link.hover{
		color: #fffffA;
  
	}

    /* Estilos comunes para los íconos */
.nav .nav-link .icon {
    display: none;
}

/* Media query para pantallas más pequeñas */
@media only screen and (max-width: 1000px) and (max-height: 703px) {
    ul.nav.nav-pills{
        bottom:0;
    }
    .nav .nav-link .text {
        display: none;
    }

    .nav .nav-link .icon {
        display: inline-block; /* Mostrar los íconos */
        /* Añade estilos de fuentes de iconos o imágenes según prefieras */
    }

    nav {
        position: fixed;
        bottom: 0;
        width: 100%;
        height:200px;
        left: 50%;
        transform: translateX(-50%);
    }

    /* Estilos actuales */

/* Estilos para el menú desplegable */
.menu-toggle {
    display: none; /* El menú desplegable se oculta por defecto */
}

@media screen and (max-width: 768px) {
    .menu-toggle {
        display: block; /* Mostrar el botón de menú en pantallas pequeñas */
        cursor: pointer;
    }

    .nav-pills {
        display: none; /* Ocultar el menú principal en pantallas pequeñas */
    }

    .nav-open .nav-pills {
        display: block; /* Mostrar el menú principal cuando el menú desplegable está abierto */
    }
}

}

</style>

<script>

document.addEventListener("DOMContentLoaded", function() {
    const navLinks = document.querySelectorAll('nav ul li a');
    const navIndicator = document.getElementById('nav-indicator');
    const nav = document.querySelector('nav');
    const initialPosition = <?php echo $initial_position; ?>; // Obtener la posición inicial desde PHP

    // Función para mover el span al enlace activo
    function moveIndicatorToActiveLink() {
        const activeLink = document.querySelector('.nav-link.active');
        if (activeLink) {
            const linkPosition = activeLink.getBoundingClientRect();
            const navPosition = nav.getBoundingClientRect();
            const linkCenter = (linkPosition.left - navPosition.left) + (linkPosition.width / 2); // Calcular el centro del enlace
            const spanLeft = linkCenter - (navIndicator.offsetWidth / 2); // Calcular la posición izquierda del span para alinear el centro
            navIndicator.style.left = spanLeft + 'px';
        }
    }

    // Llama a la función para mover el span al enlace activo al cargar la página
    moveIndicatorToActiveLink();

    navLinks.forEach(link => {
        link.addEventListener('mouseover', function() {
            const linkPosition = link.getBoundingClientRect();
            const navPosition = nav.getBoundingClientRect();
            const linkCenter = (linkPosition.left - navPosition.left) + (linkPosition.width / 2); // Calcular el centro del enlace
            const spanLeft = linkCenter - (navIndicator.offsetWidth / 2); // Calcular la posición izquierda del span para alinear el centro
            navIndicator.style.left = spanLeft + 'px';
        });

        link.addEventListener('click', function() {
            const linkPosition = link.getBoundingClientRect();
            const navPosition = nav.getBoundingClientRect();
            const linkCenter = (linkPosition.left - navPosition.left) + (linkPosition.width / 2); // Calcular el centro del enlace
            const spanLeft = linkCenter - (navIndicator.offsetWidth / 2); // Calcular la posición izquierda del span para alinear el centro
            navIndicator.style.left = spanLeft + 'px';
        });
    });

    // Restaura el span al enlace activo cuando dejas de hacer hover
    nav.addEventListener('mouseleave', moveIndicatorToActiveLink);
});


document.addEventListener('DOMContentLoaded', function () {
    const menuToggle = document.getElementById('menu-toggle');
    const nav = document.querySelector('nav');

    menuToggle.addEventListener('click', function () {
        nav.classList.toggle('nav-open'); // Agregar o quitar la clase 'nav-open' para mostrar u ocultar el menú principal en pantallas pequeñas
    });
});


</script>