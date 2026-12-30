<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
include(RUTABASE . "/aplicacion/config/acceso_bd.php"); 

//controlador

//CONTROLADOR

$barraUbi = [
    ["TEXTO" => "Inicio", "LINK" => "/index.php"],
    ["TEXTO" => "Categorías", "LINK" => "/aplicacion/categorias/index.php"],
    ["TEXTO" => "Borrar categoría", "LINK" => ""]
];

//Comprobar permiso 9
if (!$acceso->hayUsuario() || !$acceso->puedePermiso(9)) {
    paginaError("No tiene permisos para acceder");
    exit;
}

//Recuperar el código de la URL
$cod = $_GET["cod"] ?? 0;

//Conectar con MySQL
$conexion = new mysqli($servidor, $usuario, $contraseña, $baseDeDatos);

//Buscar categoría
$sql = "SELECT * FROM categorias WHERE cod_categoria = ?";

$sentencia = $conexion->prepare($sql);
$sentencia->bind_param("i", $cod);
$sentencia->execute();

$resultado = $sentencia->get_result();

// Comprobar que existe
if ($resultado->num_rows == 0) {
    paginaError("La categoría no existe");
    exit;
}

// Recuperar los datos
$categoria = $resultado->fetch_assoc();

$errores = [];


//Consultar a la tabla productos antes del borrado
$sql = "SELECT COUNT(*) AS total FROM productos WHERE cod_categoria = ?";

$sentencia = $conexion->prepare($sql);
$sentencia->bind_param("i", $cod);
$sentencia->execute();

$resultado = $sentencia->get_result();
$fila = $resultado->fetch_assoc();

$tieneProductos = $fila["total"] > 0;


//Al pulsar en confirmar
if (isset($_POST["confirmar"])) {

    if ($tieneProductos) {
        $errores["borrar"] =
            "No se puede borrar una categoría que tiene productos asociados";

    } else {

        $sql = "DELETE FROM categorias WHERE cod_categoria = ?";

        $sentencia = $conexion->prepare($sql);
        $sentencia->bind_param("i", $cod);
        $sentencia->execute();

        header("Location: index.php");
        exit;
    }
}

///////////////////////////////////////////////////////////////////////

//dibuja la plantilla de la vista
inicioCabecera("Relación 10: Tienda virtual");
cabecera();
finCabecera();
inicioCuerpo("Relación 10: Tienda virtual", $barraUbi);
cuerpo($categoria, $errores, $tieneProductos);
finCuerpo();

// **********************************************************

//vista cabecera donde podemos ver los otros enlaces
function cabecera() 
{}

//vista
function cuerpo(array $categoria, array $errores, bool $tieneProductos)
{
?>

    <h1>Borrar categoría</h1>

    <p>¿Estás seguro de que quieres borrar esta categoría?</p>

    <p>
        <strong>Descripción:</strong>
        <?= $categoria["descripcion"] ?>
    </p>

    <?php
    if ($tieneProductos) {
    ?>
        <p>
            No se puede borrar esta categoría porque tiene productos asociados.
        </p>
    <?php
    }
    ?>

    <?php
    if (isset($errores["borrar"])) {
        echo ($errores["borrar"]);
    }
    ?>

    <?php
    if (!$tieneProductos) {
    ?>

        <form method="post">

            <button type="submit" name="confirmar">Confirmar borrado</button>

        </form>

    <?php
    }
    ?>

    <br>

    <a href="index.php">Cancelar</a>

<?php
}

?>