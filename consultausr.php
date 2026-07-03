<?php
  //Importa la conexion a la base de datos.
  include 'connection.php';

  //Consulta a SQL
  $sqlConsultaCliente= $conexion -> query ("SELECT * FROM cliente");
  //$sqlConsultaCuenta = $conexion -> query ("SELECT * FROM cuenta");

  //$sqlConsultatestdb = new mysqli($host, $user, $password, $database, 3307) -> query ("SELECT * FROM test");
  //$sqlConsultatestdb = new mysqli("localhost", "Stevie", "th3b3stbluesm4n", "guitarstar", 3307) -> query ("SELECT * FROM test");
  
  //Verifica errores
  if($sqlConsultaCliente === false)
  {
    die("Error de consulta SQL: ". $conexion->error);
  }


  if($sqlConsultaCliente -> num_rows === 0)
    {
      echo "No se encontraron resultados en la tabla 'guitarras'";
    }
  else
  {
    
        //echo"ID: ". $fila["id"] . " -Nombre: ". $fila["Nombre"] . " -Precio: " . $fila["Precio"] . "<br>";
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
          </tr>
          <?php while($fila = $sqlConsultaCliente -> fetch_assoc()){ ?>
          <tr>
            <td><?php echo $fila["ID_cliente"]; ?></td>
            <td><?php echo $fila["Nombre"]; ?></td>
            <td><?php echo $fila["ApellidoMat"]; ?></td>
            <td><?php echo $fila["ApellidoPat"]; ?></td>
            <td><?php echo $fila["NumTelefono"]; ?></td>
            <td><?php echo $fila["Estado"]; ?></td>
            <td><?php echo $fila["Direccion"]; ?></td>
            <td><?php echo $fila["ID_cuenta"]; ?></td>
          </tr>
          <?php } ?>
        </table>
<?php } ?>