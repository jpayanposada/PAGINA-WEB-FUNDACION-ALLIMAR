<?php

if ($_POST) {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $mensaje = $_POST['mensaje'];

    echo "<script>alert('Mensaje enviado correctamente'); window.location='../contacto.php';</script>";
}