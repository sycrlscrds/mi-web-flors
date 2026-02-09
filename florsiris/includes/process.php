<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Proceso de Floristería</title>
    <style>
      body {
        font-family: Arial, sans-serif;
        background: #fff8f5;
      }

      h2 {
        text-align: center;
        margin-bottom: 100px;
        color: rgba(161, 171, 140, 1);
        font-size: 50px;
      }

      .process-container {
        position: relative;
        max-width: 1000px;
        margin: 0 auto;
        margin-top: 150px;
        margin-bottom: 150px;
      }

      .process-bar {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        position: relative;
        padding: 40px 0;
      }

      .process-bar::before {
        content: "";
        position: absolute;
        top: 135px;
        left: 5%;
        right: 5%;
        height: 4px;
        background-color: rgba(161, 171, 140, 1);
        z-index: 0;
      }

      .step {
        position: relative;
        text-align: center;
        cursor: pointer;
        z-index: 1;
        flex: 1;
      }

      .step img {
        width: 60px;
        height: 60px;
        object-fit: contain;
        margin-bottom: 10px;
        transform: scale(0.8);
        filter: grayscale(100%) brightness(0.8);
        transition: transform 0.4s ease, filter 0.4s ease;
      }

      .step:hover img {
        transform: scale(1);
        filter: grayscale(0%) brightness(1);
      }

      .step-icon {
        width: 50px;
        height: 50px;
        background-color: rgba(221, 230, 202, 1);
        color: white;
        border-radius: 50%;
        font-size: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 5px;
        transition: background-color 0.3s ease;
      }

      .step:hover .step-icon {
        background-color: rgba(161, 171, 140, 1);
      }

      .step-name {
        font-weight: bold;
        font-size: 14px;
        margin-top: 15px;
      }

      .tooltip {
        position: absolute;
        top: 200px;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(255, 255, 255, 0.2);
        color: #333;
        padding: 10px 15px;
        border-radius: 12px;
        width: 220px;
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        opacity: 0;
        transition: opacity 0.4s ease;
        pointer-events: none;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        font-size: 15px;
      }

      .step:hover .tooltip {
        opacity: 1;
        pointer-events: auto;
      }

      @media (max-width: 768px) {
        .process-bar {
          flex-direction: column;
          gap: 60px;
        }

        .process-bar::before {
          display: none;
        }

        .tooltip {
          top: 60px;
          left: 100%;
          transform: translateX(10px);
        }
      }
    </style>
  </head>
  <body>

    <div class="process-container">
        <h2>NUESTRO PROCESO PASO A PASO</h2>
        <div class="process-bar">
        <div class="step">
          <img src="img/icons/plant.png" alt="Recogida" />
          <div class="step-icon">+</div>
          <div class="step-name">Recogida</div>
          <div class="tooltip">
            Seleccionamos cuidadosamente las flores frescas de proveedores
            locales.
          </div>
        </div>
        <div class="step">
          <img src="img/icons/classification.png" alt="Clasificación" />
          <div class="step-icon">+</div>
          <div class="step-name">Clasificación</div>
          <div class="tooltip">
            Organizamos las flores por tipo, color y estado para asegurar su
            calidad.
          </div>
        </div>
        <div class="step">
          <img src="img/icons/dessign.png" alt="Diseño" />
          <div class="step-icon">+</div>
          <div class="step-name">Diseño</div>
          <div class="tooltip">
            Nuestros floristas diseñan los ramos con creatividad y cariño.
          </div>
        </div>
        <div class="step">
          <img src="img/icons/delivery.png" alt="Empaquetado" />
          <div class="step-icon">+</div>
          <div class="step-name">Empaquetado</div>
          <div class="tooltip">
            Preparamos cada ramo con cuidado, usando materiales reciclables y
            seguros.
          </div>
        </div>
        <div class="step">
          <img src="img/icons/received.png" alt="Entrega" />
          <div class="step-icon">+</div>
          <div class="step-name">Entrega</div>
          <div class="tooltip">
            Llevamos las flores hasta tu puerta con puntualidad y una sonrisa.
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
