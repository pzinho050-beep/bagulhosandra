<?php
include "conexao.php";

$nome = $_POST["nome"];
$email = $_POST["email"];
$senha = $_POST["senha"];

$sql = "INSERT INTO alunos (nome, email, senha) VALUES ('$nome', '$email', '$senha')";

if (mysqli_query($conexao, $sql)) {
    echo "<script language=javascript>alert('Aluno cadastrado com sucesso!');location.href='cadastrar.html';</script>";
    } 
else {
    echo "<script language=javascript>alert('Erro ao cadastrar aluno!.mysqli_error($conexao)');location.href='cadastrar.html';</script>";
}
    mysqli_close($conexao);
?>
