<?php
require_once "config/database.php";

class produtoDAO {
    private $conn; 

    // Construtor: obtém a conexão
    public function __construct() {
        $this->conn = database::getConexao();
    }

    //CREATE - insere uma Pessoa no banco
    public function create(Produto $p) {
        $sql = "INSERT INTO produtos (nome, descricao, preco, estoque, imagem) VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            $p->getNome(),
            $p->getDescricao(),
            $p->getPreco(),
            $p->getEstoque(),
            $p->getImagem()
        ]);
        
        $p->setId($this->conn->lastInsertId());
        return $p; 
    }

    // READ — Busca Produto por ID
    public function read($id) {
        $sql = "SELECT * FROM produtos WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        $dados = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$dados) return null;
            $p = new Produto($dados['nome'], $dados['descricao'], $dados['preco'], $dados['estoque'], $dados['imagem']);
            $p->setId($dados['id']);
            return $p;
    }

    // READ ALL — Retorna array de objetos Produto
    public function readAll() {
        $sql = "SELECT * FROM produtos ORDER BY nome";
        $stmt = $this->conn->query($sql);
        $produtos = [];

        while ($dados = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $p = new Produto(
                $dados['nome'],
                $dados['descricao'],
                $dados['preco'],
                $dados['estoque'],
                $dados['imagem']
            );

            $p->setId($dados['id']);
            $produtos[] = $p;
        }
        
        return $produtos;
    }

    // UPDATE — Atualiza dados de uma Produto
    public function update(Produto $p) {
        $sql = "UPDATE produtos SET nome = ?, descricao = ?, preco = ?, estoque = ?, imagem = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            $p->getNome(),
            $p->getDescricao(),
            $p->getPreco(),
            $p->getEstoque(),
            $p->getImagem(),
            $p->getId()
        ]);
        return $p;
    }


    //DELETE por ID (sem precisar criar um objeto Produto)
    public function deleteById($id) {
        $sql = "DELETE FROM produtos WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
    }

}
?>