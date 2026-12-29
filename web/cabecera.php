<?php
define("RUTABASE", dirname(__FILE__));
//define("MODO_TRABAJO","produccion"); //en "produccion o en desarrollo
define("MODO_TRABAJO", "desarrollo"); //en "produccion o en desarrollo

if (MODO_TRABAJO == "produccion")
    error_reporting(0);
else
    error_reporting(E_ALL);

spl_autoload_register(function ($clase) {
    // Clases de la carpeta scripts
    $ruta = RUTABASE . "/scripts/clases/";
    $fichero = $ruta . "$clase.php";

    if (file_exists($fichero)) {
        require_once($fichero);
        return;
    }

    // Clases de la carpeta aplicacion
    $ruta2 = RUTABASE . "/aplicacion/clases/curso2026/";
    $fichero2 = $ruta2 . "$clase.php";

    if (file_exists($fichero2)) {
        require_once($fichero2);
        return;
    }

    throw new Exception("La clase $clase no se encuentra");
});

include(RUTABASE."/aplicacion/plantilla/plantilla.php");
include_once(RUTABASE."/scripts/librerias/validacion.php");
include(RUTABASE . "/aplicacion/config/acceso_bd.php");

//Sesion creada para usarla en diferentes paginas
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


//creo todos los objetos que necesita mi aplicación

$acl = new ACLBD($servidor, $usuario, $contraseña, $baseDeDatos);
$acceso = new Acceso();



//COMENTAR ESTO:
// Rol comprado con permiso 8
$acl->anadirRole("comprador", [8 => true]);

// Rol administrativo con permisos 8 y 9
$acl->anadirRole("administrativo", [ 8 => true, 9 => true]);

// Rol administrador con permisos 9 y 10
$acl->anadirRole("administrador", [ 9 => true, 10 => true]);


//usuario comprador
$acl->anadirUsuario(
    "Usuario comprador",
    "comprador",
    "comprador123",
    $acl->getCodRole("comprador")
);


// Usuario administrativo
$acl->anadirUsuario(
    "Usuario administrativo",
    "administrativo",
    "admin123",
    $acl->getCodRole("administrativo")
);

// Usuario administrador
$acl->anadirUsuario(
    "Usuario administrador",
    "administrador",
    "administrador123",
    $acl->getCodRole("administrador")
);