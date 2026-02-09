<?php
include("includes/a_config.php");
@include 'config.php';
@include 'includes/loader.php';

if (isset($_POST['add_product'])) {
   $p_name = $_POST['p_name'];
   $p_type = $_POST['p_type'];
   $p_price = $_POST['p_price'];
   $p_image = $_FILES['p_image']['name'];
   $p_image_tmp_name = $_FILES['p_image']['tmp_name'];
   $p_image_folder = 'uploaded_img/' . $p_image;

   $insert_query = mysqli_query($conexion, "INSERT INTO `productos`(nombre, tipo, precio, imagen) VALUES('$p_name', '$p_type', '$p_price', '$p_image')") or die('query failed');

   if ($insert_query) {
      move_uploaded_file($p_image_tmp_name, $p_image_folder);
      $message[] = 'Producto añadido.';
   } else {
      $message[] = 'Error al añadir el producto.';
   }
};

if (isset($_GET['delete'])) {
   $delete_id = $_GET['delete'];
   $delete_query = mysqli_query($conexion, "DELETE FROM `productos` WHERE id_producto = $delete_id ") or die('query failed');
   if ($delete_query) {
      header('location:admin.php');
      $message[] = 'Producto eliminado.';
   } else {
      header('location:admin.php');
      $message[] = 'Error al eliminar el producto.';
   };
};

if (isset($_POST['update_product'])) {
   $update_p_id = $_POST['update_p_id'];
   $update_p_name = $_POST['update_p_name'];
   $update_p_type = $_POST['update_p_type'];
   $update_p_price = $_POST['update_p_price'];
   $update_p_image = $_FILES['update_p_image']['name'];
   $update_p_image_tmp_name = $_FILES['update_p_image']['tmp_name'];
   $update_p_image_folder = 'uploaded_img/' . $update_p_image;

   $update_query = mysqli_query($conexion, "UPDATE `productos` SET nombre = '$update_p_name', tipo = '$update_p_type', precio = '$update_p_price', imagen = '$update_p_image' WHERE id_producto = '$update_p_id'");

   if ($update_query) {
      move_uploaded_file($update_p_image_tmp_name, $update_p_image_folder);
      $message[] = 'Producto actualizado.';
      header('location:admin.php');
   } else {
      $message[] = 'Error al actualizar el producto.';
      header('location:admin.php');
   }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Administrador</title>

   <?php include("includes/navigation.php");?>
   <?php include("includes/head-tag-contents.php");?>

    <!-- custom css file link  -->
    <link rel="stylesheet" href="general-style/styles.css">
    <link rel="stylesheet" href="general-style/styles-productos.css">
    

</head>

<body>

   <?php

   if (isset($message)) {
      foreach ($message as $message) {
         echo '<div class="message"><span>' . $message . '</span> <i class="fas fa-times" onclick="this.parentElement.style.display = `none`;"></i> </div>';
      };
   };

   ?>

 

   <div class="container">

      <section>

         <form action="" method="post" class="add-product-form" enctype="multipart/form-data">
            <h3>Añadir producto</h3>
            <input type="text" name="p_name" placeholder="Nombre del producto" class="box" required>
            <input type="number" name="p_price" min="0" placeholder="Precio del producto" class="box" required>
            <input type="file" name="p_image" accept="image/png, image/jpg, image/jpeg" class="box" required>
            <label for="producto">Tipo de producto:</label>
            <select name="p_type" id="producto">
               <option value="Ramos">Ramos</option>
               <option value="Flores">Flores</option>
               <option value="Coronas">Coronas</option>
            </select>
            <input type="submit" value="Añadir producto" name="add_product" class="btn">
         </form>

      </section>

      <section class="display-product-table">

         <table>

            <thead>
               <th>Imagen</th>
               <th>Producto</th>
               <th>Precio</th>
               <th>Acción</th>
            </thead>

            <tbody>
               <?php

               $select_products = mysqli_query($conexion, "SELECT * FROM `productos`");
               if (mysqli_num_rows($select_products) > 0) {
                  while ($row = mysqli_fetch_assoc($select_products)) {
               ?>

                     <tr>
                        <td><img src="uploaded_img/<?php echo $row['imagen']; ?>" height="100" alt=""></td>
                        <td><?php echo $row['nombre']; ?></td>
                        <td><?php echo $row['precio']; ?>€</td>
                        <td>
                           <a href="admin.php?delete=<?php echo $row['id_producto']; ?>" class="delete-btn" onclick="return confirm('¿Estás seguro de que quieres borrar este registro?');"> <i class="fas fa-trash"></i> Borrar </a>
                           <a href="admin.php?edit=<?php echo $row['id_producto']; ?>" class="option-btn"> <i class="fas fa-edit"></i> Actualizar </a>
                        </td>
                     </tr>

               <?php
                  };
               } else {
                  echo "<div class='empty'>no product added</div>";
               };
               ?>
            </tbody>
         </table>

      </section>

      <section class="edit-form-container">

         <?php

         if (isset($_GET['edit'])) {
            $edit_id = $_GET['edit'];
            $edit_query = mysqli_query($conexion, "SELECT * FROM `productos` WHERE id_producto = $edit_id");
            if (mysqli_num_rows($edit_query) > 0) {
               while ($fetch_edit = mysqli_fetch_assoc($edit_query)) {
         ?>
                  <form action="" method="post" enctype="multipart/form-data">
                     <img src="uploaded_img/<?php echo $fetch_edit['imagen']; ?>" height="200" alt="">
                     <input type="hidden" name="update_p_id" value="<?php echo $fetch_edit['id_producto']; ?>">
                     <input type="text" class="box" required name="update_p_name" value="<?php echo $fetch_edit['nombre']; ?>">
                     <label for="producto">Tipo de producto:</label>
                     <select name="update_p_type" id="producto">
                        <option value="Ramos">Ramos</option>
                        <option value="Flores">Flores</option>
                        <option value="Coronas">Coronas</option>
                     </select>
                     <input type="number" min="0" class="box" required name="update_p_price" value="<?php echo $fetch_edit['precio']; ?>">
                     <input type="file" class="box" required name="update_p_image" accept="image/png, image/jpg, image/jpeg">
                     <input type="submit" value="Actualizar producto" name="update_product" class="btn">
                     <input type="reset" value="Cancelar" id="close-edit" class="option-btn">
                  </form>

         <?php
               };
            };
            echo "<script>document.querySelector('.edit-form-container').style.display = 'flex';</script>";
         };
         ?>

      </section>

   </div>

   <!-- custom js file link  -->
   <script src="js/script.js"></script>
<?php include("includes/footer.php");?>
</body>

<style>
   body{
	   font-family:'Montserrat', sans-serif ;
            margin-top:15rem;
      background-image: url('img/fondos/collage.png');
      background-color:rgba(221, 230, 202, 1);
      background-size: cover;
      background-position: top;
      filter: blur(35);
      margin-top:10rem;
   }
	
	img {
		border-radius: 5px;
	}
   /* FORMULARIO AÑADIR PROODUCTO EN GESTIÓN */

.add-product-form{
   max-width: 50rem;
   background-color: white;
   border-radius: .5rem;
   padding:5rem;
   margin:0 auto;
   margin-top: 2rem;
   border-radius:30px;
}

.add-product-form h3{
   font-size: 2.5rem;
   margin-bottom: 1rem;
   color:black;
   text-transform: uppercase;
   text-align: center;
}

.add-product-form .box{
   text-transform: none;
   padding:1.2rem 1.4rem;
   font-size: 1.7rem;
   color:black;
   border-radius: 30px;
   background-color: white;
   margin:1rem 0;
   width: 90%;

}


/* TABLA DE PRODUCTOS EN GESTION */

.display-product-table table{
   width: 100%;
   text-align: center;
   background-color: rgba(255, 255, 255, 0.5);
    backdrop-filter: blur(50px);
    border-radius: 30px;
}

.display-product-table table thead th{
   padding:1.5rem;
   font-size: 2rem;
   background-color:rgba(161, 171, 140, 1);
   color:white;
   border-radius: 10px;
}

.display-product-table table td{
   padding:1.5rem;
   font-size: 2rem;
   color:black;
   
}

.display-product-table table td:first-child{
   padding:0;
}

.display-product-table table tr:nth-child(even){
   background-color: white;
}

.display-product-table .empty{
   margin-bottom: 2rem;
   text-align: center;
   background-color: white;
   color:black;
   font-size: 2rem;
   padding:1.5rem;
}

/* ACTUALIZAR PRODUCTO EN PAGINA DE GESTION */

.edit-form-container{
   position: fixed;
   top:0; left:0;
   z-index: 1100;
   background-color: #dde6ca;
   padding:2rem;
   display: none;
   align-items: center;
   justify-content: center;
   min-height: 100vh;
   width: 100%;
}

.edit-form-container form{
   width: 50rem;
   border-radius: .5rem;
   background-color: white;
   text-align: center;
   padding:2rem;
}

.edit-form-container form .box{
   width: 90%;
   border-radius: .5rem;
   margin:1rem 0;
   font-size: 1.7rem;
   color:black;
   padding:1.2rem 1.4rem;
   text-transform: none;
}
	
a {
	text-decoration: none;
}

</style>

</html>