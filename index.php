<?php
$boletim= [
    // [0]Nome, [1]Nota1, [2]Nota2, [3]Nota3.
    ["Ana Silva", 8.5, 7.0, 9.0], //Linha 0
    ["Carlos Maia", 5.0, 6.5, 4.5], //Linha 1
    ["Beatriz Lima", 9.0, 9.5, 10.0], //Linha 2
    ["João Souza", 4.0, 5.0, 5.5], //Linha 3
    ["Mariana Vaz", 7.5, 8.0, 8.5]  //Linha 4
];

$somaMediaTurma = 0;
$maiorMedia =0;
$nomeMelhorAluno = "";

?>

<!DOCTYPE html>
    <html lang="pt-BR">
        <meta charset="UFT-8">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <title>Sistema Escolar</title>
    <head>
        <style>
            td {text-align: center;}
            th {text-align: center;}
        </style>
    </head>
    <body class="container mt-4">
        <h2 class="text-secondary mb-4 text-center">Boletim Escolar</h2>
        
    <div class="container mt-5">
        <h3 class="text-secondary text-center">Boletim Geral da Turma</h3>
        <table class="table table-bordered table-striped mt-3">
            <thead class="table-dark">
                <tr>
                    <th>Nome do Aluno</th>
                    <th>1º Bi</th>
                    <th>2º Bi</th>
                    <th>3º Bi</th>
                    <th>Média</th>
                    <th>Status</th>
                </tr>
            </thead>
    <tbody>
<?php

    for ($i=0; $i<count($boletim); $i++){
        $somaNotas=0;
    echo "<tr>";
    echo "<td>".$boletim[$i][0]."</td>";

    for ($j=1; $j<=3; $j++){
    
    echo "<td>".$boletim[$i][$j]."</td>";
    
    $somaNotas = $somaNotas + $boletim[$i][$j];
 
    }

    $media = $somaNotas/3;

    if ($media >= 7.0){
    echo "<td class='fw-bold text-success'>".number_format($media,1,',','.')."</td>";
    echo "<td class='text-success fw-bold'>Aprovado.</td>";

    } else if ($media > 5.0 && $media <= 6.9) {
    echo "<td class='fw-bold text-warning'>".number_format($media,1,',','.')."</td>";
    echo "<td class='text-warning fw-bold'>Em Recuperação.</td>";

    } else {
    echo "<td class='fw-bold text-danger'>".number_format($media,1,',','.')."</td>";
    echo "<td class='text-danger fw-bold'>Reprovado.</td>";
    }
    echo "</tr>";

    $somaMediaTurma = $somaMediaTurma + $media;
    $mediaTurma = $somaMediaTurma / count($boletim);



    if ($media > $maiorMedia){
        $maiorMedia = $media;
        $nomeMelhorAluno = $boletim[$i][0];
    }
    }

    ?>
    </tbody>
     </table>
       
    <div class="alert alert-warning" class="card">
      <div class="card-body">
          <h4 class="text-center">
              <?php echo "Média Geral da Turma:" ?> <?php echo number_format($mediaTurma,1,',','.') ?>
          </h4>
      </div>
      </div>
      <div class="alert alert-success" class="card">
      <div class="card-body">
          <h2 class="text-secondary mb-2  text-center">Pódio:</h2>
          <h4 class="text-center">
              <?php echo "Nome do melhor aluno: $nomeMelhorAluno e Média:" ?> <?php echo number_format($maiorMedia,1,',','.') ?>
          </h4>
      </div>
      </div>
  </div>
 
  <div class="container mt-5">
        <h3 class="text-warning text-center">Alerta Pedagógico</h3>
        <table class="table table-bordered table-striped mt-3">
            <thead class="table">
                <tr>
                    <th>Nome do Aluno</th>
                    <th>1º Bi</th>
                    <th>2º Bi</th>
                    <th>3º Bi</th>
                    <th>Média</th>
                    <th>Status</th>
                </tr>
            </thead>
    <tbody>



    </tbody>
    </table>
    </body>
  </html>