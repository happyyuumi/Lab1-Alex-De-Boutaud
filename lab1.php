<?php
$resultado2 = "";
if (isset($_POST['num1']) && isset($_POST['num2']) && isset($_POST['operacion'])) {
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $operacion = $_POST['operacion'];

    if (is_numeric($num1) && is_numeric($num2)) {
        switch ($operacion) {
            case "sumar":
                $res = $num1 + $num2;
                break;
            case "restar":
                $res = $num1 - $num2;
                break;
            case "multiplicar":
                $res = $num1 * $num2;
                break;
            case "redondear":
                $res = round($num1, 2) . " y " . round($num2, 2);
                break;
            default:
                $res = "Operación no válida.";
        }
        $resultado2 = "<p>Resultado: <b>$res</b></p>";
    } else {
        $resultado2 = "<p style='color:red;'>Ingrese valores numéricos válidos.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora PHP</title>
</head>
<body>
    <div class="contenedor">
        <h2>Calculadora en PHP</h2>
        <form method="post">
            <input type="number" step="0.01" name="num1" placeholder="Número 1" required><br>
            <input type="number" step="0.01" name="num2" placeholder="Número 2" required><br>
            <select name="operacion" required>
                <option value="sumar">Sumar</option>
                <option value="restar">Restar</option>
                <option value="multiplicar">Multiplicar</option>
                <option value="redondear">Redondear</option>
            </select><br>
            <button type="submit">Calcular</button>
        </form>
        <div class="resultado">
            <?php echo $resultado2; ?>
        </div>
    </div>
</body>
</html>
