<?php
@include 'config.php';
@include 'includes/loader.php';
include("includes/a_config.php");
session_start();

if (isset($_POST['order_btn'])) {
    $cart_query = mysqli_query($conexion, "SELECT cart.*, productos.nombre, productos.precio 
                                           FROM `cart`
                                           JOIN `productos` ON cart.id_producto = productos.id_producto");

    $price_total = 0;
    $product_name = [];
    $total_products = 0;

    if (mysqli_num_rows($cart_query) > 0) {
        while ($product_item = mysqli_fetch_assoc($cart_query)) {
            $product_name[] = $product_item['nombre'] . ' (' . $product_item['cantidad'] . ') ';
            $product_price = number_format($product_item['precio'] * $product_item['cantidad'], 2);
            $price_total += $product_price;
            $total_products += $product_item['cantidad'];
        }
    }

    $total_product = implode(', ', $product_name);
    $id_usuario = $_SESSION['id_usuario'];
    $fecha_entrega = $_POST['fecha_entrega'];

    $update_order_status_query = mysqli_query($conexion, "UPDATE `pedidos` SET estado = 'Pendiente', fechaEntrega = '$fecha_entrega' WHERE id_usuario = '$id_usuario' AND estado = 'Activo'");
    $update_order_totals_query = mysqli_query($conexion, "UPDATE `pedidos` SET cantidadProductos = '$total_products', precioTotal = '$price_total' WHERE id_usuario = '$id_usuario' AND estado = 'Pendiente'");

    // Establecer una variable de sesión para mostrar el popup
    $_SESSION['pedido_realizado'] = true;

    // Redirigir a index.php
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>checkout</title>

   <?php include("includes/navigation.php");?>
   <?php include("includes/head-tag-contents.php");?>

    <!-- custom css file link  -->
    <link rel="stylesheet" href="general-style/styles.css">
    <link rel="stylesheet" href="general-style/styles-productos.css">
    

</head>

<body>
<div class="container">

<section class="checkout-form">
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">

        <div class="display-order">
            <?php
            $id_usuario = $_SESSION['id_usuario'];
            $grand_total = 0;
            $stmt = $conexion->prepare("SELECT cart.*, productos.nombre 
                                        FROM `cart`
                                        JOIN `productos` ON cart.id_producto = productos.id_producto
                                        JOIN `pedidos` ON cart.id_pedido = pedidos.id_pedido
                                        WHERE `pedidos`.estado = 'Activo' AND pedidos.id_usuario = ?");
            $stmt->bind_param("i", $id_usuario);
            $stmt->execute();
            $result = $stmt->get_result();
            $total = 0;

            if ($result->num_rows > 0) {
                while ($fetch_cart = $result->fetch_assoc()) {
                    $total_price = number_format($fetch_cart['precio'] * $fetch_cart['cantidad'], 2);
                    $grand_total = $total += $total_price;
            ?>
                    <span><?php echo htmlspecialchars($fetch_cart['nombre']); ?> (<?php echo htmlspecialchars($fetch_cart['cantidad']); ?>)</span>
            <?php
                }
            } else {
                echo "<div class='display-order'><span>¡Tu carrito está vacío!</span></div>";
            }
            ?>
            <span class="grand-total"> Precio total: <?php echo $grand_total; ?>€</span>
        </div>

        <label for="fecha_entrega">Fecha de Entrega:</label>
        <input type="date" name="fecha_entrega" id="fecha_entrega" required>

        <input type="submit" value="Realizar pedido" name="order_btn" class="btn">
    </form>
</section>

</div>

<!-- custom js file link -->
<script src="js/script.js"></script>
</body>

<style>
/* CHECKOUT */

body {
    background-image: url('img/fondos/churritos_bg.png');
    background-color: rgba(221, 230, 202, 1);
    background-size: cover;
    background-repeat: no-repeat;
    background-position: top;
    height: 100vh;
    margin: 0;
    display: flex;
    justify-content: center; /* Align to the right */
    align-items: center; /* Center vertically */
    font-family: 'Montserrat';
}

.container {
    /* height: 100%; */
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
}

.checkout-form {
    padding: 2rem;
    border-radius: 30px;
    background-color: rgba(255, 255, 255, 0.5);
    width: 50%;
    height: 50%;
    margin: 5rem;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}


/* CAJA DE INFORMACIÓN DENTRO DE CHECKOUT */
.display-order {
    width: 100%;
    height: 80%;
    max-width: 50rem;
    background-color: rgba(255, 255, 255, 0.5);
    border-radius: 30px;
    text-align: center;
    padding: 1.5rem;
    margin-bottom: 2rem;
    box-sizing: border-box;
}

/* INFO DENTRO DE LA CAJA */
.display-order span {
    display: inline-block;
    border: solid 1px;
    border-radius: 30px;
    background-color: rgba(255, 255, 255, 0.5);
    padding: .5rem 1.5rem;
    font-size: 1rem;
    color: black;
    margin: .5rem;
}

.display-order span.grand-total {
    width: 80%;
    background-color: rgba(161, 171, 140, 1);
    color: white;
    padding: 1rem;
    margin-top: 1rem;
}

@media only screen and (max-width: 1000px) {
    .checkout-form {
        width: 80%;
    }
}
</style>

</html>