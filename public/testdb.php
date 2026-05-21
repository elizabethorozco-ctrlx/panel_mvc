<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $mysqli = mysqli_init();
    $mysqli->options(MYSQLI_OPT_CONNECT_TIMEOUT, 5);

    $mysqli->real_connect('127.0.0.1', 'root', '', 'panel_mvc', 3307);

    echo "Conexión correcta<br>";

    $result = $mysqli->query("SELECT * FROM usuarios");

    echo "<pre>";
    print_r($result->fetch_all(MYSQLI_ASSOC));
    echo "</pre>";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}