<?php
  //Incluir conexiona a la base de datos
  include 'connection.php';

  $ConsultaEstatus=$conexion->query("SELECT * FROM estatus");
  $ConsultaCliente=$conexion->query("SELECT * FROM cliente");
  $ConsultaCuenta=$conexion->query("SELECT * FROM cuenta");

  //Verifica si las consulta fueron exitosas
  if($ConsultaEstatus === false || $ConsultaCuenta === false || $ConsultaCliente === false){
    die("Error en la consulta: " . $conexion->error);
  }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=registro, initial-scale=1.0">
    <title>Registro</title>
</head>
<body>
    <form action="guardaRegistro.php" method="post">
        <h3>Guardar cliente</h3>
        <input type="text" name="nombre" id="nombre" required placeholder="Nombre"><br><br>
        <input type="text" name="apemat" id="apemat" required placeholder="Apellido Materno"><br><br>
        <input type="text" name="apepat" id="apepat" required placeholder="Apelido Paterno"><br><br>
        <input type="text" name="tel" id="tel" required placeholder="Numero de telefono"><br><br>
        <input type="text" name="estado" id="estado" required placeholder="Estado"><br><br>
        <input type="text" name="dire" id="dire" required placeholder="Direccion"><br><br>
        
        <label for="tip">Tipo de cuenta</label>
        <select type="text" name="tipo_cuenta" id="tipo_cuenta" required placeholder="Tipo de cuenta">
        <?php
        //Verifica si la consulta devolvio resultados
        if($ConsultaCuenta->num_rows === 0){
            echo "No se encontraron resultados en la tabla estatus.";
        }else{
            while($row = $ConsultaCuenta->fetch_assoc()){
                echo "<option value='" . $row['ID_cuenta'] . "'>" . $row['Tipo_cuenta'] . "</option>";
            }
            ?>
            </select><br><br>
            <?php } ?>
        <br><br>
        <button type="submit">Guardar</button>
    </form>
</body>
</html>