<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/index.css" >
    <title>Inicio</title>
</head>
<body>
    <div class="logotipo">
        <h1>Americana 3D</h1>
    </div>

    <div class ="espaco">
        espacço
    </div>
    <header class ="menu">
        <div>
            <a class ="letramenu" href ="">inicio</a>
        </div>
        <div>
            <a class ="letramenu" href ="">produtos</a>
        </div>
        <div>
            <a class ="letramenu" href ="">contato</a>
        </div>
        <div>
            
            <a class ="letramenu" href ="../carrinho/carrinho.php">Meu carrinho</a>
        </div>

    </header>
    <div class ="espaco">
        espacço
    </div>
    <main class="produtos">
        <?php
            $conexao = mysqli_connect("localhost","root","","americana3d");

        ?>

            <?php

            $sql = "SELECT
                        p.id,
                        p.nome,
                        p.valor,
                        i.caminho_imagem
                    FROM produtos p
                    LEFT JOIN imagens_produtos i
                        ON p.id = i.produto_id
                        AND i.ordem = 1
                    WHERE p.ativo = 1";

            $resultado = mysqli_query($conexao, $sql);

            while($linha = mysqli_fetch_assoc($resultado)){

                $id = (int) $linha['id'];

                $nome = htmlspecialchars($linha['nome'], ENT_QUOTES, 'UTF-8');

                $valor = number_format((float)$linha['valor'], 2, ',', '.');

                $imagem = htmlspecialchars(
                    $linha['caminho_imagem'] ?? 'imagens/sem-foto.jpg',
                    ENT_QUOTES,
                    'UTF-8'
                );

                echo "
                    <div class='quadrado'>

                        <div class='imagem'>
                            <a href='produtos/produtos.php?id={$id}'>
                                <img src='{$imagem}' alt='{$nome}'>
                            </a>
                        </div>

                        <div class='texto'>
                            <h2>{$nome}</h2>
                            <p>R$ {$valor}</p>
                        </div>

                    </div>
                ";
            }
            mysqli_close($conexao);
            ?>

    </main>
    
</body>
</html>