<nav class="sidebar">
    <div class="brand"><?= htmlspecialchars($config['app']['name'] ?? 'CRM') ?></div>
    <ul>
        <li><a href="index.php">Dashboard</a></li>
        <li><a href="index.php?page=clients">Clientes</a></li>
        <li><a href="index.php?page=products">Produtos</a></li>
        <li><a href="index.php?page=quotes">Orçamentos</a></li>
        <li><a class="btn" href="index.php?page=quotes&amp;action=create">+ Novo orçamento</a></li>
    </ul>
</nav>
