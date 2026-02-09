<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <style>
      .loader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #5d9469;
        transition: opacity 0.75s, visibility 0.75s;
        z-index: 9999;
      }

      .loader--hidden {
        opacity: 0;
        visibility: hidden;
      }

      .loader::after {
        content: "";
        width: 75px;
        height: 75px;
        border: 5px solid #dddddd;
        border-top-color: #009578;
        border-radius: 50%;
        animation: loading 0.75s ease infinite;
        position: relative;
        z-index: 1;
      }

      .loader::before {
        content: "";
        position: absolute;
        width: 45px; /* tamaño de la imagen dentro del loader */
        height: 45px;
        background-image: url("img/logos/icon.png");
        background-size: contain;
        background-repeat: no-repeat;
        background-position: center;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 2;
      }

      @keyframes loading {
        from {
          transform: rotate(0turn);
        }
        to {
          transform: rotate(1turn);
        }
      }
    </style>
  </head>
  <body>
    <div class="loader"></div>

    <script>
      window.addEventListener("load", () => {
        const loader = document.querySelector(".loader");

        loader.classList.add("loader--hidden");

        loader.addEventListener("transitionend", () => {
          document.body.removeChild(loader);
        });
      });
    </script>
  </body>
</html>
