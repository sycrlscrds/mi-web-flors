<link rel="icon" href="img/logos/icon.png" type="image/png">
<?php
	switch ($_SERVER["SCRIPT_NAME"]) {
		

		case "/florsiris/productos.php":
				$CURRENT_PAGE = "Productos"; 
				$PAGE_TITLE = "Productos";
				$initial_position = 1;
				break;

		case "/florsiris/ramos.php":
				$CURRENT_PAGE = "Ramos"; 
				$PAGE_TITLE = "Ramos";
				$initial_position = 1;
				break;	
				
		case "/florsiris/coronas.php":
				$CURRENT_PAGE = "Coronas"; 
				$PAGE_TITLE = "Coronas";
				$initial_position = 1;
				break;	
				
		case "/florsiris/flores.php":
				$CURRENT_PAGE = "Flores"; 
				$PAGE_TITLE = "Flores";
				$initial_position = 1;
				break;			

		case "/florsiris/about.php":
			$CURRENT_PAGE = "About"; 
			$PAGE_TITLE = "Nosotros";
			$initial_position = 2;
			break;		


        case "/florsiris/admin.php":
				$CURRENT_PAGE = "Gestion"; 
				$PAGE_TITLE = "Gestion";
				$initial_position = 3;
				break;

		case "/florsiris/pedidos.php":
				$CURRENT_PAGE = "Pedidos"; 
				$PAGE_TITLE = "Pedidos";
				$initial_position = 3;
				break;

		case "/florsiris/contact.php":
			$CURRENT_PAGE = "Contact"; 
			$PAGE_TITLE = "Contacto";
			$initial_position = 4;
			break;


		case "/florsiris/login.php":
				$CURRENT_PAGE = "Login"; 
				$PAGE_TITLE = "Login";
				$initial_position = 5;
				break;

				case "/florsiris/cerrar_sesion.php":
					$CURRENT_PAGE = "Logout"; 
					$PAGE_TITLE = "Logout";
					$initial_position = 6;
					break;

	    case "/florsiris/cart.php":
		    $CURRENT_PAGE = "Carrito"; 
		    $PAGE_TITLE = "Carrito";
			$initial_position = 7;
			break;
      
			case "/florsiris/galeria.php":
		    $CURRENT_PAGE = "Galeria"; 
		    $PAGE_TITLE = "Galeria";
			$initial_position = 8;
			break;
			

		default:
			$CURRENT_PAGE = "Index";
			$PAGE_TITLE = "Flors Iris";
			$initial_position = 0;

	}
?>