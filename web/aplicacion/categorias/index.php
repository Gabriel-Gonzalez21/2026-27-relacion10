<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
include(RUTABASE . "/aplicacion/config/acceso_bd.php");

//controlador

//Solo usuarios con permiso 9
if (!$acceso->hayUsuario() || !$acceso->puedePermiso(9)) {
    paginaError("No tiene permisos para acceder");
    exit;
}

$barraUbi = [
    ["TEXTO" => "Inicio", "LINK" => "/index.php"],
    ["TEXTO" => "Categorias", "LINK" => ""]
];


$conexion = new mysqli($servidor, $usuario, $contraseña, $baseDeDatos);


//Recuperar las categorias
$sql = "SELECT * FROM categorias";

$resultado = $conexion->query($sql);

$categorias = [];

while ($fila = $resultado->fetch_assoc()) {
    $categorias[] = $fila;
}

///////////////////////////////////////////////////////////////////////

//dibuja la plantilla de la vista
inicioCabecera("Relación 10: Tienda virtual");
cabecera();
finCabecera();
inicioCuerpo("Relación 10: Tienda virtual", $barraUbi);
cuerpo($categorias);  //llamo a la vista
finCuerpo();

// **********************************************************

//vista cabecera donde podemos ver los otros enlaces
function cabecera() 
{}

//vista
function cuerpo(array $categorias)
{
?>
    <h1>Categorías</h1>

    <table border="1">
        <tr>
            <th>Código</th>
            <th>Descripción</th>
            <th>Acciones</th>
        </tr>

        <?php
        foreach ($categorias as $categoria) {
        ?>
            <tr>
                <td>
                    <?= $categoria["cod_categoria"] ?>
                </td>

                <td>
                    <?= $categoria["descripcion"] ?>
                </td>

                <td>
                    <a href="modificarCategoria.php?cod=<?= $categoria['cod_categoria'] ?>">
                        Modificar
                    </a>
                    |
                    <a href="borrarCategoria.php?cod=<?= $categoria['cod_categoria'] ?>">
                        Borrar
                    </a>
                </td>
            </tr>
        <?php
        }
        ?>

    </table>


    <a href="nuevaCategoria.php">Añadir categoría</a>

<?php
}

?>