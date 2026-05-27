<?php
//1. Sintaxis y semantica activamos el modo tipado estricto de la versión de php 8.x

declare(strict_types=1);

//verificamos los datos que llegan desde el formulario a traves del método post
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //2. recepción y conversión de los tipos de datos (casteo/parseo)
    //??por si el dato no existe
    $componenteRecibido = $_POST['componente'] ?? '';
    //convertimos el strig en un número entero
    $cantidad = (int) ($_POST['cantidad'] ?? 0);
    //checbox 
    $esinstitucional = isset($_POST['institucional']) ? true : false;

    //Estructuras de control 
    //vamos a utilizar la función que se llama match (ph 8.x) es un equivalente a lo que hace un switch
    $precioUnitario = match ($componenteRecibido) {
        'Procesador' => 350.50,
        'ram' => 85.00,
        'Almacenamiento' => 120.75,
        default => 0
    };
    //cálculo matemático con operadores y expresiones
    $subtotal = $cantidad * $precioUnitario;
    //descuento
    $descuento = 0.0;

    //if para la lógica del negocio
    if ($esinstitucional) {
        $descuento = $subtotal * 0.10; //10% de descuento para compras institucionales 
    }
    //expresión final
    $totalpagar = $subtotal - $descuento;
    //imprimir la salida de datos utlizando html con php

}
?>