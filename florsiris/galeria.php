<?php
// Incluir archivo de configuración y verificar sesión
include("includes/a_config.php");
@include 'config.php';
@include 'includes/loader.php';
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <link href="css/reset.css" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galería</title>

    <?php include("includes/navigation.php");?>
    <?php include("includes/head-tag-contents.php");?>
    <link rel="stylesheet" href="general-style/styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <style>
        body {
            font-family:'Montserrat', sans-serif;
            max-width: 100%;
            margin: auto;
            margin-top: 15rem;
            background-color: rgba(221, 230, 202, 1);
        }

        #galeria {
            margin: 2.5rem;
            column-count: 3;
            column-gap: 1rem;
        }

        .tile {
            position: relative;
            margin-bottom: 1rem;
            overflow: hidden;
            border-radius: 30px;
            transform: scale(1);
            transition: all 350ms ease;
        }

        .tile img {
            width: 100%;
            height: auto;
            display: block;
            border-radius: 30px;
            transition: opacity 0.3s ease;
        }

        .img-hover {
            position: absolute;
            top: 0;
            left: 0;
            opacity: 0;
        }

        .tile:hover .img-hover {
            opacity: 1;
        }

        .tile:hover .img-default {
            opacity: 0;
        }

        .btn {
            font-family: 'Montserrat';
            font-size: 1rem;
            text-decoration: none;
            cursor: pointer;
            display: inline-block;
            padding: .5rem 1rem;
            border: none;
            border-radius: 30px;
            background-color: white;
            color: #555;
        }

        .btn:hover,
        .btn.active {
            background-color: #d4d4d4;
            color: #fff;
        }

        .fixed-buttons {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            padding: 10px;
            width: 100%;
            text-align: center;
            z-index: 1000;
            background-color: rgba(255,255,255,0.8);
        }

        @media only screen and (max-width: 1000px) and (max-height: 703px) {
            #galeria {
                margin: 1rem;
            }
        }
    </style>
</head>
<body>
    <div id="galeria">
        <?php
        $imagenes = [
            ['flor', 'flores/flor1.jpg'],
            ['arreglo', 'arreglos/arreglo1.jpg'],
            ['flor', 'flores/flor2.jpg'],
            ['flor', 'flores/flor3.jpg'],
            ['ramo', 'ramos/ramo1.jpg'],
            ['ramo', 'ramos/ramo2.jpg'],
            ['arreglo', 'arreglos/arreglo6.jpg'],
            ['ramo', 'ramos/ramo4.jpg'],
            ['flor', 'flores/flor4.jpg'],
            ['ramo', 'ramos/ramo5.jpg'],
            ['flor', 'flores/flor5.jpg'],
            ['arreglo', 'arreglos/arreglo2.jpg'],
            ['flor', 'flores/flor6.jpg'],
            ['arreglo', 'arreglos/arreglo3.jpg'],
            ['flor', 'flores/flor7.jpg'],
            ['flor', 'flores/flor8.jpg'],
            ['arreglo', 'arreglos/arreglo4.jpg']
        ];

        foreach ($imagenes as $img) {
            $categoria = $img[0];
            $ruta = $img[1];
            $rutaHover = preg_replace('/(\.\w+)$/', '-hover$1', $ruta);
            echo "
            <div class='tile scale-anm $categoria all'>
                <img class='img-default' src='img/galeria/$ruta' alt='' />
                <img class='img-hover' src='img/galeria/$rutaHover' alt='' />
            </div>";
        }
        ?>
    </div>

    <div class="fixed-buttons">
        <button class="btn fil-cat" data-rel="all">Todo</button>
        <button class="btn fil-cat" data-rel="flor">Flores</button>
        <button class="btn fil-cat" data-rel="ramo">Ramos</button>
        <button class="btn fil-cat" data-rel="arreglo">Arreglos florales</button>
    </div>

    <div style="clear:both;"></div>
    <?php include("includes/footer.php");?>
</body>
<script src="js/galeria.js"></script>
</html>
