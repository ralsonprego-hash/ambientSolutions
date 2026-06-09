<?php

if(session_status() === PHP_SESSION_NONE){

    session_start();

}

/*
|--------------------------------------------------------------------------
| VERIFICAR LOGIN
|--------------------------------------------------------------------------
*/

if(
!isset($_SESSION['usuario_id'])
){

    header("Location: login.php");

    exit();

}