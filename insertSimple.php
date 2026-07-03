<?php
    // Importar la conexion a la base de datos
    include 'connection.php';

    // Genera las variable que contienen los datos del formulario
    $nombre = "Jazzmaster";
    $precio = 450;

    //Construccion de la consulta SQL para insertar los datos en la tabla "guitarras"
    $insertGuitarras = "INSERT INTO guitarras (Nombre, Precio) VALUES ('$nombre', '$precio')";

    //Ejecutar la consulta
    if($conexion->query($insertGuitarras) === TRUE)
    {
        echo "Nuevo registro creado correctamente. Con el ID: " . $conexion->insert_id;
    }
    else
    {
        echo "Error: " . $insertGuitarras . "<br>" . $conexion->error;
    }

?>