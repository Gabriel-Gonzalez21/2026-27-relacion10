<?php

function paginaError($mensaje)
{
  header("HTTP/1.0 404 $mensaje");
  inicioCabecera("PRACTICA");
  finCabecera();
  inicioCuerpo("ERROR");
  echo "<br />\n";
  echo $mensaje;
  echo "<br />\n";
  echo "<br />\n";  echo "<br />\n";
  echo "<a href='/index.php'>Ir a la pagina principal</a>\n";
  
  finCuerpo();  
}

function inicioCabecera($titulo)
{
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">

        <!-- Always force latest IE rendering engine (even in intranet) & Chrome Frame
        Remove this if you use the .htaccess -->
        <meta http-equiv="X-UA-Compatible"  content="IE=edge,chrome=1">

        <title><?php echo $titulo ?></title>
        <meta name="description" content="">
        <meta name="author" content="Administrador">

        <meta name="viewport" content="width=device-width; initial-scale=1.0">

        <!-- Replace favicon.ico & apple-touch-icon.png in the root of your domain and delete these references -->
        <link rel="shortcut icon" href="/favicon.ico">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        
        <link rel="stylesheet" type="text/css" href="/estilos/base.css">
<?php
}

function finCabecera()
{
?>
    </head>
<?php   
}

function inicioCuerpo(string $cabecera, array $barraUbi=[])
{
    global $acceso;

?>
    <body>
        <div id="documento">
        
            <header>
                <a href="../../index.php"><img src="../../imagenes/inicio.png" alt="" id="wii" width="100px"></a>
                <h1 id="titulo"><?php echo $cabecera;?></h1>
            </header>
            

            <div id="barraLogin">
                <?php

                if ($acceso->hayUsuario()) {

                ?>

                    Bienvenido <?= $acceso->getNombre() ?>

                    <a href="/aplicacion/acceso/logout.php">Cerrar sesión</a>

                <?php

                } else {

                ?>
                    <a href="/aplicacion/acceso/login.php">Iniciar sesión</a>

                <?php

                }
                ?>
            </div>
                

            <div id="barraMenu">
            
                    <!--  -->
                    <?php
                    if (isset($GLOBALS['ubicacion'])) {
                        mostrarBarraUbicacion($GLOBALS['ubicacion']);
                    }
                    ?>
                

                <ul>

                    <li>
                        <a href="/index.php">Inicio</a>
                    </li>

                    <li>
                        <a href="/aplicacion/productos/index.php">Catálogo</a>
                    </li>

                    <?php
                    if ($acceso->hayUsuario()) {

                        //Permiso 8 comprar
                        if ($acceso->puedePermiso(8)) {
                    ?>
                            <li>
                                <a href="/aplicacion/compras/cesta.php">Mi cesta</a>
                            </li>

                            <li>
                                <a href="/aplicacion/compras/misCompras.php">Mis compras</a>
                            </li>
                    <?php
                        }

                        //Permiso 9 administrar productos y categorías
                        if ($acceso->puedePermiso(9)) {
                    ?>
                            <li>
                                <a href="/aplicacion/productos/gestion.php">Gestionar productos</a>
                            </li>

                            <li>
                                <a href="/aplicacion/categorias/index.php">Gestionar categorías</a>
                            </li>
                    <?php
                        }

                        // Permiso 10 administrar usuarios
                        if ($acceso->puedePermiso(10)) {
                    ?>
                            <li>
                                <a href="/aplicacion/usuarios/index.php">Gestionar usuarios</a>
                            </li>
                    <?php
                        }
                    }
                    ?>

                </ul>
                <!--<a href="../../aplicacion/personalizar/pruebas.php">Pruebas</a>-->
                
            </div>



            <div id="barraUbicacion"><?php
                    if ($barraUbi)
                        {
                            foreach ($barraUbi as $elemento) 
                                {
                                    if (isset($elemento["TEXTO"]) && isset($elemento["LINK"]))
                                    {
                                        if ($elemento["LINK"])
                                              echo " <a href=\"{$elemento["LINK"]}\" >";
                                        
                                        echo $elemento["TEXTO"];

                                        if ($elemento["LINK"])
                                              echo " </a>";
                                        echo " >> ";
                                    }
                                }
                        }
                ?>
            </div>
            
            <div>
<?php   
}

function finCuerpo()
{
?>
                <br />
                <br />
            </div>
            <footer>
                <hr width="90%"  />  
                <div>
                    &copy; Copyright  by Gabriel
                </div>
            </footer>
        </div>
    </body>
</html>
<?php
}
/**
 * Funcion que nos permite mostrar la barra de ubicacion 
 *
 * @param array $ubicacion
 * @return void
 */
 function mostrarBarraUbicacion(array $ubicacion)
    {
        echo "<nav class='barraModdle'>";
        $total = count($ubicacion);
        $contador = 0;

        foreach ($ubicacion as $nombre => $url) {
            $contador++;
            if ($contador < $total) {
                echo "<a href='{$url}'>{$nombre}</a> &raquo; ";
            } else {
                echo "<span>{$nombre}</span>";
            }
        }

        echo "</nav><br>";
    }