<?php
require_once __DIR__ . '/../model/Aluno.php';

session_start();

//print_r($_SESSION['alunos']);
//exit;

$msg = "";

if(isset($_GET["msg"]))
{
    $msg = $_GET["msg"];
}

ini_set('display_errors', 1);
error_reporting(E_ALL);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alunos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="stylesheet" href="assets/style.css">

    <link rel="shortcut icon" type="image/x-icon" href="assets/book.ico">
</head>

<body>
    <div class="container mt-4">
        <h1 class="mb-4">Cadastro de alunos</h1>

        <?php if (isset($_SESSION['erro'])): ?>
            <div class="alert alert-danger" role="alert">
                <?php 
                    echo $_SESSION['erro']; 
                    unset($_SESSION['erro']);
                ?>
            </div>
        <?php endif; ?>

        <?php if ($msg != ""): ?>
            <div class="alert alert-success" role="alert">
                <?php 
                    echo $msg; 
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['sucesso'])): ?>
            <div class="alert alert-success" role="alert">
                <?php 
                    echo $_SESSION['sucesso']; 
                    unset($_SESSION['sucesso']);
                ?>
            </div>
        <?php endif; ?>

        <div class="mb-4">
            <a href="criarSessao.php" class="btn btn-primary">Criar primeiro aluno</a>
            <a href="incrementarSessao.php" class="btn btn-success">Implementar novo aluno</a>
            <a href="removerSessao.php" class="btn btn-danger">Remover todos os alunos</a>
        </div>

        <div class="row g-3">
            <?php foreach ($_SESSION['alunos'] ?? [] as $aluno): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $aluno->getNome(); ?></h5>
                            <h6 class="card-subtitle mb-2 text-body-secondary"><?php echo $aluno->getIdade(); ?> anos</h6>
                            <p class="card-text">Turma: <?php echo $aluno->getTurma(); ?>° <?php echo $aluno->getCurso(); ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>

</html>