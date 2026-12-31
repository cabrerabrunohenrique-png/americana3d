<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos | Americana 3D</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/index.css">
    <link rel="stylesheet" href="../css/produtos1.css">
</head>
<body>
    <div class="logotipo">
        <h1>Americana <span>3D</span></h1>
        <p>Transformando ideias em realidade</p>
    </div>

    <header class="menu">
        <div><a class="letramenu" href="../index.php"><i class="bi bi-house"></i> Início</a></div>
        <div><a class="letramenu" href="../index.php"><i class="bi bi-grid"></i> Categorias</a></div>
        <div><a class="letramenu" href="../contato.php"><i class="bi bi-envelope"></i> Contato</a></div>
        <div>
            <a id="link-carrinho" class="btn btn-success" href="/carrinho/carrinho.php">
                <i class="bi bi-cart3"></i> Meu carrinho
                <span class="badge text-bg-danger" id="qtd-carrinho">0</span>
            </a>
        </div>
    </header>

    <section class="categoria">
        <h1>Nossos Produtos</h1>
        <p>Conheça nossa coleção de produtos feitos com impressão 3D.</p>
    </section>

    <main class="produtos">
        <?php
        $conexao = mysqli_connect("localhost", "root", "", "americana3d");
        if (!$conexao) {
            echo '<p>Não foi possível carregar os produtos.</p>';
        } else {
            mysqli_set_charset($conexao, "utf8mb4");
            $sql = "SELECT p.id, p.nome, p.valor, i.caminho_imagem
                    FROM produtos p
                    LEFT JOIN imagens_produtos i
                        ON p.id = i.produto_id AND i.ordem = 1
                    WHERE p.ativo = 1
                    ORDER BY p.valor ASC";
            $resultado = mysqli_query($conexao, $sql);
            if ($resultado) {
                while ($linha = mysqli_fetch_assoc($resultado)) {
                    $id = (int) $linha['id'];
                    $nome = htmlspecialchars($linha['nome'], ENT_QUOTES, 'UTF-8');
                    $valor = number_format((float) $linha['valor'], 2, ',', '.');
                    $imagem = htmlspecialchars(
                        !empty($linha['caminho_imagem'])
                            ? '../' . $linha['caminho_imagem']
                            : '../fotos/sem-foto.jpg',
                        ENT_QUOTES,
                        'UTF-8'
                    );
                    echo "
                        <article class='quadrado'>
                            <div class='imagem'>
                                <a href='produtos.php?id={$id}'>
                                    <img src='{$imagem}' alt='{$nome}' loading='lazy'>
                                </a>
                            </div>
                            <div class='texto'>
                                <h2>{$nome}</h2>
                                <p class='preco'>R$ {$valor}</p>
                                <a class='ver-produtos' href='produtos.php?id={$id}'>
                                    Ver detalhes <i class='bi bi-arrow-right'></i>
                                </a>
                            </div>
                        </article>";
                }
            } else {
                echo '<p>Não foi possível consultar os produtos.</p>';
            }
            mysqli_close($conexao);
        }
        ?>
    </main>

    <footer class="rodape"><p>Americana 3D | Criatividade em cada detalhe</p></footer>
    <script src="/js/app.js"></script>
</body>
</html>
