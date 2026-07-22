<?php

$host = "localhost";
$usuario = "root";
$password = "";
$bd = "Ferrominers";

$conn = new mysqli($host, $usuario, $password, $bd);

if ($conn->connect_errno) {
    die("Error de conexión: " . $conn->connect_error);
}

$conn->set_charset("utf8");