<?php

$conexao = mysqli_connect("localhost","root","","americana3d");

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    exit("Produto inválido.");
}

$sql = "SELECT id, nome, descricao,comprimento, largura,profundidade, material, cor,peso, valor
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
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/produtos.css" >
    <link rel="stylesheet" href="../css/index.css" >
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <title>produto</title>
</head>
<body>
    <div class="logotipo">
        <h1>Americana 3D</h1>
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
            <a id="link-carrinho" class="btn btn-success mb-4 mt-3 ms-auto" href="/carrinho/carrinho.php">
                <i class="bi bi-cart"></i> Meu carrinho
                <span class=" badge text-bg-danger " id="qtd-carrinho"></span>
            </a>
        </div>

    </header>
    <div class=''>
        <form method="post" action="../carrinho/carrinho.php" id="">         
            <input type="hidden" name="produtos" id="produtos">
        </form> 
        <p id="mensagem" class="msg"></p>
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
       <div class="descricao card border-0 shadow-sm p-">
            <h1 class="h3 fw-bold mb-2">
                <?php echo htmlspecialchars($linha['nome'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
            </h1>

            <div class="fs-2 fw-bold text-success mb-3">
                R$ <?php echo number_format((float)($linha['valor'] ?? 0), 2, ',', '.'); ?>
            </div>

            <?php if (!empty($linha['descricao'])): ?>
                <p class="text-body-secondary mb-4">
                    <?php echo nl2br(htmlspecialchars($linha['descricao'], ENT_QUOTES, 'UTF-8')); ?>
                </p>
            <?php endif; ?>

            <h2 class="h6 text-uppercase text-body-secondary fw-semibold mb-2">
                Especificações
            </h2>

            <dl class="row g-2 small border-top border-bottom py-3 mb-4">
                <dt class="col-5 text-body-secondary fw-normal">Comprimento</dt>
                <dd class="col-7 mb-0 fw-semibold">
                    <?php echo number_format((float)($linha['comprimento'] ?? 0), 2, ',', '.'); ?> cm
                </dd>

                <dt class="col-5 text-body-secondary fw-normal">Largura</dt>
                <dd class="col-7 mb-0 fw-semibold">
                    <?php echo number_format((float)($linha['largura'] ?? 0), 2, ',', '.'); ?> cm
                </dd>

                <dt class="col-5 text-body-secondary fw-normal">Profundidade</dt>
                <dd class="col-7 mb-0 fw-semibold">
                    <?php echo number_format((float)($linha['profundidade'] ?? 0), 2, ',', '.'); ?> cm
                </dd>

                <dt class="col-5 text-body-secondary fw-normal">Material</dt>
                <dd class="col-7 mb-0 fw-semibold">
                    <?php echo htmlspecialchars($linha['material'] ?? '-', ENT_QUOTES, 'UTF-8'); ?>
                </dd>

                <dt class="col-5 text-body-secondary fw-normal">Cor</dt>
                <dd class="col-7 mb-0 fw-semibold">
                    <?php echo htmlspecialchars($linha['cor'] ?? '-', ENT_QUOTES, 'UTF-8'); ?>
                </dd>

                <dt class="col-5 text-body-secondary fw-normal">Peso</dt>
                <dd class="col-7 mb-0 fw-semibold">
                    <?php echo number_format((float)($linha['peso'] ?? 0), 2, ',', '.'); ?> g
                </dd>
            </dl>
        </div>        
        <div class=" gap-2">
                <button
                    type="button"
                    class="btn btn-success btn-lg px-4"
                    onclick="fnAdicionarNoCarrinho(<?php echo (int)$linha['id']; ?>, <?php echo htmlspecialchars(json_encode($linha['nome']), ENT_QUOTES, 'UTF-8'); ?>)"
                >
                    <i class="bi bi-cart-plus me-1"></i>
                    Comprar
                </button>

                <a href="produtos1.php" class="btn btn-outline-secondary btn-lg">
                    <i class="bi bi-arrow-left me-1"></i>
                    Continuar Comprando
                </a>
        </div>
        

    </main>
<script src="/js/app.js"></script>

</body>
</html>