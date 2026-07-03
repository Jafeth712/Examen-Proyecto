<?php
    //Incorporar la conexion a la base de datos
    include 'connection.php';

    $user=$_POST['nombre'];
    $apemat=$_POST['apemat']; //Hash the password for security|Hashear la contraseña para seguridad
    $apepat=$_POST['apepat'];
    $tel=$_POST['tel'];
    $estado=$_POST['estado'];
    $dire=$_POST['dire'];
    $tipo_cuenta=$_POST['tipo_cuenta'];

    echo 'Nombre: ' .$user. "<br>";
    echo 'Apellido Materno: ' .$apemat. "<br>";
    echo 'Apellido Paterno: ' .$apepat. "<br>";
    echo 'Telefono: ' .$tel. "<br>";
    echo 'Estado: ' .$estado. "<br>";
    echo 'Direccion: ' .$dire. "<br>";
    echo 'Tipo de cuenta: ' .$tipo_cuenta. "<br>";

    // Preparar la consulta SQL con marcadores
    //$stat = $conexion->prepare("INSERT INTO cliente (Nombre, Contrasena, ID_tipoUsuario, ID_estatus, ID_permiso) VALUES (?, ?, ?, ?, ?)");
    $stat = $conexion->prepare("INSERT INTO cliente (Nombre, ApellidoMat, ApellidoPat, NumTelefono, Estado, Direccion, ID_cuenta) VALUES (?, ?, ?, ?, ?, ?, ?)");


    //Comprobacion de la preparacion de la consulta
    if($stat === false)
    {
        die("Error al preparar la consulta: " . $conexion->error);
    }

    //Vincular los parametros a la consulta preparada (s-string, i-integer, d-double, etc.)
    //$stat->bind_param("ssiii", $user, $contrasena, $tipo_usuario, $estatus, $permiso);
    $stat->bind_param("ssssssi", $user, $apemat, $apepat, $tel, $estado, $dire, $tipo_cuenta);

    //Ejecutar la consulta
    if($stat -> execute())
    {
        echo "Nuevo registro creado correctamente. Con el ID: " . $stat->insert_id;
    }else{
        echo "Error al ejecutar la consulta: " . $stat->error;
    }
?>