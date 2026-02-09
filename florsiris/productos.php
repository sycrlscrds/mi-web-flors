<?php
include("includes/a_config.php");
@include 'config.php';
@include 'includes/loader.php';

if (isset($_POST['add_to_cart'])) {

   $product_id = $_POST['product_id'];
   $product_name = $_POST['product_name'];
   $product_price = $_POST['product_price'];
   $product_image = $_POST['product_image'];
   $product_quantity = 1;

   session_start();

   // Verificar si el usuario ha iniciado sesión
   if (!isset($_SESSION['id_usuario'])) {
      echo "Error: Usuario no autenticado.";
      exit();
   }

   $id_usuario = $_SESSION['id_usuario'];

   $select_cart = mysqli_query($conexion, "SELECT * FROM `cart` WHERE id_producto = '$product_id' AND id_pedido = (SELECT id_pedido FROM pedidos WHERE id_usuario = '$id_usuario' AND estado = 'Activo' LIMIT 1)");

   if (mysqli_num_rows($select_cart) > 0) {
      $message[] = 'Producto ya añadido al carrito';
   } else {
      $query = "SELECT id_pedido FROM pedidos WHERE id_usuario = '$id_usuario' AND estado = 'Activo'";
      $result = mysqli_query($conexion, $query);

      if (!$result) {
         // Manejar el error de la consulta
         echo "Error: No se pudo ejecutar la consulta.";
      } else {
         if (mysqli_num_rows($result) == 0) {
            // No hay pedidos activos, insertar uno nuevo
            // Obtener la dirección de entrega del usuario
            $direccionEntrega_query = mysqli_query($conexion, "SELECT direccion1 FROM usuarios WHERE id_usuario = '$id_usuario'");
            $direccionEntrega_row = mysqli_fetch_assoc($direccionEntrega_query);
            $direccionEntrega = $direccionEntrega_row['direccion1'];

            $insert_pedido = mysqli_query($conexion, "INSERT INTO pedidos (id_usuario, estado, direccionEntrega) VALUES ('$id_usuario', 'Activo', '$direccionEntrega')");

            if ($insert_pedido) {
               // Obtener el id_pedido insertado
               $id_pedido = mysqli_insert_id($conexion);

               if ($id_pedido) {
                  // Almacenar id_pedido en la sesión
                  $_SESSION['id_pedido'] = $id_pedido;
               } else {
                  // Manejar el error: no se pudo obtener el último ID insertado
                  echo "Error: No se pudo obtener el último ID insertado.";
               }
            } else {
               // Manejar el error de la inserción
               echo "Error: No se pudo insertar el pedido.";
            }
         } else {
            // Si ya existe un pedido activo, obtener el id_pedido y almacenarlo en la sesión
            $row = mysqli_fetch_assoc($result);
            $_SESSION['id_pedido'] = $row['id_pedido'];
         }
      }

      $id_pedido = $_SESSION['id_pedido'];

      // Insertar producto en el carrito
      $insert_product = mysqli_query($conexion, "INSERT INTO cart (id_producto, id_pedido, precio, imagen, cantidad) VALUES ('$product_id', '$id_pedido', '$product_price', '$product_image', '$product_quantity')");

      if ($insert_product) {
         $message[] = 'Producto añadido al carrito con éxito';
      } else {
         // Manejar el error de la inserción en el carrito
         echo "Error: No se pudo añadir el producto al carrito.";
      }
   }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Productos</title>
   <script
      type="module"
      src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"
    ></script>
  <style>
      #modal {
        position: fixed;
        z-index: 1000;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 50vw;
        height: 80vh;
        /* background: rgba(0, 0, 0, 0.9); */
        background: rgb(162, 188, 106);
        padding: 20px;
        border-radius: 10px;
        box-sizing: border-box;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.5s ease, visibility 0.5s ease;
      }

      #modal.show {
        opacity: 1;
        visibility: visible;
      }

      #close-btn {
        position: absolute;
        top: 10px;
        right: 15px;
        font-size: 30px;
        color: white;
        cursor: pointer;
      }

      model-viewer {
        width: 80%;
        height: 80%;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
      }
    </style>
   <?php include("includes/navigation.php");?>
   <?php include("includes/head-tag-contents.php");?>

    <!-- custom css file link  -->
    <link rel="stylesheet" href="general-style/styles.css">
    <link rel="stylesheet" href="general-style/productos.css">
 

</head>

<body>

   <?php
   if (isset($message)) {
      foreach ($message as $message) {
         echo '<div class="message"><span>' . $message . '</span> <i class="fas fa-times" onclick="this.parentElement.style.display = `none`;"></i> </div>';
      }
   }
   ?>


   <div class="container">
      <section class="products">
         <div class="box-container">
            <div class="box"><a href="ramos.php" style="text-decoration: none">
               <img src="uploaded_img/Frame-1.jpg" alt="">
               <h3>Ramos</h3></a>
               <button onclick="openModel('models/ramo.glb')">Visualizar</button>
            </div>
            <div class="box"><a href="coronas.php" style="text-decoration: none">
               <img src="uploaded_img/Frame2.jpg" alt="">
               <h3>Coronas</h3></a>
               <button onclick="openModel('models/prueba2.glb')">Visualizar</button>
            </div>
            <div class="box"><a href="flores.php" style="text-decoration: none">
               <img src="uploaded_img/Frame3.jpg" alt="">
               <h3>Flores</h3></a>
               <button onclick="openModel('models/flor.glb')">Visualizar</button>
            </div>
            <div id="modal">
      <span id="close-btn" onclick="closeModal()">✖</span>
      <model-viewer
        id="modelViewer"
        src=""
        alt="Modelo 3D"
        auto-rotate
        camera-controls
        background-color="#000000"
      ></model-viewer>
    </div>
      </section>
   </div>

   <h1 class="titulo-quiz">💐 Encuentra el producto floral ideal para ti 💐</h1>

  <div id="quiz">
    <div class="question active" data-question="1">
      <h2>¿Qué estación del año prefieres?</h2>
      <div class="options">
        <div class="option" data-answer="primavera">
          <img src="images/primavera.jpg" alt="Primavera">
          <p>Primavera</p>
        </div>
        <div class="option" data-answer="verano">
          <img src="images/verano.jpg" alt="Verano">
          <p>Verano</p>
        </div>
        <div class="option" data-answer="otoño">
          <img src="images/otoño.jpg" alt="Otoño">
          <p>Otoño</p>
        </div>
        <div class="option" data-answer="invierno">
          <img src="images/invierno.jpg" alt="Invierno">
          <p>Invierno</p>
        </div>
      </div>
    </div>

    <div class="question" data-question="2">
      <h2>¿Qué estilo te define mejor?</h2>
      <div class="options">
        <div class="option" data-answer="romántico">
          <img src="images/romantico.jpg" alt="Romántico">
          <p>Romántico</p>
        </div>
        <div class="option" data-answer="moderno">
          <img src="images/moderno.avif" alt="Moderno">
          <p>Moderno</p>
        </div>
        <div class="option" data-answer="rústico">
          <img src="images/rustico.avif" alt="Rústico">
          <p>Rústico</p>
        </div>
        <div class="option" data-answer="creativo">
          <img src="images/creativo.jpg" alt="Creativo">
          <p>Creativo</p>
        </div>
      </div>
    </div>
  </div>

  <div id="result">
    <h2>Tu ramo ideal es...</h2>
    <p id="result-text"></p>
    <img id="result-img" src="" alt="Ramo ideal">
  </div>

<!-- custom js file link  -->
<script src="js/script.js"></script>
<script>
      const modal = document.getElementById("modal");
      const viewer = document.getElementById("modelViewer");

      function openModel(src) {
        modal.classList.remove("show"); // Asegura que esté oculto mientras se carga
        viewer.src = ""; // Vaciar para evitar el destello
        viewer.removeEventListener("load", onModelLoaded); // Evitar múltiples listeners

        viewer.addEventListener("load", onModelLoaded);
        viewer.src = src;
      }

      function onModelLoaded() {
        modal.classList.add("show");
        viewer.removeEventListener("load", onModelLoaded);
      }

      function closeModal() {
        modal.classList.remove("show");
        setTimeout(() => {
          viewer.src = "";
        }, 500); // Igual al tiempo de transición
      }
    </script>
<script>
   const questions = document.querySelectorAll('.question');
const resultDiv = document.getElementById('result');
const resultText = document.getElementById('result-text');
const resultImg = document.getElementById('result-img');

let answers = [];

const results = {
    "primavera-romántico": {
      text: "Un ramo de peonías rosadas con toques de lavanda 💐",
      img: "images/resultado/primavera-romantico.jpg"
    },
    "primavera-moderno": {
      text: "Un ramo minimalista de tulipanes blancos y verdes 🌿",
      img: "images/resultado/primavera-moderno.png"
    },
    "primavera-rústico": {
      text: "Un ramo silvestre con margaritas y manzanilla, estilo campestre 🌼",
      img: "images/resultado/primavera-rustico.jpg"
    },
    "primavera-creativo": {
      text: "Un ramo primaveral lleno de colores y flores exóticas 🎨",
      img: "images/resultado/primavera-creativo.jpg"
    },
  
    "verano-romántico": {
      text: "Un ramo de rosas color melocotón y hortensias suaves 🌺",
      img: "images/resultado/verano-romantico.jpg"
    },
    "verano-moderno": {
      text: "Un ramo limpio y moderno con calas y verdes tropicales ✨",
      img: "images/resultado/verano-moderno.jpg"
    },
    "verano-rústico": {
      text: "Un ramo de flores del campo con un toque playero 🌾",
      img: "images/resultado/verano-rustico.jpg"
    },
    "verano-creativo": {
      text: "Un ramo vibrante con girasoles, dalias y colores vivos ☀️",
      img: "images/resultado/verano-creativo.jpg"
    },
  
    "otoño-romántico": {
      text: "Un ramo otoñal con rosas burdeos y hojas secas 🍷",
      img: "images/resultado/otoño-romantico.png"
    },
    "otoño-moderno": {
      text: "Un ramo sobrio con flores oscuras y verdes estructurados 🖤",
      img: "images/resultado/otoño-moderno.jpg"
    },
    "otoño-rústico": {
      text: "Un ramo silvestre con tonos cálidos y hojas secas 🍁",
      img: "images/resultado/otoño-rustico.jpg"
    },
    "otoño-creativo": {
      text: "Un ramo creativo con crisantemos, calabazas pequeñas y ramas 🌰",
      img: "images/resultado/otoño-creativo.jpg"
    },
  
    "invierno-romántico": {
      text: "Un ramo delicado con rosas blancas y bayas invernales ❄️",
      img: "images/resultado/invierno-romantico.jpg"
    },
    "invierno-moderno": {
      text: "Un ramo elegante con flores blancas y verdes minimalistas ❄️",
      img: "images/resultado/invierno-moderno.jpg"
    },
    "invierno-rústico": {
      text: "Un ramo natural con pino, eucalipto y flores secas de invierno 🌲",
      img: "images/resultado/invierno-rustico.jpg"
    },
    "invierno-creativo": {
      text: "Un ramo invernal con flores azules, ramas de canela y toque navideño 🎄",
      img: "images/resultado/invierno-creativo.jpg"
    }
  };
  

document.querySelectorAll('.option').forEach(option => {
  option.addEventListener('click', () => {
    const answer = option.getAttribute('data-answer');
    const currentQuestion = option.closest('.question');
    const nextQuestion = currentQuestion.nextElementSibling;

    answers.push(answer);

    currentQuestion.classList.remove('active');
    if (nextQuestion && nextQuestion.classList.contains('question')) {
      nextQuestion.classList.add('active');
    } else {
      const key = answers.join('-');
      const result = results[key];

      if (result) {
        resultText.textContent = result.text;
        resultImg.src = result.img;
      } else {
        resultText.textContent = "¡Un ramo personalizado especialmente para ti!";
        resultImg.src = "https://i.imgur.com/V79bbfE.jpg";
      }

      resultDiv.style.display = 'block';
    }
  });
});

</script>
<?php include("includes/footer.php");?>
</body>

</html>

<style>
	body {
		font-family:'Montserrat', sans-serif ;
            margin-top:15rem;
	}
   body {
    text-align: center;
    /* padding: 20px; */
  }

  button {
    width: 100px;
    height: 40px;
    border-radius: 30px;
    border: none;
    color: white;
    background-color: rgb(166, 176, 143);
  }

  .titulo-quiz {
   margin-top: 10%;
  }
  
  h1 {
    color: #d16b86;
  }
  
  .question {
    display: none;
  }
  
  .question.active {
    display: block;
  }
  
  .options {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    margin-top: 20px;
  }
  
  .option {
    margin: 10px;
    cursor: pointer;
    border: 2px solid transparent;
    transition: border 0.3s;
    width: 300px;
    border-radius: 10px;
  }
  
  .option img {
    width: 100%;
    height: auto;
    border-radius: 10px;
  }
  
  .option:hover {
    border: 2px solid rgb(135, 190, 130);
  }
  
  #result {
    display: none;
    margin-top: 30px;
  }
  
  #result img {
    max-width: 300px;
    border-radius: 10px;
  }
  
</style>