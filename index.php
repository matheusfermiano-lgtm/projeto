<?php
session_start(); 

$pdo = require_once "config/database.php";
require_once "models/contatomodel.php";
require_once "models/clientemodel.php";
require_once "models/produtomodel.php";

$mensagem = "";
$tipoMensagem = "";

if (isset($_SESSION['msg'])) {
    $mensagem = $_SESSION['msg'];
    $tipoMensagem = $_SESSION['tipo_msg'];
    unset($_SESSION['msg'], $_SESSION['tipo_msg']);
}

$acao = $_GET['acao'] ?? '';

if ($acao === 'salvar_contato') {
    salvarContato($pdo, $_POST['nome'], $_POST['email'], $_POST['telefone']);
    header("Location: index.php?pagina=contatos");
    exit;
}
if ($acao === 'atualizar_contato') {
    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];

    atualizarContato($pdo, $id, $nome, $email, $telefone);
    
    header("Location: index.php?pagina=contatos&mensagem=editado");
    exit;
}

if ($acao === 'salvar_cliente') {
    $nomeImagem = null;
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $extensao = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $nomeImagem = uniqid('cli_') . '.' . $extensao;
        move_uploaded_file($_FILES['imagem']['tmp_name'], 'uploads/' . $nomeImagem);
    }
    
    $resultado = salvarCliente($pdo, $_POST['nome'], $_POST['cpf'], $_POST['email'], $_POST['telefone'], $_POST['endereco'], $nomeImagem);
    
    if ($resultado === true) {
        header("Location: index.php?pagina=clientes&mensagem=sucesso");
        exit;
    } else {
        $_SESSION['msg'] = $resultado;
        $_SESSION['tipo_msg'] = "erro";
        header("Location: index.php?pagina=cliente_form");
        exit;
    }
}
if ($acao === 'atualizar_cliente') {
    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $cpf = $_POST['cpf'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $endereco = $_POST['endereco'];
    
    $nomeImagem = $_POST['imagem_atual'];

    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $extensao = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $nomeImagem = uniqid('cli_') . '.' . $extensao;
        move_uploaded_file($_FILES['imagem']['tmp_name'], 'uploads/' . $nomeImagem);
        
        if (!empty($_POST['imagem_atual']) && file_exists('uploads/' . $_POST['imagem_atual'])) {
            unlink('uploads/' . $_POST['imagem_atual']);
        }
    }

    atualizarCliente($pdo, $id, $nome, $cpf, $email, $telefone, $endereco, $nomeImagem);
    
    header("Location: index.php?pagina=clientes&mensagem=editado");
    exit;
}



if ($acao === 'salvar_produto') {
    $nomeImagem = null; 
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $extensao = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $nomeImagem = uniqid('prod_') . '.' . $extensao;
        move_uploaded_file($_FILES['imagem']['tmp_name'], 'uploads/' . $nomeImagem);
    }
    salvarProduto($pdo, $_POST['nome'], $_POST['descricao'], $_POST['preco'], $_POST['estoque'], $nomeImagem);
    header("Location: index.php?pagina=produtos");
    exit;
}
if ($acao === 'atualizar_produto') {
    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $preco = $_POST['preco'];
    $estoque = $_POST['estoque'];
    $imagem = $_POST['imagem'];

    atualizarProduto($pdo, $id, $nome, $descricao, $preco, $estoque, $imagem);

    header("Location: index.php?pagina=produtos&mensagem=editado");
    exit;
}

if ($acao === 'excluir_contato') {
    excluirContato($pdo, $_GET['id']);
    header("Location: index.php?pagina=contatos");
    exit;
}

if ($acao === 'excluir_cliente') {
    excluirCliente($pdo, $_GET['id']);
    header("Location: index.php?pagina=clientes");
    exit;
}

if ($acao === 'excluir_produto') {
    excluirProduto($pdo, $_GET['id']);
    header("Location: index.php?pagina=produtos");
    exit;
}


include "views/cabecalho.php";

$pagina = $_GET['pagina'] ?? 'contatos';

switch ($pagina) {
    case 'contato_form':
        include "views/contatos/form.php";
        break;

    case 'contato_editar':
        $id = $_GET['id'];
        $contato = buscarContatoPorId($pdo, $id);
        include "views/contatos/editar.php";
        break;

    case 'clientes':
        $clientes = listarClientes($pdo);
        include "views/clientes/lista.php";
        break;

    case 'cliente_form':
        include "views/clientes/form.php";
        break;

    case 'cliente_editar':
        $id = $_GET['id'];
        $cliente = buscarClientePorId($pdo, $id);
        include "views/clientes/editar.php";
        break;

    case 'produtos':
        $produtos = listarProdutos($pdo);
        include "views/produtos/lista.php";
        break;

    case 'produto_form':
        include "views/produtos/form.php";
        break;
    
    case 'produto_editar':
        $id = $_GET['id'];
        $produto = buscarProdutoPorId($pdo, $id);
        include "views/produtos/editar.php";
        break;

    default:
        $contatos = listarContatos($pdo);
        include "views/contatos/lista.php";
        break;
}

echo "</body></html>";