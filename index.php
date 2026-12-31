<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Americana 3D | Loja Virtual</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Ícones -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="../css/index.css">
</head>

<body>

    <!-- CABEÇALHO -->
    <div class="logotipo">
        <h1>Americana <span>3D</span></h1>
        <p>Transformando ideias em realidade</p>
    </div>

    <!-- MENU -->
    <header class="menu">

        

        <div><a href="aviso.php">t</a>
            <a class="letramenu" href="../produtos/produtos1.php">
                <i class="bi bi-grid"></i> Produtos
            </a>
        </div>

        <div>
            <a class="letramenu" href="contato.php">
                <i class="bi bi-envelope"></i> Contato
            </a>
        </div>

        <div>
            <a id="link-carrinho" class="btn btn-success" href="/carrinho/carrinho.php">
                <i class="bi bi-cart3"></i>
                Meu Carrinho
                <span class="badge text-bg-danger" id="qtd-carrinho">0</span>
            </a>
        </div>

    </header>

    <!-- TÍTULO -->
    <section class="categoria">
        <h1>Explore nossas categorias</h1>
        <p>Encontre produtos exclusivos feitos com impressão 3D.</p>
    </section>

    <!-- CATEGORIAS -->
    <main class="produtos">

        <?php

        $conexao = mysqli_connect("localhost", "root", "", "americana3d");

        mysqli_set_charset($conexao, "utf8mb4");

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

            $categoria = htmlspecialchars(
                $linha['categoria'],
                ENT_QUOTES,
                'UTF-8'
            );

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
                            <a href='produtos/categoria.php?categoria={$urlCategoria}'>
                                {$categoria}
                            </a>
                        </h2>

                        <a class='ver-produtos'
                           href='produtos/categoria.php?categoria={$urlCategoria}'>
                            Ver produtos
                            <i class='bi bi-arrow-right'></i>
                        </a>
                    </div>

                </div>
            ";
        }

        mysqli_close($conexao);

        ?>

    </main>

    <!-- RODAPÉ -->
    <footer class="rodape">
        <p>© Americana 3D | Impressão 3D com criatividade e qualidade</p>
    </footer>

    <script src="/js/app.js"></script>

</body>
</html>
