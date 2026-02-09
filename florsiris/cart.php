<?php
@include 'config.php';
@include 'includes/loader.php';
include("includes/a_config.php");

// Verificar el inicio de sesión
session_start();
if (!isset($_SESSION['id_usuario'])) {
   // Redirigir al usuario a la página de inicio de sesión si no ha iniciado sesión
   header('Location: login.php');
   exit;
}

// Eliminar un producto del carrito
if (isset($_GET['remove'])) {
   $remove_id = $_GET['remove'];

   // Eliminar el producto del carrito
   $delete_query = mysqli_query($conexion, "DELETE FROM cart WHERE id_cart = '$remove_id'");

   if (!$delete_query) {
      // Manejar el error si la eliminación falla
      echo "Error: No se pudo eliminar el producto del carrito.";
   } else {
      // Redirigir de vuelta al carrito después de la eliminación
      header('Location: cart.php');
      exit;
   }
}

// Eliminar todos los productos del carrito
if (isset($_GET['delete_all'])) {
   // Eliminar todos los productos del carrito para el usuario actual
   $delete_all_query = mysqli_query($conexion, "DELETE FROM cart WHERE id_pedido IN (SELECT id_pedido FROM pedidos WHERE id_usuario = '{$_SESSION['id_usuario']}')");

   if (!$delete_all_query) {
      // Manejar el error si la eliminación falla
      echo "Error: No se pudo eliminar todos los productos del carrito.";
   } else {
      // Redirigir de vuelta al carrito después de la eliminación
      header('Location: cart.php');
      exit;
   }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>shopping cart</title>

   <?php include("includes/navigation.php");?>
   <?php include("includes/head-tag-contents.php");?>

    <!-- custom css file link  -->
    <link rel="stylesheet" href="general-style/styles.css">
    <link rel="stylesheet" href="general-style/styles-productos.css">
    
</head>

<body>

   S

   <div class="container">

   

      <section class="shopping-cart">

         <table>

            <thead>
               <th>Imagen</th>
               <th>Nombre</th>
               <th>Precio</th>
               <th>Cantidad</th>
               <th>Precio Total</th>
               <th>Acción</th>
            </thead>

            <tbody>

               <?php
               // Obtener el id_usuario actual de la sesión
               $id_usuario = $_SESSION['id_usuario'];

               // Consulta SQL para obtener los productos en el carrito del usuario actual
               $select_cart = mysqli_query(
                  $conexion,
                  "SELECT cart.*, productos.nombre, productos.imagen, productos.precio 
             FROM `cart` 
             JOIN `pedidos` ON cart.id_pedido = pedidos.id_pedido 
             JOIN `productos` ON cart.id_producto = productos.id_producto 
             WHERE pedidos.id_usuario = '$id_usuario' AND `pedidos`.estado = 'Activo'"
               );

               $grand_total = 0;
               if (mysqli_num_rows($select_cart) > 0) {
                  while ($fetch_cart = mysqli_fetch_assoc($select_cart)) {
                     // Otros datos del producto...
                     $id_cart = $fetch_cart['id_cart'];
                     $precio_unitario = $fetch_cart['precio'];
                     $cantidad = $fetch_cart['cantidad'];

                     // Manejar la actualización de la cantidad si se envió el formulario
                     if (isset($_POST['update_update_btn']) && $_POST['update_quantity_id'] == $id_cart) {
                        $nueva_cantidad = $_POST['update_quantity'];
                        // Actualizar la cantidad en la base de datos
                        $update_query = mysqli_query($conexion, "UPDATE cart SET cantidad = '$nueva_cantidad' WHERE id_cart = '$id_cart'");
                        if (!$update_query) {
                           // Manejar el error si la actualización falla
                           echo "Error: No se pudo actualizar la cantidad del producto.";
                        } else {
                           // Redirigir de vuelta al carrito después de la actualización
                           echo "<script>window.location.href='cart.php';</script>";
                           exit;
                        }
                     }

                     // Calcular el precio total del producto
                     $precio_total_producto = $precio_unitario * $cantidad;
                     // Añadir el precio total del producto al precio total general del carrito
                     $grand_total += $precio_total_producto;

                     // Mostrar los datos del producto en la tabla del carrito
               ?>

                     <tr>
                        <td><img src="uploaded_img/<?php echo $fetch_cart['imagen']; ?>" height="100" alt=""></td>
                        <td><?php echo $fetch_cart['nombre']; ?></td>
                        <td><?php echo number_format($precio_unitario); ?>€</td>
                        <td>
                           <form action="" method="post">
                              <input type="hidden" name="update_quantity_id" value="<?php echo $id_cart; ?>">
                              <input type="number" name="update_quantity" min="1" value="<?php echo $cantidad; ?>">
                              <input type="submit" value="Actualizar" name="update_update_btn">
                           </form>
                        </td>
                        <td><?php echo number_format($precio_total_producto); ?>€</td>
                        <td><a href="cart.php?remove=<?php echo $id_cart; ?>" onclick="return confirm('¿Eliminar producto del carrito?')" class="delete-btn"> <i class="fas fa-trash"></i> Eliminar</a></td>
                     </tr>

               <?php
                  }
               }
               ?>

               <tr class="table-bottom">
                  <td><a href="checkout.php" class="option-btn" style="margin-top: 0;"<?= ($grand_total > 1) ? '' : 'disabled'; ?>>Realizar Pedido</a></td>
                  <td colspan="3">Total</td>
                  <td><?php echo number_format($grand_total); ?>€</td>
                  <td><a href="cart.php?delete_all" onclick="return confirm('¿Estás seguro de eliminar todos los productos?');" class="delete-btn"> <i class="fas fa-trash"></i> Eliminar todo</a></td>
               </tr>

            </tbody>

         </table>

         <div class="checkout-btn">
            <a href="productos.php" class="btn" >Continuar la compra</a>
         </div>

      </section>

   </div>

   <!-- custom js file link  -->
   <script src="js/script.js"></script>

</body>

<style>

body {
    background-image: url('img/fondos/collageabout2.png');
    background-image: url('img/fondos/collageabout3.png');
    background-color: rgba(221, 230, 202, 1);
    background-size: cover;
    background-repeat: no-repeat;
    background-position: top;
    height: 100vh;
    margin: 0;
    display: flex;
    justify-content: flex-end; /* Align to the right */
    align-items: center; /* Center vertically */
    font-family: 'Montserrat';
}
	
a {
	text-decoration: none;
	}

/* TABLA DEL CARRITO */
.shopping-cart table {
    text-align: center;
    width: auto;
    max-width: 100%;
    overflow-x: auto; /* Añadido para desplazamiento horizontal */
    padding: 1rem; /* Ajustado el padding */
    background-image: url('churritos/imagen.jpg');
    border-radius: 20px;
}

/* CABECERA DE TABLA DE CARRITO */
.shopping-cart table thead th {
    padding: 1.5rem;
    font-size: 2rem;
    color: white;
    background-color: rgba(161, 171, 140, 1);
}

/* LINEA DE ABAJO DE LA CABECERA */
.shopping-cart table tr td {
    padding: 1.5rem;
    font-size: 2rem;
    color: black;
    background-color: white;
}

/* NUMERO DE FLORES */
.shopping-cart table input[type="number"] {
    padding: 1rem 2rem;
    font-size: 2rem;
    color: black;
    width: 10rem;
}

/* BOTON DE ENVIAR */
.shopping-cart table input[type="submit"] {
    padding: .5rem 1.5rem;
    cursor: pointer;
    font-size: 2rem;
    background-color: blue;
    color: white;
}

.shopping-cart table input[type="submit"]:hover {
    background-color: black;
}

/* BARRA DEL FINAL CARRITO */
.shopping-cart table .table-bottom {
    background-color: black;
}

/* BOTON CONTINUAR CON EL PAGO */
.shopping-cart .checkout-btn {
    text-align: center;
    margin-top: 1rem;
    
}

.shopping-cart .checkout-btn a {
    display: inline-block;
    width: auto;
    background-color:rgba(161, 171, 140, 1);
}

.shopping-cart .checkout-btn a.disabled {
    pointer-events: none;
    opacity: .5;
    user-select: none;
    background-color: blue;
}

/* Estilos para pantallas pequeñas */
@media only screen and (max-width: 768px) {
    /* Cambia el tamaño de la tabla para adaptarse a pantallas móviles */
    .shopping-cart table {
        padding: 0.5rem;
    }
    
    /* Reduce el tamaño del texto y el padding para pantallas móviles */
    .shopping-cart table thead th,
    .shopping-cart table tr td,
    .shopping-cart table input[type="number"],
    .shopping-cart table input[type="submit"] {
        font-size: 1.5rem;
        padding: 1rem;
    }
}
</style>

</html>