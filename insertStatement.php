<?php
    //Incorporar la conexion a la base de datos
    include 'connection.php';

    // Preparar la consulta SQL con marcadores
    $stat = $conexion->prepare("INSERT INTO cliente (Nombre, ApellidoMat, ApellidoPat, NumTelefono, Estado, Direccion, ID_cuenta) VALUES (?, ?, ?, ?, ?, ?, ?)");

    //Comprobacion de la preparacion de la consulta
    if($stat === false)
    {
        die("Error al preparar la consulta: " . $conexion->error);
    }

    //Vincular los parametros a la consulta preparada (s-string, i-integer, d-double, etc.)
    $stat->bind_param("sssdssi", $nombre, $apellidoM, $apellidoP, $num, $estado, $direccion, $id_cuenta);

    //Ejecutar la consulta
    if($stat -> execute())
    {
        echo "Nuevo registro creado correctamente. Con el ID: " . $stat->insert_id;
    }else{
        echo "Error al ejecutar la consulta: " . $stat->error;
    }
?>