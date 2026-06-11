<?php
session_start(); 

$pdo = require_once "config/database.php";

require_once "models/model/contatomodel.php";
require_once "models/dao/contatoDAO.php";

require_once "models/model/clientemodel.php";
require_once "models/dao/clienteDAO.php";


require_once "models/model/produtomodel.php";
require_once "models/dao/produtoDAO.php";

$mensagem = "";
$tipoMensagem = "";

if (isset($_SESSION['msg'])) {
    $mensagem = $_SESSION['msg'];
    $tipoMensagem = $_SESSION['tipo_msg'];
    unset($_SESSION['msg'], $_SESSION['tipo_msg']);
}

$contatoDAO = new contatoDAO();
$clienteDAO = new clienteDAO();
$produtoDAO = new produtoDAO();
$acao = $_GET['acao'] ?? '';

if ($acao === 'salvar_contato') {
    $newContato = new Contato($_POST['nome'], $_POST['email'], $_POST['telefone']);
    $contatoDAO->create($newContato);
    header("Location: index.php?pagina=contatos");
    exit;
}
if ($acao === 'atualizar_contato') {
    $contatoEditado = new Contato($_POST['nome'], $_POST['email'], $_POST['telefone'], $_POST['id']);
    $contatoDAO->update($contatoEditado);
    header("Location: index.php?pagina=contatos&mensagem=editado");
    exit;
}

if ($acao === 'excluir_contato') {
    $contatoDAO->deleteById($_GET['id']);
    header("Location: index.php?pagina=contatos");
    exit;
}





if ($acao === 'salvar_cliente') {
    $nomeImagem = null;
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $extensao = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $nomeImagem = uniqid('cli_') . '.' . $extensao;
        move_uploaded_file($_FILES['imagem']['tmp_name'], 'uploads/' . $nomeImagem);
    }
    
    $newCliente = new Cliente($_POST['nome'], $_POST['cpf'], $_POST['email'], $_POST['telefone'], $_POST['endereco'], $nomeImagem);
    $clienteDAO->create($newCliente);
    header("Location: index.php?pagina=clientes");
    exit;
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

    $clienteAtualizado = new Cliente($nome, $cpf, $email, $telefone, $endereco, $nomeImagem, $id);
    $clienteDAO->update($clienteAtualizado);

    header("Location: index.php?pagina=clientes&mensagem=editado");
    exit;
}

if ($acao === 'excluir_cliente') {
    $clienteDAO->deleteById($_GET['id']);
    header("Location: index.php?pagina=clientes");
    exit;
}




if ($acao === 'salvar_produto') {
    $nomeImagem = null; 
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $extensao = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $nomeImagem = uniqid('prod_') . '.' . $extensao;
        move_uploaded_file($_FILES['imagem']['tmp_name'], 'uploads/' . $nomeImagem);
    }
    $newProduto = new Produto($_POST['nome'], $_POST['descricao'], $_POST['preco'], $_POST['estoque'], $nomeImagem);
    $produtoDAO->create($newProduto);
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

    $produtoAtualizado = new Produto($nome, $descricao, $preco, $estoque, $imagem, $id);
    $produtoDAO->update($produtoAtualizado);

    header("Location: index.php?pagina=produtos&mensagem=editado");
    exit;
}

if ($acao === 'excluir_produto') {
    $produtoDAO->deleteById($_GET['id']);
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
        $contato = $contatoDAO->read($_GET['id']);
        include "views/contatos/editar.php";
        break;

    case 'contatos':
        $contatos = $contatoDAO->readAll();
        include "views/contatos/lista.php";
        break;

    case 'clientes':
        $clientes = $clienteDAO->readAll();
        include "views/clientes/lista.php";
        break;


    case 'cliente_form':
        include "views/clientes/form.php";
        break;

    case 'cliente_editar':
        $id = $_GET['id'];
        $cliente = $clienteDAO->read($_GET['id']);
        include "views/clientes/editar.php";
        break;

    case 'produtos':
        $produtos = $produtoDAO->readAll();
        include "views/produtos/lista.php";
        break;

    case 'produto_form':
        include "views/produtos/form.php";
        break;
    
    case 'produto_editar':
        $id = $_GET['id'];
        $produto = $produtoDAO->read($_GET['id']);
        include "views/produtos/editar.php";
        break;

    default:
        $contatos = $contatoDAO->readAll();
        include "views/contatos/lista.php";
        break;
}

echo "<footer class='footer'>&copy; 2026 - Desenvolvido por My Group ®";
echo "<br><br>ZORA é CRUD em cifra de César, com deslocamento de -3 posições.</footer>";
echo "</body></html>";
?>