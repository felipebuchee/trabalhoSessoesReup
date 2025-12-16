<?php

session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../model/Aluno.php';

// verificar se já existe aluno cadastrado
if (isset($_SESSION['alunos']) && !empty($_SESSION['alunos'])) {
    $_SESSION['erro'] = 'Já existe um aluno cadastrado!';
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $idade = $_POST['idade'];
    $turma = $_POST['turma'];
    $curso = $_POST['curso'];

    $aluno = new Aluno($nome, $idade, $turma, $curso);


    if (!isset($_SESSION['alunos'])) {
        $_SESSION['alunos'] = [];
    }

    $_SESSION['alunos'][] = $aluno;
    
    $_SESSION['sucesso'] = 'Primeiro aluno cadastrado com sucesso!';
    header('Location: index.php');
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar primeiro aluno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/style.css">

    <link rel="shortcut icon" type="image/x-icon" href="assets/book.ico">
</head>
<body>
    <div class="container">
        <h2 class="mb-4">Cadastrar Primeiro Aluno</h2>
        <div class="card" style="max-width: 500px;">
            <div class="card-body">
                <form method="post">
                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome:</label>
                        <input type="text" class="form-control" id="nome" name="nome" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="idade" class="form-label">Idade:</label>
                        <input type="number" class="form-control" id="idade" min="1" max="99" name="idade" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="turma" class="form-label">Turma:</label>
                        <input type="number" class="form-control" id="turma" name="turma" min="1" max="4" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="curso" class="form-label">Curso:</label>
                        <select name="curso" id="curso" class="form-select" required>
                            <option value="">Selecione um curso</option>
                            <option value="Desenvolvimento de Sistemas">Desenvolvimento de Sistemas</option>
                            <option value="Meio Ambiente">Meio Ambiente</option>
                            <option value="Edificações">Edificações</option>
                            <option value="Aquicultura">Aquicultura</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Cadastrar</button>
                    <a href="index.php" class="btn btn-secondary">Voltar</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>