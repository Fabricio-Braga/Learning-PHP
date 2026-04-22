<!DOCTYPE html>
<html lang="pt-br">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabuada</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow mb-4">
  <div class="container">
    <a class="navbar-brand fw-bold" href="../Index.html">Exercício 1</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav w-100 justify-content-evenly">
        <li class="nav-item">
          <a class="btn btn-light fw-bold" href="../Index.html">Página principal</a>
        </li>
        <li class="nav-item">
          <a class="btn btn-light fw-bold" href="../exer2/media.html">Exercício 2</a>
        </li>
        <li class="nav-item">
          <a class="btn btn-light fw-bold" href="../exer3/substituicao.html">Exercício 3</a>
        </li>
        <li class="nav-item">
          <a class="btn btn-light fw-bold" href="../exer4/retirar.html">Exercício 4</a>
        </li>
        <li class="nav-item">
          <a class="btn btn-light fw-bold" href="../exer5/contrario.html">Exercício 5</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
    <div class="card shadow-sm p-4">
        <h2 class="text-primary">Resultado da Tabuada:</h2>
        <hr>
        <div class="fs-5">

            <?php
            $num = $_POST["Valor"];
            
            for($i=1; $i<11; $i++){
                echo "<strong> $num x $i </strong> = " . ($num * $i) . "<br>"; 
            }
            ?>
            
        </div>
        <br>
        <a href="../exer1/tabuada.html" class="btn btn-secondary w-25">Voltar</a>
    </div>
</div>

</body>
</html>