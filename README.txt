EXERCÍCIOS DE FIXAÇÃO – PROJETO https://tini.click/134
Contexto Inicial
O desenvolvimento de software moderno vai muito além de simplesmente escrever código que funciona.
À medida que os sistemas crescem em complexidade, a forma como organizamos e estruturamos nosso código passa a ser tão importante quanto a própria lógica implementada.
 
Como visto em aula passada, o projeto PHP https://tini.click/134 demonstra três pilares fundamentais de uma aplicação web bem construída:
Separação de responsabilidades — cada arquivo tem uma função clara e bem delimitada;
Reutilização de código — funções e componentes são escritos uma vez e reaproveitados em múltiplos contextos;
Configuração centralizada — parâmetros sensíveis (como credenciais de banco de dados) ficam isolados em um único ponto de controle.
 
O projeto-base é composto por quatro arquivos PHP, cada um com uma responsabilidade específica:
 
Arquivo
Diretiva de Inclusão
Responsabilidade
config.php
require_once
Constantes de configuração do banco de dados
cabecalho.php
include
Estrutura HTML inicial, CSS básico e cabeçalho visual
funcoes.php
include_once
Funções reutilizáveis de negócio e renderização
index.php
— (orquestrador)
Ponto de entrada: inclui os demais e executa o fluxo principal

 
O ponto de entrada index.php usa require_once para incluir config.php — garantindo que, se o arquivo de configuração não for encontrado,
a execução seja interrompida imediatamente com um erro fatal. 
O cabecalho.php é incluído com include (um aviso simples caso não encontre, sem interromper a execução), e funcoes.php usa include_once, evitando redeclaração acidental de funções.
 
A função obterContatos() retorna atualmente um array estático com dados fictícios.
Nos exercícios a seguir, você irá evoluir esse projeto progressivamente: criará o banco de dados real, substituirá os dados estáticos por consultas SQL, 
adicionará formulários de cadastro e expandirá o sistema para gerenciar contatos, clientes e produtos.

Exercício 1 — Criação do Banco de Dados
Objetivo
Criar a estrutura de banco de dados MySQL que servirá de base para todos os exercícios seguintes.
Contexto
Atualmente o projeto usa dados estáticos em arrays PHP. Para evoluir para uma aplicação real, precisamos de um banco de dados relacional. 
Neste exercício você criará o banco agenda com três tabelas que se relacionam entre si: contatos, clientes e produtos.
Tarefas
1.    Acesse o MySQL via terminal ou ferramenta como phpMyAdmin / DBeaver.
2.    Crie o banco de dados agenda com o charset correto:
 
CREATE DATABASE IF NOT EXISTS agenda
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
 
USE agenda;
 
3.    Crie a tabela contatos com os campos id, nome, email, telefone e created_at.
4.    Crie a tabela clientes com os campos id, nome, cpf, email, telefone, endereco e created_at. O campo cpf deve ser único.
5.    Crie a tabela produtos com os campos id, nome, descricao, preco (DECIMAL 10,2), estoque (INT) e created_at.
6.    Insira pelo menos três registros de exemplo em cada tabela usando INSERT INTO.
7.    Execute SELECT * em cada tabela para confirmar que os dados foram inseridos corretamente.
 
📌  Dica — Tipos de dados importantes
Use INT AUTO_INCREMENT PRIMARY KEY para chaves primárias.
Use VARCHAR(100) para nomes e e-mails.
Use VARCHAR(14) para telefones e CPF.
Use DECIMAL(10,2) para valores monetários (ex.: preço).
Use TIMESTAMP DEFAULT CURRENT_TIMESTAMP para o campo created_at.

 
Resultado esperado
Ao final deste exercício, o banco agenda deve existir com as três tabelas criadas e populadas com dados de teste.

 

Exercício 2 — Conexão PDO e Tratamento de Erros
Objetivo
Ativar a conexão real com o banco de dados no arquivo config.php, utilizando PDO e tratamento adequado de exceções.
Contexto
O arquivo config.php atual contém a linha de conexão PDO comentada. Neste exercício você irá descomentar e aprimorar essa conexão, tornando-a robusta e reutilizável.
Tarefas
8.    Abra config.php e remova o comentário da linha de conexão PDO.
9.    Configure as opções do PDO para que ele lance exceções em caso de erro, retorne os resultados como arrays associativos e use o modo de emulação de prepared statements desativado:
 
<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'agenda');
 
try {
	$dsn = 'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4';
	$pdo = new PDO($dsn, DB_USER, DB_PASS, [
    	PDO::ATTR_ERRMODE        	=> PDO::ERRMODE_EXCEPTION,
    	PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    	PDO::ATTR_EMULATE_PREPARES   => false,
	]);
} catch (PDOException $e) {
	die('Erro de conexão: ' . $e->getMessage());
}
 
10.  Teste a conexão acessando index.php no navegador. Se a página carregar sem erros, a conexão está funcionando.
11.  Responda no comentário do arquivo: qual a diferença entre PDO::ERRMODE_EXCEPTION e PDO::ERRMODE_SILENT?
 
Resultado esperado
A variável $pdo deve estar disponível globalmente após a inclusão de config.php, e qualquer erro de conexão deve ser capturado e exibido de forma controlada.

 

Exercício 3 — Listagem de Contatos via Banco de Dados
Objetivo
Substituir o array estático em funcoes.php por uma consulta real ao banco de dados, buscando os contatos cadastrados na tabela contatos.
Contexto
A função obterContatos() atualmente retorna dados fixos no código. Isso é inviável em uma aplicação real. Você irá refatorá-la para consultar o banco de dados via PDO.
Tarefas
12.  Abra funcoes.php e modifique a função obterContatos() para receber o objeto $pdo como parâmetro.
13.  Dentro da função, execute uma query SELECT que retorne todos os contatos ordenados por nome:
 
function obterContatos(PDO $pdo): array {
	$stmt = $pdo->query('SELECT * FROM contatos ORDER BY nome');
	return $stmt->fetchAll();
}
 
14.  Atualize a chamada em index.php para passar $pdo como argumento: obterContatos($pdo).
15.  Verifique se a tabela HTML exibe os contatos do banco corretamente.
16.  Adicione manualmente um novo contato direto no banco (via INSERT) e recarregue a página para confirmar que ele aparece.
 
💡  Dica — fetchAll() vs fetch()
fetchAll() retorna todos os registros de uma vez como array de arrays.
fetch() retorna apenas um registro por chamada — útil quando você sabe que espera no máximo um resultado.

 
Resultado esperado
A página deve exibir na tabela HTML os contatos exatamente como estão cadastrados no banco de dados, sem nenhum dado hardcoded no PHP.

 

Exercício 4 — Formulário de Cadastro de Contatos
Objetivo
Criar uma página com formulário HTML para inserir novos contatos no banco de dados, utilizando prepared statements para prevenir SQL Injection.
Contexto
Com a listagem funcionando, o próximo passo natural é permitir que o usuário insira novos registros sem precisar acessar o banco diretamente. Neste exercício você criará o arquivo cadastro_contato.php.
Tarefas
17.  Crie o arquivo cadastro_contato.php que inclua config.php e cabecalho.php.
18.  Adicione um formulário HTML com os campos: Nome, E-mail e Telefone, com método POST apontando para a própria página (action="").
19.  Implemente o processamento do formulário usando prepared statements:
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$nome     = trim($_POST['nome'] 	?? '');
	$email    = trim($_POST['email']	?? '');
	$telefone = trim($_POST['telefone'] ?? '');
 
	if ($nome && $email) {
    	$stmt = $pdo->prepare(
        	'INSERT INTO contatos (nome, email, telefone) VALUES (?, ?, ?)'
    	);
    	$stmt->execute([$nome, $email, $telefone]);
    	header('Location: index.php');
    	exit;
	}
}
 
20.  Adicione validação básica: nome e e-mail são obrigatórios. Exiba uma mensagem de erro se estiverem vazios.
21.  Adicione um link em index.php para a página de cadastro.
 
⚠️  Por que Prepared Statements?
Prepared statements separam o SQL dos dados — o banco interpreta os dados como valores, nunca como instruções.
Sem eles, um atacante poderia inserir SQL malicioso no formulário e manipular o banco.
Exemplo de ataque (SQL Injection): inserir no campo nome o valor:  ' OR '1'='1

 
Resultado esperado
O formulário deve cadastrar novos contatos no banco e redirecionar para index.php, onde o novo contato aparece na listagem.

 
Exercício 5 — Edição e Exclusão de Contatos
Objetivo
Implementar as operações de edição (UPDATE) e exclusão (DELETE) de contatos, completando o CRUD básico.
Contexto
Com Create e Read implementados nos exercícios anteriores, agora você irá adicionar Update e Delete, completando o ciclo CRUD — a base de qualquer sistema de gerenciamento de dados.
Tarefas
22.  Na tabela de contatos em index.php, adicione duas colunas extras: uma com botão Editar (link para editar_contato.php?id=X) e outra com botão Excluir (link para excluir_contato.php?id=X).
23.  Crie editar_contato.php. Esta página deve: (a) receber o id via GET, (b) buscar o contato no banco com WHERE id = ?, (c) exibir um formulário pré-preenchido com os dados atuais, (d) ao enviar, executar UPDATE usando prepared statements.
24.  Crie excluir_contato.php. Esta página deve: (a) receber o id via GET, (b) executar DELETE FROM contatos WHERE id = ? usando prepared statement, (c) redirecionar de volta para index.php.
25.  Adicione uma confirmação antes de excluir. Sugestão: exiba uma página de confirmação com os dados do contato antes de efetuar a exclusão.
 
💡  Dica — Proteção contra exclusão acidental
Nunca execute um DELETE direto por GET sem confirmação — qualquer bot ou crawler poderia acionar o link e deletar dados.
Uma solução simples: a página excluir_contato.php exibe os dados e um formulário POST com um botão de confirmação.

 
Resultado esperado
A listagem de contatos deve ter botões funcionais de editar e excluir. Ao editar, o formulário deve vir pré-preenchido. Ao excluir com confirmação, o registro deve desaparecer da listagem.

 

Exercício 6 — Módulo de Clientes
Objetivo
Criar um módulo completo de gerenciamento de clientes, reutilizando as funções e padrões estabelecidos nos exercícios anteriores.
Contexto
A tabela clientes possui campos adicionais em relação a contatos: CPF, endereço e uma estrutura de dados mais rica. Este exercício desafio você a aplicar tudo que aprendeu de forma mais independente, replicando e adaptando os padrões do módulo de contatos.
Tarefas
26.  Crie o arquivo funcoes_clientes.php com as funções obterClientes(PDO $pdo) e exibirTabelaClientes(array $clientes).
27.  Crie clientes.php: página de listagem de clientes, seguindo o mesmo padrão de index.php.
28.  Crie cadastro_cliente.php: formulário com os campos Nome, CPF, E-mail, Telefone e Endereço.
29.  Adicione validação de formato de CPF (pode ser uma validação simples de 14 caracteres com máscara 000.000.000-00).
30.  Implemente edição e exclusão de clientes, criando editar_cliente.php e excluir_cliente.php.
31.  Crie um menu de navegação em cabecalho.php com links para: Contatos, Clientes e Produtos.
 
🔁  Reutilização de código
Antes de escrever qualquer função nova, verifique se uma função existente em funcoes.php pode ser adaptada.
O objetivo é escrever o mínimo de código duplicado possível — cada lógica deve existir em um único lugar.

 
Resultado esperado
Um módulo de clientes completo, com listagem em tabela, formulário de cadastro com validação de CPF, e operações de edição e exclusão, tudo integrado ao menu de navegação.

 

Exercício 7 — Módulo de Produtos com Upload de Imagem
Objetivo
Criar um módulo de cadastro de produtos com campos numéricos (preço e estoque) e suporte ao upload de uma imagem do produto.
Contexto
O cadastro de produtos apresenta desafios diferentes dos módulos anteriores: precisa lidar com dados numéricos formatados (moeda) e com upload de arquivos. Esses são recursos muito comuns em sistemas de e-commerce e ERPs.
Tarefas
32.  Adicione o campo imagem (VARCHAR 255, nullable) na tabela produtos via ALTER TABLE.
33.  Crie funcoes_produtos.php com as funções obterProdutos(PDO $pdo) e exibirTabelaProdutos(array $produtos).
34.  Crie produtos.php: listagem de produtos com nome, descrição, preço formatado (R$ X.XXX,XX), estoque e imagem em miniatura.
35.  Crie cadastro_produto.php com o formulário (enctype="multipart/form-data") e os campos: Nome, Descrição, Preço, Estoque e Imagem.
36.  Implemente o processamento do upload de imagem:
 
if (!empty($_FILES['imagem']['name'])) {
	$extensao  = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
	$permitidos = ['jpg', 'jpeg', 'png', 'webp'];
 
	if (!in_array(strtolower($extensao), $permitidos)) {
    	$erro = 'Tipo de imagem não permitido.';
	} else {
    	$nomeArquivo = uniqid('prod_') . '.' . $extensao;
        move_uploaded_file($_FILES['imagem']['tmp_name'], 'uploads/' . $nomeArquivo);
	}
}
 
37.  Crie a pasta uploads/ na raiz do projeto e configure as permissões adequadas.
38.  Valide: preço deve ser um número positivo; estoque deve ser um inteiro não negativo.
 
⚠️  Segurança em uploads
Nunca confie na extensão enviada pelo usuário — verifique também o MIME type real do arquivo.
Salve os arquivos com um nome gerado pelo servidor (uniqid), nunca com o nome original do usuário.
Armazene os uploads fora da raiz pública sempre que possível.

 
Resultado esperado
O módulo de produtos deve exibir listagem com imagem em miniatura, preço formatado em reais e estoque. O formulário de cadastro deve processar o upload de imagem com validação de tipo de arquivo.

Exercício 8 — Busca e Paginação
Objetivo
Implementar um campo de busca e paginação na listagem de contatos, tornando a interface utilizável quando há muitos registros.
Contexto
Listar todos os registros de uma tabela funciona bem com poucos dados, mas em uma aplicação real uma tabela pode ter milhares de registros. Paginação e busca são recursos essenciais de usabilidade e performance.
Tarefas
39.  Adicione um formulário de busca (método GET) acima da tabela de contatos em index.php, com um campo de texto para pesquisar por nome ou e-mail.
40.  Modifique obterContatos() para aceitar um parâmetro de busca e um parâmetro de página:
 
function obterContatos(PDO $pdo, string $busca = '', int $pagina = 1,
                   	int $porPagina = 10): array {
	$offset = ($pagina - 1) * $porPagina;
	$termo  = '%' . $busca . '%';
	$stmt   = $pdo->prepare(
    	'SELECT * FROM contatos
      	WHERE nome LIKE ? OR email LIKE ?
      	ORDER BY nome
      	LIMIT ? OFFSET ?'
	);
	$stmt->execute([$termo, $termo, $porPagina, $offset]);
	return $stmt->fetchAll();
}
 
41.  Crie a função contarContatos(PDO $pdo, string $busca): int que retorna o total de registros para calcular o número de páginas.
42.  Implemente a navegação de paginação (links Anterior / Próximo / números de página) abaixo da tabela.
43.  Certifique-se de que a busca ativa é preservada ao mudar de página (passe o termo de busca como parâmetro GET junto com o número da página).
💡  Dica — Performance
Crie índices nas colunas nome e email da tabela contatos para acelerar as buscas com LIKE:
CREATE INDEX idx_nome ON contatos(nome);
CREATE INDEX idx_email ON contatos(email);

 Resultado esperado
A listagem de contatos deve ter um campo de busca funcional e paginação com no máximo 10 registros por página. Ao buscar, apenas os registros correspondentes devem ser exibidos, e a paginação deve respeitar o filtro de busca.

Exercício 9 — Separação em Camadas (Refatoração Final)
Objetivo
Refatorar o projeto completo separando explicitamente as responsabilidades em três camadas: banco de dados, regras de negócio e apresentação — aproximando a arquitetura de padrões profissionais como MVC.
Contexto
Ao longo dos exercícios anteriores, o projeto cresceu mas ainda mistura alguns tipos de responsabilidades nos mesmos arquivos. Uma prática avançada, usada em frameworks modernos como Laravel e Symfony, é separar o código em camadas bem definidas. Neste exercício você irá reorganizar o projeto nessa direção.
Nova estrutura de pastas proposta
 
projeto/
├── config/
│   └── database.php   	← conexão PDO
├── models/
│   ├── ContatoModel.php   ← queries SQL de contatos
│   ├── ClienteModel.php   ← queries SQL de clientes
│   └── ProdutoModel.php   ← queries SQL de produtos
├── views/
│   ├── cabecalho.php  	← template HTML reutilizável
│   ├── contatos/
│   │   ├── lista.php  	← template da listagem
│   │   └── form.php   	← template do formulário
│   └── clientes/ ...
├── uploads/           	← imagens enviadas
└── index.php              ← roteamento simples
 
Tarefas
44.  Crie a pasta config/ e mova a lógica de conexão para config/database.php. Este arquivo deve retornar o objeto $pdo:
 
<?php
// config/database.php
return new PDO(
    'mysql:host=localhost;dbname=agenda;charset=utf8mb4',
	'root', 'sua_senha',
	[PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
 	PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
);
 
45.  Crie models/ContatoModel.php como uma classe com métodos estaticamente organizados: findAll(), find(int $id), create(array $dados), update(int $id, array $dados), delete(int $id).
46.  Mova os templates HTML para a pasta views/. As views devem conter apenas HTML com variáveis PHP simples — sem lógica de banco de dados.
47.  Atualize index.php para funcionar como um roteador simples que decide qual view exibir com base em parâmetros GET.
48.  Garanta que todas as funcionalidades dos exercícios anteriores continuem funcionando após a refatoração.
49.  Documente as mudanças em um arquivo README.md explicando a nova estrutura de pastas e como executar o projeto.
 
🏆  Desafio Extra
Implemente uma classe Database usando o padrão Singleton, garantindo que apenas uma conexão PDO seja criada durante toda a execução do script.
Adicione tratamento de erros com try/catch em todas as operações de banco de dados nos Models.
Crie um sistema de flash messages para exibir confirmações de sucesso/erro após operações de CRUD.

 
Resultado esperado
O projeto deve ter uma estrutura de pastas organizada em camadas, com responsabilidades claras e código sem duplicação. 
A separação entre banco de dados, lógica de negócio e apresentação deve ser visível na organização dos arquivos.