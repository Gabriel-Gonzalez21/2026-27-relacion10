<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
include(RUTABASE . "/aplicacion/config/acceso_bd.php"); //poner esto en cabecera

//controlador

$barraUbi = [
    ["TEXTO" => "Inicio", "LINK" => "/index.php"],
    ["TEXTO" => "Categorias", "LINK" => "/aplicacion/categorias/index.php"],
    ["TEXTO" => "Modificar categoria", "LINK" => ""]
];


//Comprobar permiso 9
if (!$acceso->hayUsuario() || !$acceso->puedePermiso(9)) {
    paginaError("No tiene permisos para acceder");
    exit;
}


//Recuperar el código
$cod = $_GET["cod"] ?? 0;

//Conectar con MySQL
$conexion = new mysqli($servidor, $usuario, $contraseña, $baseDeDatos);

//Buscar la categoría
$sql = "SELECT * FROM categorias WHERE cod_categoria = ?";

$sentencia = $conexion->prepare($sql);
$sentencia->bind_param("i", $cod); //la letra i indica que el parámetro es un entero
$sentencia->execute();

$resultado = $sentencia->get_result();

//Comprobar que existe
if ($resultado->num_rows == 0) {
    paginaError("La categoría no existe");
    exit;
}

//Recuperar sus datos
$categoria = $resultado->fetch_assoc(); //recupera la categoría como un array asociativo
$errores = [];

//Al pulsar en guardar
if (isset($_POST["guardar"])) {

    $descripcion = trim($_POST["descripcion"] ?? "");

    if ($descripcion == "") {
        $errores["descripcion"] = "Debe indicar una descripción";
    }

    if (mb_strlen($descripcion) > 100) {
        $errores["descripcion"] = "Máximo 100 caracteres";
    }

    if (count($errores) == 0) {

        $sql = "UPDATE categorias SET descripcion = ? WHERE cod_categoria = ?";

        $sentencia = $conexion->prepare($sql);
        $sentencia->bind_param("si", $descripcion, $cod);// si = string , integer
        $sentencia->execute();

        header("Location: index.php");
        exit;
    }

    // Mantener el valor introducido si hay errores
    $categoria["descripcion"] = $descripcion;
}

///////////////////////////////////////////////////////////////////////

//dibuja la plantilla de la vista
inicioCabecera("Relación 10: Tienda virtual");
cabecera();
finCabecera();
inicioCuerpo("Relación 10: Tienda virtual", $barraUbi );
cuerpo($categoria, $errores);  //llamo a la vista
finCuerpo();

// **********************************************************

//vista cabecera donde podemos ver los otros enlaces
function cabecera() 
{}

//vista
function cuerpo(array $categoria, array $errores)
{
?>

    <h1>Modificar categoría</h1>

    <form action="" method="post">

        <label for="descripcion">Descripción:</label>

        <input type="text" name="descripcion" id="descripcion" maxlength="100" value="<?= htmlspecialchars($categoria["descripcion"]) ?>">

        <?php
        if (isset($errores["descripcion"])) {
            echo htmlspecialchars($errores["descripcion"]);
        }
        ?>

        <br><br>

        <button type="submit" name="guardar">Guardar cambios</button>

    </form>

    <br>

    <a href="index.php">Cancelar</a>

<?php
}

?>