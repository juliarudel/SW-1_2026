<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>aula 02</title>
</head>
<body>
    <h1> Aula 02 - php HTML</h1>
    <?php
       

        $nome = "julia";
echo "<p style='color: red;'> bem vindo...$nome</p>";
   //laco de repeticao - de 1 a 5

   echo"<ul>";
   for ($i=1; $i <= 5 ; $i++) { 
    echo "<li> $i 0</li>";
    
    
   }

    ?>
    <ul>
        <li>1</li>
        <li>2</li>
        <li>3</li>
        <li>4</li>
        <li>5</li>
</ul>

</body>
</html>