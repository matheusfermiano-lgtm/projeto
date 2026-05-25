<?php

function listarProdutos($pdo) {
    $stmt = $pdo->query("SELECT * FROM produtos ORDER BY nome ASC");
    return $stmt->fetchAll();
}


function salvarProduto($pdo, $nome, $descricao, $preco, $estoque, $imagem) {
    $sql = "INSERT INTO produtos (nome, descricao, preco, estoque, imagem) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$nome, $descricao, $preco, $estoque, $imagem]);
}

function buscarProdutoPorId($conexao, $id) {
    $sql = "SELECT * FROM produtos WHERE id = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function atualizarProduto($conexao, $id, $nome, $descricao, $preco, $estoque, $imagem) {
    try {
        $sql = "UPDATE produtos SET nome = ?, descricao = ?, preco = ?, estoque = ?, imagem = ? WHERE id = ?";
        $stmt = $conexao->prepare($sql);
        return $stmt->execute([$nome, $descricao, $preco, $estoque, $imagem, $id]);
    } catch (PDOException $e) {
        return false;
    }
}

function excluirProduto($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = ?");
    return $stmt->execute([$id]);
}