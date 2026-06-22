<?php

function checarStatusEstoque($quantidade) {
    if ($quantidade < 5) {
        return "<span style='color: #ff4d4d; font-weight: bold;'>Estoque Crítico ($quantidade un)</span>";
    } else {
        return "<span style='color: #2ecc71; font-weight: bold;'>Estoque OK ($quantidade un)</span>";
    }
}

function calcularValorTotalEstoque($listaProdutos) {
    $totalGeral = 0;
    foreach ($listaProdutos as $produto) {
        $totalGeral += $produto['preco_venda'] * $produto['estoque_atual'];
    }
    return "R$ " . number_format($totalGeral, 2, ',', '.');
}

function darBaixaEstoque($conexao, $id, $estoque_atual) {
    if ($estoque_atual > 0) {
        $novo_estoque = $estoque_atual - 1;
        $sql = "UPDATE produtos SET estoque_atual = :novo_estoque WHERE id = :id";
        $comando = $conexao->prepare($sql);
        $comando->bindValue(':novo_estoque', $novo_estoque, PDO::PARAM_INT);
        $comando->bindValue(':id', $id, PDO::PARAM_INT);
        $comando->execute();
        return true;
    }
    return false;
}

function adicionarEstoque($conexao, $id, $estoque_atual) {
    $novo_estoque = $estoque_atual + 1;
    $sql = "UPDATE produtos SET estoque_atual = :novo_estoque WHERE id = :id";
    $comando = $conexao->prepare($sql);
    $comando->bindValue(':novo_estoque', $novo_estoque, PDO::PARAM_INT);
    $comando->bindValue(':id', $id, PDO::PARAM_INT);
    $comando->execute();
    return true;
}

?>
