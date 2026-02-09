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
   <title>Coronas</title>

   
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

            <?php
            $select_products = mysqli_query($conexion, "SELECT * FROM `productos` WHERE tipo = 'Coronas'");
            if (mysqli_num_rows($select_products) > 0) {
               while ($fetch_product = mysqli_fetch_assoc($select_products)) {
            ?>

                  <form action="" method="post">
                     <div class="box">
                        <img src="uploaded_img/<?php echo $fetch_product['imagen']; ?>" alt="">
                        <h3><?php echo $fetch_product['nombre']; ?></h3>
                        <div class="price"><?php echo $fetch_product['precio']; ?> €</div>
                        <input type="hidden" name="product_id" value="<?php echo $fetch_product['id_producto']; ?>">
                        <input type="hidden" name="product_name" value="<?php echo $fetch_product['nombre']; ?>">
                        <input type="hidden" name="product_price" value="<?php echo $fetch_product['precio']; ?>">
                        <input type="hidden" name="product_image" value="<?php echo $fetch_product['imagen']; ?>">
                        <?php if (isset($_SESSION['nombre_usuario'])) { ?>
                           <input type="submit" class="btn" value="Añadir" name="add_to_cart">
                        <?php } ?>
                     </div>
                  </form>

            <?php
               }
            }
            ?>

         </div>

      </section>

   </div>

   <!-- custom js file link  -->
   <script src="js/script.js"></script>
<?php include("includes/footer.php");?>
</body>

</html>

<style>
	body{
            font-family:'Montserrat', sans-serif ;
            margin-top:15rem;
        }
</style>