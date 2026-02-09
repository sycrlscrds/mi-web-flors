<?php
// Incluir archivo de configuración y verificar sesión
include("includes/a_config.php");
@include 'config.php';
@include 'includes/loader.php';
session_start();
?>

<!DOCTYPE html>
<html>
<head>

 <?php include("includes/navigation.php");?>
 <?php include("includes/head-tag-contents.php");?>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="general-style/styles.css">


</head>
<body>


<img src="img/fondos/collageabout1.png" alt="Imagen 1" class="background-image" id="background-image">
    <img src="img/fondos/collageabout2.png" alt="Imagen 2" class="background-image2" id="background-image2">
    <img src="img/fondos/collageabout3.png" alt="Imagen 3" class="background-image3" id="background-image3">

    <!-- SECCIÓN DE ORÍGENES -->
    <div class="origins-section">
        <div class="container">
            <div class="row">
                <div class="col left hidden">
                    <div class="image-container">
                        <img class="image" src="img/images/about1.jpg" alt="">
                    </div>
                </div>
                <div class="col right hidden" id="blur-background">
                    <p class="tagline">Orígenes</p>
                    
                        <h1 class="title">¿Por qué deberías confiar en nosotros?</h1>
                        <p class="text">Nuestra historia se origina en un pequeño taller familiar, donde la abuela
                            de nuestro fundador, Doña Rosa, comenzó a cultivar flores con amor y cuidado en el jardín trasero de su humilde casa. Su pasión por la botánica y el diseño floral pronto se convirtió en una fuente de inspiración para generaciones venideras.</p>
                            <p class="text">A través de los años, esa semilla plantada con amor ha crecido hasta convertirse en nuestra floristería, donde honramos la herencia de Doña Rosa al ofrecer arreglos florales que capturan la esencia misma de su amor por las flores.</p>
                            <!-- <p class="feature"><i class="icon"></i>Producto de calidad</p>
                            <p class="feature"><i class="icon"></i>Comercio familiar</p>
                            <p class="feature"><i class="icon"></i>Producto de proximidad</p> -->
                        </div>
                    </div>
                </div>
            
        </div>
        <!-- FIN SECCIÓN ORÍGENES -->
    
        <!-- SECCIÓN EXPERIENCIA -->
        <div class="experience-section">
            <div class="container">
                <div class="row">
                    <div class="col left hidden" id="blur-background">
                        <p class="tagline">Experiencia</p>
                        <h1 class="title">Experiencia en la tradición</h1>
                        <p class="text">Con más de tres décadas de experiencia en el arte floral, nuestra floristería ha sido un pilar en la comunidad, llevando alegría y belleza a los hogares y eventos locales.
                            Desde nuestros modestos comienzos en un puesto de mercado hasta convertirnos en un destino confiable para los amantes de las flores, hemos perfeccionado nuestro oficio a lo largo de los años.
                            A lo largo de este tiempo, hemos tenido el privilegio de formar parte de innumerables momentos especiales, desde bodas y aniversarios hasta celebraciones y tributos. </p>
                            <p>Nuestra dedicación a la calidad y la creatividad se refleja en cada arreglo que diseñamos,
                            y nuestro compromiso con el servicio al cliente ha construido relaciones duraderas con generaciones de clientes.</p>
                    </div>
                    <div class="col right hidden">
                        <div class="image-container">
                            <img class="image" src="img/images/about2.jpg" alt="Image">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- FIN SECCIÓN EXPERIENCIA -->
        
        <div class="team-container">
            <div class="team-heading text-center hidden">
                <p class="tagline">Tour</p>
                <h1>Interior de la tienda</h1>
                <div class="container">
                    <video id="video" width="300" height="530" autoplay muted>  <!-- controls autoplay -->
                    <source src="videos/entrar.mp4" type="video/mp4">
                        Tu navegador no soporta videos.
                    </video>

                    <div id="buttons" class="buttons">
                        <button onclick="iniciarTour()">Entrar</button>
                    </div>
                </div>
            </div>
            
        </div>

        <!-- SECCIÓN EQUIPO -->
        <div class="team-container">
            <div class="team-heading text-center hidden">
                <p class="tagline">Equipo</p>
                <h1>Nuestro equipo</h1>
            </div>
            <div class="team-members">
                <div class="team-member hidden">
                    <img src="img/images/miembro1.jpg" alt="Doctor Name">
                    <div class="member-info">
                        <h5>Carmen</h5>
                        <p class="department">Florista</p>
                        
                    </div>
                </div>
                <div class="team-member hidden">
                    <img src="img/images/miembro2.jpg" alt="Doctor Name">
                    <div class="member-info">
                        <h5>José</h5>
                        <p class="department">Florista</p>
                        
                    </div>
                </div>
                <div class="team-member hidden">
                    <img src="img/images/miembro3.jpg" alt="Doctor Name">
                    <div class="member-info">
                        <h5>Isabel</h5>
                        <p class="department">Marketing</p>
                        
                    </div>
                </div>
                <div class="team-member hidden">
                    <img src="img/images/miembro4.jpg" alt="Doctor Name">
                    <div class="member-info">
                        <h5>Ana</h5>
                        <p class="department">Diseño</p>
                        
                    </div>
                </div>
            </div>
        </div>
        <!-- FIN SECCIÓN EQUIPO -->
 <?php include("includes/footer.php");?>
</body>


<style>
        
body {
  text-align: center;
  margin: 0;
}

.container {
  max-width: 800px;
  margin: auto;
}

video {
  border: 4px solid rgba(133, 179, 34, 0.8);
  border-radius: 10px;
}

.buttons {
  margin-top: 20px;
}

button {
  padding: 10px 20px;
  margin: 10px;
  font-size: 16px;
  color: white;
  border: none;
  border-radius: 20px;
  cursor: pointer;
  background-color: rgba(133, 179, 34, 0.8);
}

button:hover {
  background-color: rgba(87, 117, 21, 0.8);
}
        /* Estilos generales */
        
        html {
          scroll-behavior: smooth;
        }
        
        body{
            font-family:'Montserrat', sans-serif ;
            margin-top:15rem;
        }
        
        .origins-section {
            padding: 3rem 0;
            height: 100vh; 
            overflow: hidden; 
            position: relative;
            z-index: 3;
            padding: 20px;
            font-size:1.5rem;
        }
        
        .container {
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        .row {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
        }
        
        /* Columnas */
        .col {
            flex: 1;
        }
        
        .left, .right {
            flex: 1;
        }
        
        .image-container {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            position: relative;
            z-index: 2; 
        }
        
        .origins-section .image {
            max-width: 100%;
            max-height: 500px;
            border-radius: 30px;
        }
        
        
        
        /* Animaciones */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .left {
            animation: fadeIn 1s 0.1s forwards;
        }
        
        .right {
            animation: fadeIn 1s 0.5s forwards;
        }
        
        /* Estilos de texto */
        .tagline {
            display: inline-block;
            border: 1px solid #000;
            border-radius: 999px;
            padding: 0.25rem 1rem;
            font-size: 2.5rem;
        }
        
        .title {
            margin-bottom: 1rem;
        }
        
        .text {
            margin-bottom: 1rem;
        }
        
        .icon {
            font-family: 'Font Awesome 5 Free';
            font-weight: 900px;
            content: "\f058"; /* Código del icono de check-circle */
            color: #007bff;
            margin-right: 0.75rem;
        }
        
        /* Estilos responsivos */
        @media (max-width: 992px) {
            .left, .right {
                flex: 100%;
                max-width: 100%;
            }
        }
        
        
        
        
        
        /*CSS DE EXPERIENCIA*/
        /* Experience Section */
        .experience-section {
            padding: 20px 0;
            position: relative;
            z-index: 3;
            height: 70vh; /* 100% de la altura de la pantalla */
            overflow: hidden; /* Oculta cualquier desbordamiento */
            font-size:1.5rem;
        }
        
        .experience-section .image {
            max-width: 100%;
            max-height: 500px;
            border-radius: 30px;
            
        }
        
        
        
        .experience-section .tagline {
            font-size: 1.2em;
            color: #555;
        }
        
        .experience-section .title {
            font-size: 2em;
            margin: 10px 0;
            color: #333;
        }
        
        .experience-section .text {
            font-size: 1em;
            color: #666;
            margin-bottom: 20px;
        }
        
        .experience-section .features {
            display: flex;
            flex-direction: column;
        }
        
        .experience-section .feature {
            display: flex;
            align-items: flex-start; /* Cambiado a flex-start */
            margin-bottom: 10px;
            flex-direction: column; /* Añadido para colocar los elementos uno debajo del otro */
        }
        
        .experience-section .icon-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #007bff;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 5px; /* Cambiado de margin-right a margin-bottom */
        }
        
        .experience-section .icon-text {
            color: white;
            font-size: 1.2em;
            font-weight: bold;
        }
        
        .experience-section .experience-label {
            font-size: 1em;
            color: #555;
        }
        
        .experience-section .experience-heading {
            font-size: 1.2em;
            color: #333;
            margin: 0;
        }
        
        /* Animaciones de about */
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(100px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .hidden {
            opacity: 0;
            transform: translateY(100px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }
        
        .show {
            opacity: 1;
            transform: translateY(0);
        }
        
        
        
        /* ESTILOS DE EQUIPO */
        .team-container {
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 15px;
            /* height: 100vh; */
            overflow: hidden; 
            position: relative;
            z-index: 3;
            padding: 20px;
            margin-top: 150px;
        }
        
        .team-heading {
            margin-bottom: 5rem; 
        }
        
        .team-badge {
            display: inline-block;
            border: 1px solid #000;
            border-radius: 999px;
            padding: 0.5rem 2rem;
        }
        
        .team-members {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
        }
        
        /* Estilos del miembro del equipo */
        .team-member {
            position: relative;
            display: inline-block;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            flex: 1 1 calc(25% - 2rem); /* Ajuste del tamaño para 4 imágenes por fila */
        }
        
        .team-member:hover {
            transform: translateY(-10px);
        }
        
        .team-member img {
            width: 100%;
            height: auto;
        }
        
        .member-info {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.5); 
            backdrop-filter: blur(10px);
            color: white;
            text-align: center;
            padding: 10px; 
            opacity: 0; 
            transition: opacity 0.3s; 
        }
        
        .team-member:hover .member-info {
            opacity: 1; 
        }
        
        .member-info h5 {
            margin-bottom: 1rem;
        }
        
        .department {
            color: #4e6028; 
            font-weight: bold;
        }
        
        
        /* Imágenes de fondo */
        .background-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover; /* Ajusta la imagen para cubrir todo el contenedor */
            z-index: 1; /* Asegura que esté por debajo de la imagen de primer plano */
            transition: top 0.3s; /* Transición suave para el movimiento */
        }
        
        .background-image2 {
            position: absolute;
            top: 350;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover; /* Ajusta la imagen para cubrir todo el contenedor */
            z-index: 1; /* Asegura que esté por debajo de la imagen de primer plano */
            transition: top 0.3s; /* Transición suave para el movimiento */
        }
        
        .background-image3 {
            position: absolute;
            top: 900;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover; /* Ajusta la imagen para cubrir todo el contenedor */
            z-index: 1; /* Asegura que esté por debajo de la imagen de primer plano */
            transition: top 0.3s; /* Transición suave para el movimiento */
        }
        
        #blur-background {
            position: relative;
            z-index: 3;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.2); /* Fondo semitransparente */
            backdrop-filter: blur(10px); /* Aplica el desenfoque al fondo */
            border-radius: 30px; /* Opcional: bordes redondeados */
        }
            </style>

<script src="js/about.js"></script>
<script>const video = document.getElementById("video");
const buttons = document.getElementById("buttons");

let currentLocation = "entrada";

function cambiarEscena(destino) {
  const origen = currentLocation;
  currentLocation = destino;

  const transicion = obtenerVideoTransicion(origen, destino);

  if (!transicion) {
    console.error(`No hay transición definida entre ${origen} y ${destino}`);
    return;
  }

  video.src = transicion.video;
  video.onended = () =>
    mostrarBotones(transicion.opciones, transicion.destinos);
  buttons.innerHTML = "";
  video.play();
}

// Mapa de transiciones: origen -> destino -> { video, opciones, destinos }
const transiciones = {
  entrada: {
    escaparate: {
      video: "videos/entrar.mp4",
      opciones: ["Ir al mostrador", "Ir al arreglo"],
      destinos: ["mostrador", "arreglo"],
    },
  },
  escaparate: {
    mostrador: {
      video: "videos/escaparate_mostrador.mp4",
      opciones: ["Ir al escaparate", "Ir al arreglo"],
      destinos: ["escaparate", "arreglo"],
    },
    arreglo: {
      video: "videos/escaparate_arreglo.mp4",
      opciones: ["Ir al escaparate", "Ir al mostrador", "Ir al almacen"],
      destinos: ["escaparate", "mostrador", "almacen"],
    },
  },
  mostrador: {
    escaparate: {
      video: "videos/mostrador_escaparate.mp4",
      opciones: ["Ir al mostrador", "Ir al arreglo"],
      destinos: ["mostrador", "arreglo"],
    },
    arreglo: {
      video: "videos/mostrador_arreglo.mp4",
      opciones: ["Ir al escaparate", "Ir al mostrador", "Ir al almacen"],
      destinos: ["escaparate", "mostrador", "almacen"],
    },
  },
  arreglo: {
    almacen: {
      video: "videos/arreglo_almacen.mp4",
      opciones: ["Ir al arreglo"],
      destinos: ["arreglo"],
    },
    mostrador: {
      video: "videos/arreglo_mostrador.mp4",
      opciones: ["Ir al escaparate", "Ir al arreglo"],
      destinos: ["escaparate", "arreglo"],
    },
    escaparate: {
      video: "videos/arreglo_escaparate.mp4",
      opciones: ["Ir al mostrador", "Ir al arreglo"],
      destinos: ["mostrador", "arreglo"],
    },
  },
  almacen: {
    arreglo: {
      video: "videos/almacen_arreglo.mp4",
      opciones: ["Ir al escaparate", "Ir al mostrador", "Ir al almacen"],
      destinos: ["escaparate", "mostrador", "almacen"],
    },
  },
};

function obtenerVideoTransicion(origen, destino) {
  return transiciones[origen]?.[destino] || null;
}

function mostrarBotones(textos, destinos) {
  buttons.innerHTML = "";
  for (let i = 0; i < textos.length; i++) {
    const btn = document.createElement("button");
    btn.textContent = textos[i];
    btn.onclick = () => cambiarEscena(destinos[i]);
    buttons.appendChild(btn);
  }
}

// Inicia automáticamente
window.addEventListener("load", () => {
  cambiarEscena("escaparate"); // entra automáticamente desde "entrada"
});

</script>
</html>


