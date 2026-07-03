<?php
    require_once 'connection.php';

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $usuario=$_POST['nombre'];
        //$contrasena=$_POST['contrasena'];

        //Preparar la consulta SQL con marcadores para buscar usuario y contraseña
        $stmt=$conexion->prepare(
          "SELECT c.ID_cliente, c.Nombre, c.ApellidoMat, c.ApellidoPat, 
                    c.NumTelefono, c.Estado, c.Direccion,
                    cu.ID_cuenta, cu.CantDinero, cu.Tipo_cuenta,
                    e.NomEstatus
             FROM cliente c
             INNER JOIN cuenta cu ON c.ID_cuenta = cu.ID_cuenta
             INNER JOIN estatus e ON cu.ID_estatus = e.ID_estatus
             WHERE c.Nombre LIKE ?");

        $stmt->bind_param("s", $usuario);
        $stmt->execute();

        
        $resultado=$stmt->get_result();
        //Comprobar si se encontro un usuario con el nombre proporcionado
        if($resultado->num_rows > 0){
?>
        <table border="2">
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido Materno</th>
            <th>Apellido Paterno</th>
            <th>Numero de telefono</th>
            <th>Estado</th>
            <th>Direccion</th>
            <th>ID_cuenta</th>
            <th>Saldo</th>
            <th>Tipo cuenta</th>
            <th>Estatus</th>
          </tr>
          <?php while($fila=$resultado->fetch_assoc()){ ?>
          <tr>
            <td><?php echo $fila["ID_cliente"]; ?></td>
            <td><?php echo $fila["Nombre"]; ?></td>
            <td><?php echo $fila["ApellidoMat"]; ?></td>
            <td><?php echo $fila["ApellidoPat"]; ?></td>
            <td><?php echo $fila["NumTelefono"]; ?></td>
            <td><?php echo $fila["Estado"]; ?></td>
            <td><?php echo $fila["Direccion"]; ?></td>
            <td><?php echo $fila["ID_cuenta"]; ?></td>
            <td><?php echo $fila["CantDinero"]; ?></td>
            <td><?php echo $fila["Tipo_cuenta"]; ?></td>
            <td><?php echo $fila["NomEstatus"]; ?></td>
          </tr>
          <?php } ?>
        </table>
<?php
        }else{
            echo "Usuario no encontrado";
        }
        
?>
<?php
        $stmt->close();
        $conexion->close(); 
    }
    else{
        echo "Acceso no autorizado.";
    }
?>