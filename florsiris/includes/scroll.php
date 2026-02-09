<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Scroll Infinito de Imágenes</title>
    <style>

      .carousel {
        width: 100vw;
        height: 75px;
        overflow: hidden;
        position: relative;
        padding: 5px;
        border-top: 3px solid #8cab63;
        border-bottom: 3px solid #8cab63;
      }

      .carousel-track {
        height: 100%;
        display: flex;
        animation: scroll 80s linear infinite;
        width: max-content;
      }

      .carousel-track img {
        height: 100%;
        width: auto;
        margin-right: 10px;
        object-fit: cover;
      }

      .carousel-track img[src="img/logos/flors_iris.png"] {
        filter: brightness(0) saturate(100%) invert(74%) sepia(21%)
          saturate(421%) hue-rotate(35deg) brightness(91%) contrast(87%);
      }

      @keyframes scroll {
        0% {
          transform: translateX(0%);
        }
        100% {
          transform: translateX(-50%);
        }
      }
    </style>
  </head>
  <body>
    <div class="carousel">
      <div class="carousel-track">
        <!-- Imágenes originales -->
        <img src="img/logos/flors_iris.png" alt="1" />
        <img src="img/logos/icon.png" alt="1" />
        <img src="img/logos/flors_iris.png" alt="1" />
        <img src="img/logos/icon.png" alt="1" />
        <img src="img/logos/flors_iris.png" alt="1" />
        <img src="img/logos/icon.png" alt="1" />
        <img src="img/logos/flors_iris.png" alt="1" />
        <img src="img/logos/icon.png" alt="1" />
        <img src="img/logos/flors_iris.png" alt="1" />
        <img src="img/logos/icon.png" alt="1" />
        <img src="img/logos/flors_iris.png" alt="1" />
        <img src="img/logos/icon.png" alt="1" />

        <!-- Duplicadas para scroll infinito -->
        <img src="img/logos/flors_iris.png" alt="1" />
        <img src="img/logos/icon.png" alt="1" />
        <img src="img/logos/flors_iris.png" alt="1" />
        <img src="img/logos/icon.png" alt="1" />
        <img src="img/logos/flors_iris.png" alt="1" />
        <img src="img/logos/icon.png" alt="1" />
        <img src="img/logos/flors_iris.png" alt="1" />
        <img src="img/logos/icon.png" alt="1" />
        <img src="img/logos/flors_iris.png" alt="1" />
        <img src="img/logos/icon.png" alt="1" />
        <img src="img/logos/flors_iris.png" alt="1" />
        <img src="img/logos/icon.png" alt="1" />
      </div>
    </div>
  </body>
</html>
