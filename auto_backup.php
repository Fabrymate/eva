<?php
$conn = new mysqli("localhost", "root", "1234", "pedidos_db");

if ($conn->connect_error) {
    die("Error de conexión");
}

$intervalo = 60;

$control = __DIR__ . "/ultimo.txt";

$ultima = file_exists($control) ? file_get_contents($control) : 0;

$ahora = time();

if (($ahora - $ultima) > $intervalo) {

    $nombre = "auto_" . date("Y-m-d_H-i-s") . ".sql";
    $ruta = __DIR__ . "/" . $nombre;

    $backup = "";

    $tablas = $conn->query("SHOW TABLES");

    while ($t = $tablas->fetch_array()) {
        $tabla = $t[0];

        $create = $conn->query("SHOW CREATE TABLE $tabla")->fetch_assoc();
        $backup .= $create['Create Table'] . ";\n\n";

        $datos = $conn->query("SELECT * FROM $tabla");

        while ($fila = $datos->fetch_assoc()) {
            $cols = implode("`, `", array_keys($fila));
            $vals = implode("', '", array_map([$conn, 'real_escape_string'], array_values($fila)));

            $backup .= "INSERT INTO `$tabla` (`$cols`) VALUES ('$vals');\n";
        }

        $backup .= "\n\n";
    }

    file_put_contents($ruta, $backup);

    file_put_contents($control, $ahora);
}
?>