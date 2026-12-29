<?php

$conexao = mysqli_connect("localhost","root","","americana3d");

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    exit("Produto inválido.");
}

$sql = "SELECT id, nome, descricao, valor
        FROM produtos
        WHERE id = ? AND ativo = 1";

$stmt = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

$linha = mysqli_fetch_assoc($resultado);

if (!$linha) {
    exit("Produto não encontrado.");
}


// Buscar as imagens do produto selecionado

$sqlImagens = "SELECT caminho_imagem, ordem
               FROM imagens_produtos
               WHERE produto_id = ?
               ORDER BY ordem ASC";

$stmtImagens = mysqli_prepare($conexao, $sqlImagens);

mysqli_stmt_bind_param($stmtImagens, "i", $id);

mysqli_stmt_execute($stmtImagens);

$resultadoImagens = mysqli_stmt_get_result($stmtImagens);

$imagens = [];

while ($foto = mysqli_fetch_assoc($resultadoImagens)) {
    $imagens[] = $foto['caminho_imagem'];
}

?>

<!DOCTYPE html>
<html lang="br-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/produtos.css" >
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
            <a class ="letramenu" href ="/index.php">inicio</a>
        </div>
        <div>
            <a class ="letramenu" href ="">produtos</a>
        </div>
        <div>
            <a class ="letramenu" href ="">contato</a>
        </div>
        <div>
            <a class ="letramenu" href ="">quem somos</a>
        </div>

    </header>
    <div class='menu'>
        <form method="post" action="../carrinho/carrinho.php" id="">
                <button type="submit" class="btn btn-success mb-4 mt-3 ms-auto">
                    <i class='bi bi-cart'> <span class="badge text-bg-primary" id=""></span></i>
                </button>
                <input type="text" name="produtos" id="produtos">
        </form>
    </div>
    <div class ="espaco">
        espacço
    </div>
    <main class="quadro">

       <!-- Imagens menores do produto -->
        <div class="variaveis">

            <?php

            foreach ($imagens as $indice => $imagem) {

                if ($indice === 0) {
                    continue;
                }

                $caminho = htmlspecialchars(
                    "../" . $imagem,
                    ENT_QUOTES,
                    'UTF-8'
                );

                echo "<img src='{$caminho}' alt='Imagem do produto'>";
            }

            ?>

        </div>

        <!-- Imagem principal -->
        <div class="principal">

            <?php

            if (!empty($imagens)) {

                $imagemPrincipal = htmlspecialchars(
                    "../" . $imagens[0],
                    ENT_QUOTES,
                    'UTF-8'
                );

                echo "<img src='{$imagemPrincipal}' alt='Imagem principal do produto'>";

            } else {

                echo "<img src='../fotos/sem-foto.jpg' alt='Produto sem imagem'>";

            }

            ?>

        </div>

        <!-- Descrição do produto -->
        <div class="descricao">

            <h1><?php echo htmlspecialchars($linha['nome']); ?></h1>

            <p><?php echo htmlspecialchars($linha['descricao'] ?? ''); ?></p>

            <h2>
                R$ <?php echo number_format($linha['valor'], 2, ',', '.'); ?>
            </h2>

            <button
                type="button"
                class="btn btn-outline-success"
                onclick="fnAdicionarNoCarrinho(<?php echo (int)$linha['id']; ?>)"
            >
                <i class="bi bi-cart-plus"></i>
                Comprar
            </button>

        </div>

    </main>
<script src="/js/app.js"></script>

</body>
</html>