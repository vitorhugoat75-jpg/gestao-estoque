<?php
require_once "conexao.php";
require_once "funcoes.php";
if (isset($_GET['busca'])) {
    $pesquisa = $_GET['busca'];
    $sql = "SELECT * FROM produtos WHERE nome LIKE :pesquisa AND (tipo IS NULL OR tipo != 'destaque')";
    $comando = $conexao->prepare($sql);
    $comando->bindValue(':pesquisa', '%' . $pesquisa . '%');
} else {
    $categoria_selecionada = isset($_GET['cat']) ? $_GET['cat'] : 'super_premium';
    $sql = "SELECT * FROM produtos WHERE categoria = :cat AND (tipo IS NULL OR tipo != 'destaque')";
    $comando = $conexao->prepare($sql);
    $comando->bindParam(':cat', $categoria_selecionada);
}

$comando->execute();
$racoesDaLinha = $comando->fetchAll(PDO::FETCH_ASSOC);

$categoria_selecionada = isset($categoria_selecionada) ? $categoria_selecionada : "Resultados para: '" . $_GET['busca'] . "'";
if (isset($_GET['baixa_id']) && isset($_GET['qtd_atual'])) {
    $id_produto = $_GET['baixa_id'];
    $qtd_atual = $_GET['qtd_atual'];
    
    darBaixaEstoque($conexao, $id_produto, $qtd_atual);
    
    $redirect = "Vermais.php?" . ($_SERVER['QUERY_STRING']);
    $redirect = preg_replace('/&?baixa_id=[^&]*/', '', $redirect);
    $redirect = preg_replace('/&?qtd_atual=[^&]*/', '', $redirect);
    header("Location: " . $redirect);
    exit;
}

if (isset($_GET['add_id']) && isset($_GET['qtd_atual'])) {
    $id_produto = $_GET['add_id'];
    $qtd_atual = $_GET['qtd_atual'];
    
    adicionarEstoque($conexao, $id_produto, $qtd_atual);
    
    $redirect = "Vermais.php?" . ($_SERVER['QUERY_STRING']);
    $redirect = preg_replace('/&?add_id=[^&]*/', '', $redirect);
    $redirect = preg_replace('/&?qtd_atual=[^&]*/', '', $redirect);
    header("Location: " . $redirect);
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estoque - Linha Selecionada</title> 
    <link rel="stylesheet" href="css/style.css"> 
    <link rel="shortcut icon" href="img/iconeImperio.png">

</head>

 <?php include_once "header.php"; ?>

        <main class="container">
            <h2 class="titulo-estoque">Estoque: <?php echo ucfirst(str_replace('_', ' ', $categoria_selecionada)); ?></h2>
                   <?php if (!empty($racoesDaLinha)): ?>
            <p style="margin-bottom: 15px; color: #666; font-size: 14px;">
                Exibindo: <?php echo count($racoesDaLinha); ?> tipo(s) de ração nesta categoria.
            </p>
        <?php endif; ?>

        <p style="margin-bottom: 10px;">
           <a href="index.php" style="text-decoration: none; color:    #000000; font-weight: bold; background: #ecf6e9; padding: 10px 20px; border-radius: 5px; font-size: 16px; display: inline-block; transition: all 0.1s;" onmouseover="this.style.background='#3a9f35'; this.style.color='#ecf6e9'" onmouseout="this.style.background='#ecf6e9'; this.style.color='#000000'">
            Voltar
            </a>

        </p>

            <div class="flex">
                <?php foreach ($racoesDaLinha as $racao): ?>
                   <div class="racao-card">
                        <img src="img/<?php echo $racao['imagem']; ?>" alt="Ração">
                        <h3><?php echo $racao['nome']; ?></h3>
                        <p>Preço: R$ <?php echo number_format($racao['preco_venda'], 2, ',', '.'); ?></p>
                        <p style="font-weight: bold; margin: 5px 0; color: <?php echo $racao['estoque_atual'] < 5 ? '#ff4d4d' : '#333'; ?>;">
                                Estoque: <?php echo $racao['estoque_atual']; ?> un
                        </p>

                        <p style="margin-top: 10px; display: flex; gap: 10px; justify-content: center;">
                            <?php if ($racao['estoque_atual'] > 0): ?> 
                                <a href="Vermais.php?<?php echo $_SERVER['QUERY_STRING']; ?>&baixa_id=<?php echo $racao['id']; ?>&qtd_atual=<?php echo $racao['estoque_atual']; ?>" 
                                   style="background-color: #ff4d4d; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 13px; font-weight: bold; transition: all 0.1s;" 
                                   onmouseover="this.style.filter='brightness(85%)'" 
                                   onmouseout="this.style.filter='brightness(100%)'"> 
                                   Dar Baixa (-1) 
                                </a> 
                            <?php else: ?> 
                                <span style="color: #ff4d4d; font-weight: bold; font-size: 13px; align-self: center;">Sem Estoque</span> 
                            <?php endif; ?> 
                             
                            <a href="Vermais.php?<?php echo $_SERVER['QUERY_STRING']; ?>&add_id=<?php echo $racao['id']; ?>&qtd_atual=<?php echo $racao['estoque_atual']; ?>" 
                               style="background-color: #2ecc71; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 13px; font-weight: bold; transition: all 0.1s;" 
                               onmouseover="this.style.filter='brightness(85%)'" 
                               onmouseout="this.style.filter='brightness(100%)'"> 
                               Adicionar (+1) 
                            </a> 
                        </p>
            </div>
        <?php endforeach; ?>
</div>
</main>

<?php include_once "footer.php"; ?>

</body>
</html>
