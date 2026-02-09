<?php include("includes/a_config.php");
@include 'config.php';
@include 'includes/loader.php';

// Incluir archivo de configuración y verificar sesión

session_start();
?>
 
<!DOCTYPE html>
<html>
<head>

	<?php include("includes/head-tag-contents.php");?>
	<?php include("includes/navigation.php");?>

	<!-- custom css file link  -->
	<link rel="stylesheet" href="general-style/styles.css">

</head>
<body>

<div id="pedidoModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <div class="modal-header">¡Éxito!</div>
            <p>Pedido realizado</p>
        </div>
    </div>

    <?php
    if (isset($_SESSION['pedido_realizado'])) {
        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    var modal = document.getElementById('pedidoModal');
                    modal.style.display = 'block';
                });
              </script>";
        unset($_SESSION['pedido_realizado']);
    }
    ?>

<?php include("includes/design-top.php");?>
<?php include("productos-init.php");?>
<?php include("rueda/rueda.php");?>
<?php include("includes/process.php");?>
<?php include("includes/scroll.php");?>
<?php include("includes/churritos.php");?>
<?php include("includes/scroll.php");?>
<?php include("includes/maps.php");?>



<?php include("includes/footer.php");?>


<script>
        document.addEventListener('DOMContentLoaded', function() {
            var modal = document.getElementById('pedidoModal');
            var span = document.getElementsByClassName('close')[0];

            span.onclick = function() {
                modal.style.display = 'none';
            }

            window.onclick = function(event) {
                if (event.target == modal) {
                    modal.style.display = 'none';
                }
            }
        });
    </script>
</body>
<style>
	body{
            font-family:'Montserrat', sans-serif ;
            margin-top:15rem;
        }
    /* Estilos para el modal mensajito en index*/
    .modal {
        display: none;
        position: fixed;
        z-index: 1;
        padding-top: 100px;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgb(0, 0, 0);
        background-color: rgba(0, 0, 0, 0.4);
    }

    .modal-content {
        background-color: #fefefe;
        margin: auto;
        padding: 20px;
        border: 1px solid #888;
        width: 80%;
        max-width: 500px;
        text-align: center;
    }

    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
    }

    .close:hover,
    .close:focus {
        color: black;
        text-decoration: none;
        cursor: pointer;
    }

    .modal-header {
        font-size: 20px;
        margin-bottom: 15px;
    }
</style>
</html>
