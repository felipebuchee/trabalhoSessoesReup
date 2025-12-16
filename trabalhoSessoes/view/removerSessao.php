<?php
require_once __DIR__ . '/../model/Aluno.php';

session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['alunos']) || empty($_SESSION['alunos'])) {
    $_SESSION['erro'] = 'Não existe a primeira sessão cadastrada para remover!';
    header('Location: index.php');
    exit();
} 

else {
    session_unset();
    session_destroy();

    header('Location: index.php?msg=Sessão removida com sucesso');
    exit();
}
