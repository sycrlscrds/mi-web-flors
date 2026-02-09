<?php
@include 'config.php';
@include 'includes/loader.php';
include("includes/a_config.php");
session_start();

// Manejar la actualización del estado del pedido
if (isset($_POST['procesar_pedido'])) {
    $id_pedido = $_POST['id_pedido'];
    $update_status = mysqli_query($conexion, "UPDATE `pedidos` SET estado = 'Procesado' WHERE id_pedido = '$id_pedido'");

    if ($update_status) {
        $message[] = 'Pedido procesado con éxito';
    } else {
        $message[] = 'Error al procesar el pedido';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" IE="edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedidos Pendientes</title>

    
   <?php include("includes/navigation.php");?>
   <?php include("includes/head-tag-contents.php");?>

    <!-- custom css file link  -->
    <link rel="stylesheet" href="general-style/styles.css">
    <link rel="stylesheet" href="general-style/styles-productos.css">
 



</head>

<body>

    <div class="container">

        <section class="orders">

            <div class="box-container">

                <?php
                if (isset($message)) {
                    foreach ($message as $msg) {
                        echo '<div class="message"><span>' . $msg . '</span> <i class="fas fa-times" onclick="this.parentElement.style.display = `none`;"></i></div>';
                    }
                }

                $select_orders = mysqli_query($conexion, "SELECT * FROM `pedidos` WHERE estado = 'Pendiente' ORDER BY fecha DESC");

                if (mysqli_num_rows($select_orders) > 0) {
                    while ($fetch_order = mysqli_fetch_assoc($select_orders)) {
                        $id_pedido = $fetch_order['id_pedido'];
                        $id_usuario = $fetch_order['id_usuario'];
                        $select_cart_items = mysqli_query($conexion, "SELECT c.*, p.nombre FROM `cart` c INNER JOIN `productos` p ON c.id_producto = p.id_producto WHERE c.id_pedido = '$id_pedido'");
                        $select_user = mysqli_query($conexion, "SELECT nombre, telefono FROM `usuarios` WHERE id_usuario = '$id_usuario'");
                        $fetch_user = mysqli_fetch_assoc($select_user);
                ?>

                        <div class="box">
                            <h3>Pedido ID: <?php echo $id_pedido; ?></h3>
                            <p>Nombre: <?php echo $fetch_user['nombre']; ?></p>
                            <p>Teléfono: <?php echo $fetch_user['telefono']; ?></p>
                            <p>Fecha de Entrega: <?php echo $fetch_order['fechaEntrega']; ?></p>
                            <p>Estado: <?php echo $fetch_order['estado']; ?></p>
                            <p>Dirección de Entrega: <?php echo $fetch_order['direccionEntrega']; ?></p>
                            <h4>Productos:</h4>
                            <ul>
                                <?php
                                if (mysqli_num_rows($select_cart_items) > 0) {
                                    while ($fetch_item = mysqli_fetch_assoc($select_cart_items)) {
                                        echo '<li>' . $fetch_item['cantidad'] . ' x ' . $fetch_item['nombre'] . ' - <span>' . $fetch_item['precio'] . ' €</span></li>';
                                    }
                                } else {
                                    echo '<li>No hay productos en este pedido.</li>';
                                }
                                ?>
                            </ul>
                            <form action="" method="post">
                                <input type="hidden" name="id_pedido" value="<?php echo $id_pedido; ?>">
                                <button type="submit" name="procesar_pedido" class="process-btn">Marcar como Procesado</button>
                            </form>
                        </div>

                <?php
                    }
                } else {
                    echo '<p class="empty">No hay pedidos pendientes.</p>';
                }
                ?>

            </div>

        </section>

    </div>

    <!-- custom js file link  -->
    <script src="js/script.js"></script>
</body>

<style>
    body{
        font-family:'Montserrat', sans-serif ;
        margin-top:15rem;
        background-image: url('img/fondos/collageabout2.png');
        background-size: cover;
        background-position: center;
        margin-top:15rem;
    }
        .orders .box-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        .orders .box {
            background: rgba(221, 230, 202, 1);
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 20px;
           
        }
        .orders .box h3 {
            margin-bottom: 15px;
            font-size: 1.5rem;
            color: #333;
        }
        .orders .box p {
            margin: 5px 0;
            color: #666;
        }
        .orders .box h4 {
            margin-top: 20px;
            font-size: 1.2rem;
            color: #333;
        }
        .orders .box ul {
            list-style: none;
            padding: 0;
        }
        .orders .box ul li {
            background: #fff;
            margin-bottom: 10px;
            padding: 10px;
            border-radius: 30px;
            border: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .orders .box ul li span {
            font-weight: bold;
            color: #333;
        }
        .empty {
            text-align: center;
            color: #666;
            font-size: 1.2rem;
            margin-top: 20px;
        }
        .process-btn {
            display: block;
            width: 100%;
            padding: 10px;
            background: rgba(161, 171, 140, 1);
            color: #fff;
            text-align: center;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 15px;
            transition: background 0.3s;
        }
        .process-btn:hover {
            background: white;
            color:rgba(161, 171, 140, 1);
        }
    </style>

</html>