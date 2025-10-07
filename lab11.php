<?php
$resultado1 = "";
if (isset($_POST['pulgadas'])) {
    $pulgadas = $_POST['pulgadas'];

    if (is_numeric($pulgadas) && $pulgadas > 0) {
        $cm = $pulgadas * 2.54;
        $resultado1 = "<p><b>$pulgadas</b> pulgadas equivalen a <b>" . round($cm, 2) . "</b> centímetros.</p>";
    } else {
        $resultado1 = "<p style='color:red;'>Ingrese un valor válido mayor que 0.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Laboratorio #1</title>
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
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0px 4px 20px rgba(0,0,0,0.2);
            text-align: center;
            width: 400px;
            margin: 10px;
        }
        input, select {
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
        <h2>Conversión de Pulgadas a Centímetros</h2>
        <form method="post">
            <input type="number" name="pulgadas" step="0.01" placeholder="Ingrese pulgadas" required>
            <br>
            <button type="submit">Convertir</button>
        </form>
        <div class="resultado">
            <?php echo $resultado1; ?>
        </div>
    </div>
</body>
</html>
