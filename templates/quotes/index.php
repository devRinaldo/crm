<section class="section">
    <div class="section-header">
        <h1>Orçamentos</h1>
        <a class="btn" href="index.php?page=quotes&amp;action=create">+ Novo orçamento</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Cliente</th>
                <th>Total</th>
                <th>Status</th>
                <th>Emitido</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($quotes as $quote): ?>
                <tr>
                    <td>#<?= (int) $quote['id'] ?></td>
                    <td><?= htmlspecialchars($quote['client_name']) ?></td>
                    <td>R$ <?= number_format((float) $quote['total'], 2, ',', '.') ?></td>
                    <td><span class="status status-<?= htmlspecialchars($quote['status']) ?>"><?= ucfirst($quote['status']) ?></span></td>
                    <td><?= date('d/m/Y H:i', strtotime($quote['issued_at'])) ?></td>
                    <td class="table-actions">
                        <a href="index.php?page=quotes&amp;action=show&amp;id=<?= (int) $quote['id'] ?>">Detalhes</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($quotes)): ?>
                <tr>
                    <td colspan="6">Nenhum orçamento cadastrado.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</section>
