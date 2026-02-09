<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MAPS</title>
</head>
<body>
<div class="bigmap-container">
    <div class="container-maps">
        <div class="maps">
            <!-- Contenido del div maps -->
            <iframe src="https://www.google.com/maps/d/embed?mid=1GGFRzv-DsPnrN0wuGnLhTI_uXtbvHvk&ehbc=2E312F&noprof=1" class="map-iframe"></iframe>
        </div>
        <div class="info">
            <!-- Contenido del div info -->
            <h3>Dirección:</h3><p>Gran Via de les Germanies, 77, 46760 Tavernes de la Valldigna, Valencia</p><br>
            <h3>Teléfono:</h3><p>962 82 35 93</p><br>
            <h3>Horario:</h3><p>Lunes-Viernes 9:30–13:30, 17:00–20:00 </p><br><p>Sábado 9:30–13:30 </p>
        </div>
    </div>

</div>
</body>

<style>

/* styles.css */
.bigmap-container{ 
    justify-content: center;
    align-items: center;
    margin-top: 100px;
    display: flex;
}

.container-maps {
    display: flex;
    width: 80%;
    height: 50%;
    
    border-radius:30px;
    background-color:rgba(221, 230, 202, 1);
    padding:2rem;
}

.maps, .info {
    flex: 1;
    padding: 5rem;
    box-sizing: border-box;
    border-radius:30px;
    background-color:rgba(221, 230, 202, 1);
}

.maps {
    background-color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius:30px;
}


.map-iframe {
    width: 100%;
    height: 100%;
    border: none;
    border-radius:30px;
    
}

.info {
    background-color:rgba(221, 230, 202, 1);
    color:black;
    font-size:1.5rem;
    font-family: 'Montserrat';
}

@media (max-width: 767px) {
   .info{
    display:none;
   } 
}


</style>
</html>
