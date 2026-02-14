<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Registro de horas</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="contenedor">

    <div class="fila-superior">

        <div class="panel">
            <h2>Registro de asistencia</h2>

            <form action="guardar.php" method="POST">
                <label>Fecha:</label>
                <input type="date" name="fecha" required>

                <label>Hora de entrada:</label>
                <input type="time" name="entrada" required>

                <label>Hora de salida:</label>
                <input type="time" name="salida" required>

                <button type="submit">Guardar</button>
            </form>
        </div>

        <div class="panel reloj-contenedor">
            <div class="reloj">
                <div class="manecilla hora"></div>
                <div class="manecilla minuto"></div>
                <div class="manecilla segundo"></div>
            </div>
        </div>

    </div>

    <div class="panel tabla-panel">
        <h2>Registros</h2>

        <table>
        <tr>
            <th>Día</th>
            <th>Fecha</th>
            <th>Entrada</th>
            <th>Salida</th>
            <th>Minutos</th>
        </tr>

        <?php
        $resultado = $conexion->query("SELECT * FROM registros");
        $totalMinutos = 0;

        while($fila = $resultado->fetch_assoc()){
            echo "<tr>
                <td>{$fila['dia']}</td>
                <td>{$fila['fecha']}</td>
                <td>{$fila['entrada']}</td>
                <td>{$fila['salida']}</td>
                <td>{$fila['horas_trabajadas']}</td>
            </tr>";

            $totalMinutos += $fila['horas_trabajadas'];
        }

        $horas = floor($totalMinutos / 60);
        $min = $totalMinutos % 60;

        echo "</table>";
        echo "<h3 style='text-align:center;'>Total: $horas h $min min</h3>";

        if($horas >= 480){
            echo "<h2 style='color:#00ff99; text-align:center;'>¡480 horas alcanzadas!</h2>";
        }
        ?>
    </div>

</div>

<script src="script.js"></script>
</body>
</html>
