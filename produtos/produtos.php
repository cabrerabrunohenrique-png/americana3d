<?php

// ========================================
// 1. CONEXÃO COM O BANCO DE DADOS
// ========================================

$conexao = mysqli_connect("localhost", "root", "", "americana3d");

if (!$conexao) {
    exit("Erro ao conectar ao banco de dados.");
}

mysqli_set_charset($conexao, "utf8mb4");


// ========================================
// 2. RECEBER O ID DO PRODUTO
// ========================================

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    exit("Produto inválido.");
}


// ========================================
// 3. BUSCAR OS DADOS DO PRODUTO
// ========================================

$sql = "SELECT
            id,
            nome,
            descricao,
            comprimento,
            largura,
            profundidade,
            material,
            cor,
            peso,
            valor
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


// ========================================
// 4. BUSCAR AS IMAGENS DO PRODUTO
// ========================================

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

mysqli_stmt_close($stmtImagens);
mysqli_stmt_close($stmt);
mysqli_close($conexao);


// ========================================
// 5. FUNÇÕES AUXILIARES
// ========================================

function escapar($valor) {
    return htmlspecialchars(
        (string)($valor ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

function medida($valor, $unidade) {

    if ($valor === null || $valor === '') {
        return '-';
    }

    return number_format(
        (float)$valor,
        2,
        ',',
        '.'
    ) . ' ' . $unidade;
}


// Imagem principal
$fotoPrincipal = !empty($imagens)
    ? '../' . $imagens[0]
    : '../fotos/sem-foto.jpg';

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= escapar($linha['nome']) ?> | Americana 3D</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Ícones Bootstrap -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
    >

    <!-- CSS geral -->
    <link rel="stylesheet" href="../css/index.css">

    <!-- CSS específico da página -->
    <link rel="stylesheet" href="../css/produtos.css">

</head>

<body>

    <!-- ========================================
         LOGOTIPO
    ======================================== -->

    <div class="logotipo">

        <h1>
            Americana <span>3D</span>
        </h1>

        <p>Transformando ideias em realidade</p>

    </div>


    <!-- ========================================
         MENU
    ======================================== -->

    <header class="menu">

        <div>
            <a class="letramenu" href="../index.php">
                <i class="bi bi-house"></i>
                Início
            </a>
        </div>

        <div>
            <a class="letramenu" href="produtos1.php">
                <i class="bi bi-grid"></i>
                Produtos
            </a>
        </div>

        <div>
            <a class="letramenu" href="../contato.php">
                <i class="bi bi-envelope"></i>
                Contato
            </a>
        </div>

        <div>

            <a
                id="link-carrinho"
                class="btn btn-success"
                href="/carrinho/carrinho.php"
            >

                <i class="bi bi-cart3"></i>

                Meu carrinho

                <span
                    class="badge text-bg-danger"
                    id="qtd-carrinho"
                >0</span>

            </a>

        </div>

    </header>


    <!-- ========================================
         FORMULÁRIO DO CARRINHO
    ======================================== -->

    <form
        method="post"
        action="../carrinho/carrinho.php"
        id="form_produtos"
    >

        <input
            type="hidden"
            name="produtos"
            id="produtos"
        >

    </form>


    <!-- Mensagem de produto adicionado -->
    <p id="mensagem" class="msg" aria-live="polite"></p>


    <!-- ========================================
         ÁREA PRINCIPAL DO PRODUTO
    ======================================== -->

    <main class="quadro">


        <!-- ========================================
             IMAGENS MENORES
        ======================================== -->

        <div class="variaveis" aria-label="Outras fotos do produto">

            <?php foreach ($imagens as $indice => $imagem): ?>

                <?php
                    // A primeira imagem será a principal
                    if ($indice === 0) {
                        continue;
                    }
                ?>

                <img
                    src="<?= escapar('../' . $imagem) ?>"
                    alt="Foto <?= $indice + 1 ?> de <?= escapar($linha['nome']) ?>"
                    loading="lazy"
                >

            <?php endforeach; ?>

        </div>


        <!-- ========================================
             IMAGEM PRINCIPAL
        ======================================== -->

        <div class="principal">

            <img
                src="<?= escapar($fotoPrincipal) ?>"
                alt="Imagem principal de <?= escapar($linha['nome']) ?>"
            >

        </div>


        <!-- ========================================
             DESCRIÇÃO E ESPECIFICAÇÕES
        ======================================== -->

        <section class="descricao card border-0 shadow-sm p-4">


            <!-- NOME DO PRODUTO -->

            <h1 class="h3 fw-bold mb-2">

                <?= escapar($linha['nome']) ?>

            </h1>


            <!-- PREÇO -->

            <div class="fs-2 fw-bold text-success mb-3">

                R$
                <?= number_format(
                    (float)$linha['valor'],
                    2,
                    ',',
                    '.'
                ) ?>

            </div>


            <!-- DESCRIÇÃO -->

            <?php if (!empty($linha['descricao'])): ?>

                <p class="text-body-secondary mb-4">

                    <?= nl2br(escapar($linha['descricao'])) ?>

                </p>

            <?php endif; ?>


            <!-- TÍTULO DAS ESPECIFICAÇÕES -->

            <h2 class="h6 text-uppercase text-body-secondary fw-semibold mb-2">

                Especificações

            </h2>


            <!-- TABELA DE ESPECIFICAÇÕES -->

            <dl class="row g-2 small border-top border-bottom py-3 mb-4">


                <!-- COMPRIMENTO -->

                <dt class="col-5 text-body-secondary fw-normal">
                    Comprimento
                </dt>

                <dd class="col-7 mb-0 fw-semibold">
                    <?= medida($linha['comprimento'], 'cm') ?>
                </dd>


                <!-- LARGURA -->

                <dt class="col-5 text-body-secondary fw-normal">
                    Largura
                </dt>

                <dd class="col-7 mb-0 fw-semibold">
                    <?= medida($linha['largura'], 'cm') ?>
                </dd>


                <!-- PROFUNDIDADE -->

                <dt class="col-5 text-body-secondary fw-normal">
                    Profundidade
                </dt>

                <dd class="col-7 mb-0 fw-semibold">
                    <?= medida($linha['profundidade'], 'cm') ?>
                </dd>


                <!-- MATERIAL -->

                <dt class="col-5 text-body-secondary fw-normal">
                    Material
                </dt>

                <dd class="col-7 mb-0 fw-semibold">
                    <?= escapar($linha['material'] ?: '-') ?>
                </dd>


                <!-- COR -->

                <dt class="col-5 text-body-secondary fw-normal">
                    Cor
                </dt>

                <dd class="col-7 mb-0 fw-semibold">
                    <?= escapar($linha['cor'] ?: '-') ?>
                </dd>


                <!-- PESO -->

                <dt class="col-5 text-body-secondary fw-normal">
                    Peso
                </dt>

                <dd class="col-7 mb-0 fw-semibold">
                    <?= medida($linha['peso'], 'g') ?>
                </dd>


            </dl>


            <!-- ========================================
                 BOTÕES
            ======================================== -->

            <div class="acoes-produto">


                <!-- BOTÃO COMPRAR -->

                <button
                    type="button"
                    class="btn btn-success btn-lg  w-100 mb-3 "
                    onclick='fnAdicionarNoCarrinho(
                        <?= (int)$linha['id'] ?>,
                        <?= json_encode(
                            $linha['nome'],
                            JSON_HEX_APOS |
                            JSON_HEX_QUOT |
                            JSON_HEX_TAG |
                            JSON_HEX_AMP
                        ) ?>
                    )'
                >

                    <i class="bi bi-cart-plus me-1 "></i>

                    Comprar

                </button>


                <!-- CONTINUAR COMPRANDO -->

                <a
                    href="produtos1.php"
                    class="btn btn-outline-secondary btn-lg  w-100"
                >

                    <i class="bi bi-arrow-left me-1"></i>

                    Continuar Comprando

                </a>


            </div>

        </section>

    </main>


    <!-- ========================================
         JAVASCRIPT
    ======================================== -->

    <script src="/js/app.js"></script>

</body>
</html>