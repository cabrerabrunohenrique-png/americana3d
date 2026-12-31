<?php
$conexao = mysqli_connect("localhost", "root", "", "americana3d");

$categoria = trim($_GET['categoria'] ?? '');
if ($categoria === '') {
    exit("Categoria inválida.");
}

$categoriaTitulo = htmlspecialchars($categoria, ENT_QUOTES, 'UTF-8');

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
          AND p.categoria = ?
        ORDER BY p.nome ASC";

$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, "s", $categoria);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/index.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <title><?php echo $categoriaTitulo; ?></title>
</head>
</head>

<body>

    <!-- CABEÇALHO -->
    <div class="logotipo">
        <h1>Americana <span>3D</span></h1>
        <p>Transformando ideias em realidade</p>
    </div>

    <!-- MENU -->
    <header class="menu">

        <div>
            <a class="letramenu" href="../index.php">
                <i class="bi bi-house"></i> Início
            </a>
        </div>

        <div>
            <a class="letramenu" href="../produtos/produtos1.php">
                <i class="bi bi-grid"></i> Produtos
            </a>
        </div>

        <div>
            <a class="letramenu" href="../contato.php">
                <i class="bi bi-envelope"></i> Contato
            </a>
        </div>
        <div>
            <a id="link-carrinho" class="btn btn-success mb-4 mt-3 ms-auto" href="/carrinho/carrinho.php">
                <i class="bi bi-cart"></i> Meu carrinho
                <span class="badge text-bg-danger" id="qtd-carrinho"></span>
            </a>
        </div>
    </header>

    <div class="categoria">
        <h1><?php echo $categoriaTitulo; ?></h1>
    </div>

    <main class="produtos">
        <?php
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

        mysqli_stmt_close($stmt);
        mysqli_close($conexao);
        ?>
    </main>

    <script src="/js/app.js"></script>
</body>
</html>
