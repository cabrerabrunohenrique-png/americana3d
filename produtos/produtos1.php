<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/index.css" >
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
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
            <a class ="letramenu" href ="../index.php">inicio</a>
        </div>
    <div>
        <a id="categoria" class="letramenu" href="../index.php">categorias</a>
    </div>

        <div>
            <a class ="letramenu" href ="../contato.php">contato</a>
        </div>
       <div>
            <a id="link-carrinho" class="btn btn-success mb-4 mt-3 ms-auto" href="/carrinho/carrinho.php">
                <i class="bi bi-cart"></i> Meu carrinho
                <span class="badge text-bg-danger" id="qtd-carrinho"></span>
            </a>
        </div>


    </header>
    <div class ="categoria">
        <H1>Produtos</H1>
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
                    WHERE p.ativo = 1
                    order by valor asc";

            $resultado = mysqli_query($conexao, $sql);

            while($linha = mysqli_fetch_assoc($resultado)){

                $id = (int) $linha['id'];

                $nome = htmlspecialchars($linha['nome'], ENT_QUOTES, 'UTF-8');

                $valor = number_format((float)$linha['valor'], 2, ',', '.');

                $imagem = htmlspecialchars(
                !empty($linha['caminho_imagem'])
                    ? '../' . $linha['caminho_imagem']
                    : '../fotos/sem-foto.jpg',
                ENT_QUOTES,
                'UTF-8'
            );


                echo "
                    <div class='quadrado'>

                        <div class='imagem'>
                            <a href='produtos.php?id={$id}'>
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
    <script src="/js/app.js"></script>
    
</body>
</html>