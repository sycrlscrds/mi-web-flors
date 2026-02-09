<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fullscreen Div with Containers</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap">
    <style>
       
        #fullscreen-div {
            width: 100%;
            /* height:100vh; */
            margin-top: 100px;
            margin-bottom: 100px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: left;
            background-image: url(../mar/img/fondos/churritos_bg.png);
            background-size: cover; /* Ajustar a la cubierta */
            background-repeat: no-repeat; /* No repetir */
            background-position: center; /* Ubicar en el centro */
        }

        .container {
            position: relative;
            width: 10%; /* Ancho general de los contenedores */
            height: 300px; /* Altura fija de los contenedores */
            margin: 10px;
            background-color: rgb(185 191 170); /* Color blanco con 50% de opacidad */
            color: #000; /* Color del texto */
            display: flex;
            justify-content: center;
            align-items: center;
            transition: width 0.3s, background-color 0.3s, backdrop-filter 0.3s; /* Transición para suavizar el cambio de tamaño, color y blur */
            border-radius: 30px; /* Bordes redondeados */
            backdrop-filter: blur(7px); /* Aplicar desenfoque del 70% (0.7 * 10px = 7px) */
        }

        .container.active, .container:hover {
            width: 40%; /* Ancho del contenedor activo */
            background-color: rgba(221, 230, 202, 0.8); /* Color blanco con 50% de opacidad */
            backdrop-filter: blur(7px); /* Asegurar que el desenfoque se mantenga */
        }

        .container-wrapper {
            display: flex;
            /* width: 100%;
            margin-top:150px;
            margin-left:100px; */
            justify-content: center;
            align-items: center;
        }

        .container-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            border-radius: inherit; /* Heredar el borde redondeado del contenedor */
            display: none; /* Ocultar la imagen por defecto */
        }

        .container.active .container-image {
            display: block; /* Mostrar la imagen cuando el contenedor esté activo */
        }

        .container-content {
            opacity: 0;
            visibility: hidden;
            text-align: center;
            z-index: 1; 
            margin: 2rem;
        }

        .container.active .container-content {
            opacity: 1;
            visibility: visible;
        }

        .container-content.fade-in {
            opacity: 1;
            visibility: visible;
            transition: opacity 4s ease, visibility 4s ease;
        }

        .container-content.fade-out {
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.1s ease, visibility 0.1s ease;
        }

        .container-content h2 {
            margin: 0;
            font-size: 2.5rem;
            font-family: 'Montserrat', sans-serif;
        }

        .container-content p {
            margin: 1rem ;
            font-size: 1.5rem;
            font-family: 'Montserrat', sans-serif;
        }
        
    </style>
</head>
<body>
    <div id="fullscreen-div">
        <div class="container-wrapper">
            <div class="container">
                <div class="container-image" style="background-image: url('churritos/img/ramo.png')"></div>
                <div class="container-content">
                    <h2>Celebra las Fallas con Nuestros Exclusivos Ramos de Fallera</h2>
                    <p>En estas Fallas, destaca con nuestros ramos de fallera diseñados especialmente para esta festividad tan emblemática. Cada ramo está elaborado con flores frescas y colores vibrantes que capturan la esencia de las Fallas, haciendo que tu participación en las festividades sea inolvidable. ¡Haz tu pedido hoy y lleva contigo un pedazo de tradición y belleza!</p>
                </div>
            </div>
            <div class="container">
                <div class="container-image" style="background-image: url('churritos/imagen2.jpg')"></div>
                <div class="container-content">
                    <h2>Honra a tus Seres Queridos con Nuestros Arreglos Fúnebres</h2>
                    <p>En el Día de Todos los Santos, recuerda y honra a tus seres queridos con nuestros elegantes arreglos fúnebres. Ofrecemos una amplia variedad de coronas, centros y ramos diseñados con flores frescas y delicadas para expresar tus sentimientos más profundos. Confía en nosotros para ayudarte a rendir homenaje de la manera más bella y respetuosa.</p>
                </div>
            </div>
            <div class="container">
                <div class="container-image" style="background-image: url('churritos/imagen3.jpg')"></div>
                <div class="container-content">
                    <h2>Flores Perfectas para Cada Evento Especial: Bodas, Bautizos y Comuniones</h2>
                    <p>Haz que tus eventos más importantes sean inolvidables con nuestras flores exquisitas. Ya sea una boda, bautizo o comunión, creamos arreglos florales personalizados que añaden un toque de elegancia y belleza a tu celebración. Desde ramos de novia hasta centros de mesa, nuestro equipo de expertos se asegura de que cada detalle floral sea perfecto.</p>
                </div>
            </div>
            <div class="container active">
                <div class="container-image" style="background-image: url('../mar/img/fotos/ramo.png')"></div>
                <div class="container-content">
                    <h2>Sorprende en el Día de la Madre y Otros Festivos con Nuestros Arreglos Florales</h2>
                    <p>Celebra el Día de la Madre, cumpleaños y otros festivos con nuestros maravillosos arreglos florales. Cada uno de nuestros diseños está hecho con amor y cuidado, utilizando las flores más frescas para asegurar que cada ocasión sea especial. Desde ramos vibrantes hasta elegantes centros de mesa, tenemos la flor perfecta para cada celebración. ¡Haz tu pedido y alegra el día de alguien especial!</p>
                </div>
            </div> <!-- Contenedor activo -->
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const containers = document.querySelectorAll('.container');

            containers.forEach(container => {
                container.addEventListener('mouseenter', function() {
                    containers.forEach(c => c.classList.remove('active')); // Remove active class from all containers
                    this.classList.add('active'); // Add active class to the hovered container
                });
            });
        });
    </script>
    <script>
document.querySelectorAll('.container').forEach(container => {
    container.addEventListener('mouseenter', () => {
        const content = container.querySelector('.container-content');
        content.classList.remove('fade-out');
        content.classList.add('fade-in');
    });

    container.addEventListener('mouseleave', () => {
        const content = container.querySelector('.container-content');
        content.classList.remove('fade-in');
        content.classList.add('fade-out');
    });
});
</script>

</body>
</html>
