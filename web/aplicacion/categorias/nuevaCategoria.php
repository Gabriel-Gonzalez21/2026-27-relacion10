<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
include(RUTABASE . "/aplicacion/config/acceso_bd.php"); //poner esto en cabecera

//controlador

$barraUbi = [
    ["TEXTO" => "Inicio", "LINK" => "/index.php"],
    ["TEXTO" => "Categorias", "LINK" => "/aplicacion/categorias/index.php"],
    ["TEXTO" => "Nueva categoria", "LINK" => ""]
];


if (!$acceso->hayUsuario() || !$acceso->puedePermiso(9)) {
    paginaError("No tiene permisos para acceder");
    exit;
}

$errores = [];
$descripcion = "";



if (isset($_POST["guardar"])) {

    $descripcion = trim($_POST["descripcion"] ?? "");

    if ($descripcion == "") {
        $errores["descripcion"] = "Debe indicar una descripción";
    }

    if (count($errores) == 0) {

        $conexion = new mysqli($servidor, $usuario, $contraseña, $baseDeDatos);

        $sql = "INSERT INTO categorias (descripcion) VALUES (?)"; //consulta preparada para que los datos del usuario no alteren al consulta SQL

        $sentencia = $conexion->prepare($sql);
        $sentencia->bind_param("s", $descripcion); //indica que el parametro es una cadena (s significa string)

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
inicioCuerpo("Relación 10: Tienda virtual", $barraUbi );
cuerpo($descripcion, $errores);  //llamo a la vista
finCuerpo();

// **********************************************************

//vista cabecera donde podemos ver los otros enlaces
function cabecera() 
{}

//vista
function cuerpo(string $descripcion, array $errores)
{
?>

    <h1>Nueva categoría</h1>

    <form action="" method="post">

        <label for="descripcion">Descripción:</label>

        <input type="text" name="descripcion" id="descripcion" maxlength="100" value="<?= htmlspecialchars($descripcion) ?>">

        <?php
        if (isset($errores["descripcion"])) {
            echo htmlspecialchars($errores["descripcion"]);
        }
        ?>

        <br><br>

        <button type="submit" name="guardar">Guardar</button>

    </form>

    <br>

    <a href="index.php">Cancelar</a>

<?php
}

?>