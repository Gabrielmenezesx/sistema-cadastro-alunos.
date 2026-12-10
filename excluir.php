<?php


include "conexao.php";


// Recebendo o ID enviado pelo formulário
$id = $_POST["id"];


// Criando o comando para excluir
$sql = "DELETE FROM alunos WHERE id = ?";


// Preparando o comando
$comando = $conexao->prepare($sql);


// Executando a exclusão
$comando->execute([$id]);


// Voltando para a página inicial
header("Location: index.php");
exit;


?>



