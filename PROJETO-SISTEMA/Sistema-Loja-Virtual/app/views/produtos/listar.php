<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Produtos da Loja</title>
</head>
<body>
    <h1>Nossos Produtos</h1>
    
    <?php if (!empty($produtos)): ?>
        <ul>
            <?php foreach ($produtos as $produto): ?>
                <li>
                    <h3><?php echo htmlspecialchars($produto['nome']); ?></h3>
                    <p>Preço: R$ <?php echo htmlspecialchars(number_format($produto['preco'], 2, ',', '.')); ?></p>
                    <p><?php echo htmlspecialchars($produto['descricao']); ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Nenhum produto encontrado.</p>
    <?php endif; ?>
</body>
</html>