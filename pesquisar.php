<?php
include "conexao.php";

$nome = $_POST["nome"];
$busca = "$nome%";

$sql = "SELECT * FROM alunos WHERE nome LIKE '$busca'";
$resultado = mysqli_query($conexao, $sql);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado da Pesquisa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f4f8;
            margin: 0;
            padding: 40px;
        }

        main {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 28px;
            border-radius: 8px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #1769aa;
            color: white;
        }

        a {
            display: inline-block;
            margin-top: 18px;
            margin-right: 12px;
            color: #1769aa;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <main>
        <h1>Resultado da pesquisa</h1>

        <p>Pesquisa feita com início do valor <?php echo "<strong>$nome</strong>, "; ?> como critério de busca por nome...
        <?php if (mysqli_num_rows($resultado) > 0) { ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Senha</th>
                </tr>

                <?php while ($linha = mysqli_fetch_assoc($resultado)) { ?>
                    <tr>
                        <td><?php echo $linha["id"]; ?></td>
                        <td><?php echo $linha["nome"]; ?></td>
                        <td><?php echo $linha["email"]; ?></td>
                        <td><?php echo $linha["senha"]; ?></td>
                    </tr>
                <?php } ?>
            </table>
        <?php } else { ?>
            <p>Nenhum aluno encontrado.</p>
        <?php } ?>

        <p>
            <a href="menu.html">Menu</a>
            <a href="cadastrar.html">Cadastrar</a>
            <a href="listar.php">Listar</a>
            <a href="pesquisar.html">Pesquisar</a>
        </p>
    </main>
</body>
</html>
<?php
mysqli_close($conexao);
?>
