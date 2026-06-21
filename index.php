<?php
require_once "conexao.php";
$sql = "SELECT * FROM produtos WHERE tipo = 'destaque'";
$comando = $conexao->prepare($sql);
$comando->execute();
$listaProdutos = $comando->fetchAll(PDO::FETCH_ASSOC);
function checarStatusEstoque($quantidade) {
    if ($quantidade < 5) {
        return "<span style='color: #ff4d4d; font-weight: bold;'>Estoque Crítico ($quantidade un)</span>";
    } else {
        return "<span style='color: #2ecc71; font-weight: bold;'>Estoque OK ($quantidade un)</span>";
    }
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão Estoque Império</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://jsdelivr.net" rel="stylesheet">
    <link rel="shortcut icon" href="img/icone.png">
</head>
<body>
    <header class="header">
        <a href="index.php" title="Gestão Estoque Império" class="logo">
            <img src="img/iconeImperio.png" alt="Gestao Estoque Império" style="width: 15%; height:;">
        </a>

        <nav class="header-nav"> 
            <ul>
                <li><a href="index.php?pagina=Inicio" title="Inicio"> Inicio</a></li>
                <li><a href="index.php?pagina=Estoque" title="Estoque"> Estoque</a></li>
                <li><a href="index.php?pagina=Produtos" title="Produtos"> Produtos</a></li>
                <li><a href="index.php?pagina=Fornecedor"title="Fornecedor"> Fornecedor</a><li>
            </ul>
        </nav>
    </header>

         <section class="banner">
            <img src="img/banner.jpeg" alt="Banner Gestão Estoque Império">
         </section>
    <main class="container">
        <div class="flex">
            <?php foreach ($listaProdutos as $produto): ?>
                <div class="flex-card">
                    <a href="Vermais.php?cat=<?php echo $produto['categoria']; ?>">
                        <img src="img/<?php echo $produto['imagem']; ?>" alt="Ração">
                    </a>
                    <h3><?php echo $produto['nome']; ?></h3>
                    <p><?php echo checarStatusEstoque($produto['estoque_atual']); ?></p>
                    <p>
                        <a class="bottom-ver-mais" href="Vermais.php?cat=<?php echo $produto['categoria']; ?>">Ver mais</a>
                    </p>
                </div>  
            <?php endforeach; ?>
        </div> 
    </main>
        <footer class="main-footer">
            <p>&copy; 2026 Gestão Estoque Império. Todos os direitos reservados.</p>
        </footer>
</body>
</html>