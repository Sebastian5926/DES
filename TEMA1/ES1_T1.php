<!DOCTYPE html>
<html lang="en">
<link rel="stylesheet" href="styles.css">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <h1>EJ.2 Crea una calculadora de años bisiestos</h1>
        <form method="post">
            <input name="form_año" type="number" placeholder="Ingrese el año" required>
            <button type="submit">Calcular</button>
        </form>
    </div>

    <div>
        <h1>Resultado</h1>
        <p>
        <?php
        function calcular($a) {
        if (($a % 4 == 0 && $a % 100 != 0) || ($a % 400 == 0)) {
            echo "El año es bisiesto";
        } else {
            echo "El año no es bisiesto";
        }
        }
        calcular($_POST['form_año'])
        ?>
        </p>
    </div>

</body>
</html>