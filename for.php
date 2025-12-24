<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Abroba</title>
</head>
<body>
<div>
    <h1>FOR POSITIVO</h1>
    <?php
    for ($i = 0; $i < 10; $i++ ){
        echo "$i <br>";

    }
    ?>

    <hr>
<h1>FOR NEGATIVO</h1>
    <?php
    for ($i = 1000; $i > 970; $i--){
        echo "$i <br>";
    }

    ?>

    <h1>FOR TERCEIRO</h1>
    <?php
    $cores = ['vermelho', 'azul', 'amarelo'];
    for ($i = 0; $i < count($cores); $i++ ){
        echo $cores[$i] . "<br>";
    }
    ?>

</div>
</body>
</html>
