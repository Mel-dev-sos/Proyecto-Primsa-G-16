<?php

// php/carrito.php
// Acciones del carrito: quitar un curso o vaciarlo.

session_start();


if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit();
}



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    

    if ($accion === 'quitar') {
        
        // Se quita solo el curso indicado
        
        unset($_SESSION['carrito'][$_POST['curso'] ?? '']);
    
        header("Location: ../vistas/carrito.php?status=quitado");
        exit();
    }
    
    
    if ($accion === 'vaciar') {
        unset($_SESSION['carrito']);
        
        header("Location: ../vistas/carrito.php?status=vaciado");
        exit();
    }
}


header("Location: ../vistas/carrito.php");
exit();
