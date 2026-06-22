<?php 
require_once "conexao.php"; 
require_once "funcoes.php"; 
$sql = "SELECT * FROM produtos WHERE tipo = 'destaque'"; 
$comando = $conexao->prepare($sql); 
$comando->execute(); 
$listaProdutos = $comando->fetchAll(PDO::FETCH_ASSOC); 
?> 
<!DOCTYPE html> 
<html lang="pt-br"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Gestão Estoque Império</title> 
    <link rel="stylesheet" href="css/style.css"> 
    <link rel="shortcut icon" href="img/iconeImperio.png"> 
</head> 
<body> 

    <?php include_once "header.php"; ?> 

    <div class="banner" style="display: flex; justify-content: center; width: 100%;"> 
        <img src="img/banner.jpeg" alt="Banner Gestão Estoque Império" style="width: 70%; height: auto; display: block; margin: 0 auto;"> 
    </div> 

    <main class="container" id="produtos-secao" style="margin-top: 30px;"> 
        <div class="flex"> 
            <?php if (empty($listaProdutos)): ?> 
                <p style="text-align: center; width: 100%; font-weight: bold; margin: 20px;"> 
                    Nenhum produto em destaque encontrado. 
                </p> 
            <?php else: ?> 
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
            <?php endif; ?> 
        </div> 
    </main> 

    <?php include_once "footer.php"; ?> 
</body> 
</html>

