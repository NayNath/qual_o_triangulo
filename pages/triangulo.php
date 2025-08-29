<?php
$lado1 = filter_input(INPUT_POST,"lado1", FILTER_VALIDATE_FLOAT);
$lado2 = filter_input(INPUT_POST,"lado2", FILTER_VALIDATE_FLOAT);
$lado3 = filter_input(INPUT_POST,"lado3", FILTER_VALIDATE_FLOAT);

if($lado1 != $lado2 && $lado1 != $lado3 && $lado2 != $lado3) {
 $mensagem = "Esse triângulo é Escaleno";
} else if($lado1 == $lado2 && $lado1 == $lado3 && $lado2 == $lado3){
    $mensagem = "Esse triângulo é Equilátero";
} else if($lado1 == $lado2 || $lado1 == $lado3 || $lado2 == $lado3){
    $mensagem = "Esse triângulo é Isósceles";
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./../css/estilo.css">
</head>
<body>
    <h1>Descubra qual o seu triângulo</h1>
    <div id="valor">
        <?php
            echo $mensagem;
        ?>
    </div>
</body>
</html>
