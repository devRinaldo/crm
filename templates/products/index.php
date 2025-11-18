<section class="section">
    <div class="section-header">
        <h1>Produtos e serviços</h1>
        <a class="btn" href="index.php?page=products&amp;action=create">+ Novo</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Preço unitário</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= htmlspecialchars($product['name']) ?></td>
                    <td><?= htmlspecialchars($product['description']) ?></td>
                    <td>R$ <?= number_format((float) $product['unit_price'], 2, ',', '.') ?></td>
                    <td class="table-actions">
                        <a href="index.php?page=products&amp;action=edit&amp;id=<?= (int) $product['id'] ?>">Editar</a>
                        <form method="post" action="index.php?page=products&amp;action=delete&amp;id=<?= (int) $product['id'] ?>" onsubmit="return confirm('Confirma exclusão?');">
                            <button type="submit" class="link">Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($products)): ?>
                <tr>
                    <td colspan="4">Cadastre seu primeiro produto ou serviço.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</section>
