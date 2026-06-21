<?php
require_once "conexao.php";
$categoria_selecionada = isset($_GET['cat']) ? $_GET['cat'] : 'super_premium';
$sql = "SELECT * FROM produtos WHERE categoria = '$categoria_selecionada' AND (tipo IS NULL OR tipo != 'destaque')";
$comando = $conexao->prepare($sql);
$comando->execute();
$racoesDaLinha = $comando->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Estoque - Linha Selecionada</title>
    <link rel="stylesheet" href="css/style.css"> 
</head>
 <header class="header">
    <div class="container">
        <nav class="header-nav">
           
        
        </nav>
    </div>
</header>

        <main class="container">
            <h2 class="titulo-estoque">Estoque: <?php echo ucfirst(str_replace('_', ' ', $categoria_selecionada)); ?></h2>
            <p style="margin-bottom: 10px;">
            <a href="index.php" class="btn" style="background: linear-gradient(to bottom, #144115, rgba(0,0,0,0)) font-weight: bold;">← Voltar </a>
            </p>
            <div class="flex">
                <?php foreach ($racoesDaLinha as $racao): ?>
                   <div class="racao-card">
                        <img src="img/<?php echo $racao['imagem']; ?>" alt="Ração">
                        <h3><?php echo $racao['nome']; ?></h3>
                        <p>Preço: R$ <?php echo number_format($racao['preco_venda'], 2, ',', '.'); ?></p>
                        <p>Estoque: <?php echo $racao['estoque_atual']; ?> un</p>
                    </div>
                <?php endforeach; ?>
            </div>
        </main>

     <footer class="main-footer">
            <p>&copy; 2026 Gestão Estoque Império. Todos os direitos reservados.</p>
        </footer>
</body>
</html>
