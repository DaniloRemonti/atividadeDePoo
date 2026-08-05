<?php

require_once 'Contato.php';
require_once 'GerenciadorDeContatos.php';

session_start();



// 2. Verifica se o gerenciador já existe na sessão; se não, cria um novo
if (!isset($_SESSION['gerenciador'])) {
    $_SESSION['gerenciador'] = new GerenciadorDeContatos();
}
$gerenciadorDeContatos = $_SESSION['gerenciador'];


// 3. Processamento de formulários POST (Adicionar, Deletar, Atualizar)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Verifica qual ação foi enviada pelo formulário
    $acao = $_POST['acao'] ?? '';

    if ($acao === 'adicionar' && isset($_POST['nome'], $_POST['email'], $_POST['telefone'])) {
        $gerenciadorDeContatos->adicionarContato($_POST['nome'], $_POST['email'], $_POST['telefone']);
    }

    if ($acao === 'deletar' && isset($_POST['indice'])) {
        $gerenciadorDeContatos->deletarContato($_POST['indice']);
    }

    if ($acao === 'atualizar' && isset($_POST['indice'], $_POST['nome'], $_POST['email'], $_POST['telefone'])) {
        $gerenciadorDeContatos->atualizarContato($_POST['indice'], $_POST['nome'], $_POST['email'], $_POST['telefone']);
    }
}

// 4. Lógica de Busca (Usando GET para a URL ficar com o termo pesquisado)
$termoBusca = $_GET['busca'] ?? '';

if (!empty($termoBusca)) {
    // Se digitou algo na busca, traz apenas os resultados da busca
    $contatos = $gerenciadorDeContatos->buscarContatos($termoBusca);
} else {
    // Se não, traz todos os contatos
    $contatos = $gerenciadorDeContatos->getContatos();
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Gerenciador de Contatos</title>
</head>
<body>
    <h1>Gerenciador de Contatos</h1>    

    <!-- Exibindo a contagem total de contatos no sistema -->
    <h3>Total de Contatos: <?= $gerenciadorDeContatos->contarContatos() ?></h3>

    <!-- Formulário de Busca -->
    <form action="" method="GET" style="margin-bottom: 20px;">
        <input type="text" name="busca" placeholder="Buscar contato..." value="<?= htmlspecialchars($termoBusca) ?>">
        <button type="submit">Pesquisar</button>
        <a href="index.php"><button type="button">Limpar Busca</button></a>
    </form>

    <hr>

    <!-- Formulário para Adicionar -->
    <h2>Adicionar Novo Contato</h2>
    <form action="" method="post">
        <!-- Campo oculto para identificar a ação -->
        <input type="hidden" name="acao" value="adicionar">
        <input type="text" name="nome" placeholder="Nome" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="tel" name="telefone" placeholder="Telefone" required>
        <button type="submit">Adicionar Contato</button>
    </form>

    <hr>

    <h2>Lista de Contatos</h2>
    <ul>
        <?php foreach($contatos as $indice => $contato): ?>
            <li style="margin-bottom: 20px; border-bottom: 1px solid #ccc; padding-bottom: 10px;">
                
                <!-- Formulário para Atualizar (Ao invés de só exibir os dados, colocamos eles dentro de inputs) -->
                <form action="" method="POST" style="display:inline-block;">
                    <input type="hidden" name="acao" value="atualizar">
                    <input type="hidden" name="indice" value="<?= $indice ?>">
                    
                    <input type="text" name="nome" value="<?= htmlspecialchars($contato->getNome()) ?>" required>
                    <input type="email" name="email" value="<?= htmlspecialchars($contato->getEmail()) ?>" required>
                    <input type="tel" name="telefone" value="<?= htmlspecialchars($contato->getTelefone()) ?>" required>
                    
                    <button type="submit">Salvar Edição</button>
                </form>

                <!-- Formulário para Excluir -->
                <form action="" method="POST" style="display:inline-block;">
                    <input type="hidden" name="acao" value="deletar">
                    <input type="hidden" name="indice" value="<?= $indice ?>">
                    <button type="submit">Excluir</button>
                </form>
                
            </li>
        <?php endforeach; ?>
        
        <?php if(empty($contatos)): ?>
            <p>Nenhum contato encontrado.</p>
        <?php endif; ?>
    </ul>

</body>
</html>