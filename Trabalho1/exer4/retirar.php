<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Exercícios PHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">Exercício 3</a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav w-100 justify-content-evenly">
        <li class="nav-item">
          <a class="btn btn-light fw-bold shadow-sm" href="../exer1/tabuada.html"> Exercício 1 </a>
        </li>
        <li class="nav-item">
          <a class="btn btn-light fw-bold shadow-sm" href="../exer2/media.html"> Exercício 2 </a>
        </li>
        <li class="nav-item">
          <a class="btn btn-light fw-bold shadow-sm" href="..exer3/substituicao.html"> Exercício 3 </a>
        </li>
        <li class="nav-item">
          <a class="btn btn-light fw-bold shadow-sm" href="../Index.html"> Página inicial</a>
        </li>
        <li class="nav-item">
          <a class="btn btn-light fw-bold shadow-sm" href="../exer5/contrario.html">Exercício 5</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
    <div class="card shadow-sm p-4">
        <h2 class="text-primary">Resultado:</h2>
        <hr>
        <div class="fs-5">

<?php
$texto1= $_POST["T0"];
$texto2= $_POST["T1"];
$resultado="";
echo "<strong> Textos enviados: </strong> <br>";
echo $texto1 . "<br>";
echo $texto2 . "<br>";
$texto1=strtolower($texto1);
$texto2=strtolower($texto2);
$QTD= strlen($texto1);
for($i=0;$i<$QTD;$i++){
     if(strpos($texto2, $texto1[$i]) === false){
      $resultado.= $texto1[$i];
    }
}
echo "<strong> Resultado: </strong> <br>";
echo $resultado;
?>
     </div>
        <br>
        <a href="../exer4/retirar.html" class="btn btn-secondary w-25">Voltar</a>
    </div>
</div>

</body>
</html>