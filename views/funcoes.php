<?php
function obterContatos(): array {
    global $pdo; 
    
    try {
        $stmt = $pdo->prepare("SELECT id, nome, email, telefone, created_at FROM contatos");
        $stmt->execute();
        

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Erro ao obter contatos: " . $e->getMessage());
    }
}


function exibirTabelaContatos(array $contatos): void {
    if (empty($contatos)) {
        echo "<div class='container'>\n";
        echo "  <div class='no-contacts'>\n";
        echo "    <i class='fas fa-inbox'></i>\n";
        echo "    <h2>Nenhum contato encontrado</h2>\n";
        echo "    <p style='margin-top: 1rem; color: #7f8c8d;'>Adicione seu primeiro contato para começar.</p>\n";
        echo "  </div>\n";
        echo "</div>\n";
        return;
    }

    echo "<div class='table-container'>\n";
    echo "<table>\n";
    echo "  <thead>\n";
    echo "    <tr>\n";
    echo "      <th><i></i>#</th>\n";
    echo "      <th><i type='text'></i> Nome</th>\n";
    echo "      <th><i type='email'></i> E-mail</th>\n";
    echo "      <th><i type='tel'></i> Telefone</th>\n";
    echo "      <th><i type='date'></i> Data de criação</th>\n";
    echo "    </tr>\n";
    echo "  </thead>\n";
    echo "  <tbody>\n";

    

    foreach ($contatos as $indice => $contato) {
        $num   = $indice + 1;
        $nome  = htmlspecialchars($contato['nome'] ?? '');
        $email = htmlspecialchars($contato['email'] ?? '');
        $telefone = htmlspecialchars($contato['telefone'] ?? '');
        $created_at = htmlspecialchars($contato['created_at'] ?? '');
        echo "    <tr>\n";
        echo "      <td>{$num}</td>\n";
        echo "      <td>{$nome}</td>\n";
        echo "      <td>{$email}</td>\n";
        echo "      <td>{$telefone}</td>\n";
        echo "      <td>{$created_at}</td>\n";
        echo "    </tr>\n";
    }

    echo "  </tbody>\n";
    echo "</table>\n";
    echo "</div>\n";
}
?>