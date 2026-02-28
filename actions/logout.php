<?php

    session_start();

    //Comprobación para ver si se ha realizado el login.
    if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
        // Si no está logueado, redirigir al login
        session_unset(); 
        session_destroy();
        header("Location: index.php");
        exit();
    }else{
        /* Para hacer logout del programa y volver a la pantalla de login */
        session_unset(); 
        session_destroy();
        header("Location: ../index.php");
        exit();
    }

?>