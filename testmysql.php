<?php
$resultado = "";
if (isset($_POST['radio'])) {
    $radio = $_POST['radio'];

    if (is_numeric($radio) && $radio > 0) {
        $area = M_PI * pow($radio, 2);
        $perimetro = 2 * M_PI * $radio;

        $resultado = "
            <p>Radio ingresado: <b>$radio</b></p>
            <p>Área de la circunferencia: <b>" . round($area, 2) . "</b></p>
            <p>Perímetro de la circunferencia: <b>" . round($perimetro, 2) . "</b></p>
        ";
    } else {
        $resultado = "<p style='color:red;'>Por favor ingrese un valor válido mayor que 0.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Laboratorio #1 - Circunferencia</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #74ebd5 0%, #9face6 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .contenedor {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 4px 20px rgba(0,0,0,0.2);
            text-align: center;
            width: 350px;
        }
        input {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            margin-bottom: 15px;
            width: 90%;
        }
        button {
            padding: 10px 20px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        button:hover {
            background: #45a049;
        }
        .resultado {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="contenedor">
        <h2>Calculadora de Circunferencia</h2>
        <form method="post">
            <input type="number" name="radio" step="0.01" placeholder="Ingrese el radio" required>
            <br>
            <button type="submit">Calcular</button>
        </form>
        <div class="resultado">
            <?php echo $resultado; ?>
        </div>
    </div>
</body>
</html>
`