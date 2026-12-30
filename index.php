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
            <a class ="letramenu" href ="">inicio</a>
        </div>
        <div>
            <a class ="letramenu" href ="../produtos/produtos1.php">produtos</a>
        </div>
        <div>
            <a class ="letramenu" href ="contato.php">contato</a>
        </div>
       <div>
            <a id="link-carrinho" class="btn btn-success mb-4 mt-3 ms-auto" href="/carrinho/carrinho.php">
                <i class="bi bi-cart"></i> Meu carrinho
                <span class="badge text-bg-danger" id="qtd-carrinho"></span>
            </a>
        </div>


    </header>
    <div class ="categoria">
        <H1>CATEGORIA</H1>
    </div>
        <main class="produtos">
        <?php
        $conexao = mysqli_connect("localhost", "root", "", "americana3d");

        $sql = "SELECT
                    p.categoria,
                    MIN(i.caminho_imagem) AS caminho_imagem
                FROM produtos p
                LEFT JOIN imagens_produtos i
                    ON p.id = i.produto_id
                    AND i.ordem = 1
                WHERE p.ativo = 1
                  AND p.categoria IS NOT NULL
                  AND p.categoria <> ''
                GROUP BY p.categoria
                ORDER BY p.categoria ASC";

        $resultado = mysqli_query($conexao, $sql);

        while ($linha = mysqli_fetch_assoc($resultado)) {
            $categoria = htmlspecialchars($linha['categoria'], ENT_QUOTES, 'UTF-8');
            $urlCategoria = urlencode($linha['categoria']);
            $imagem = htmlspecialchars(
                !empty($linha['caminho_imagem'])
                    ? $linha['caminho_imagem']
                    : 'fotos/sem-foto.jpg',
                ENT_QUOTES,
                'UTF-8'
            );

            echo "
                <div class='quadrado'>
                    <div class='imagem'>
                        <a href='produtos/categoria.php?categoria={$urlCategoria}'>
                            <img src='{$imagem}' alt='{$categoria}'>
                        </a>
                    </div>
                    <div class='texto'>
                        <h2>
                            <a href='produtos/categoria.php?categoria={$urlCategoria}'>{$categoria}</a>
                        </h2>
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