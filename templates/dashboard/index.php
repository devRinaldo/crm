<section class="section">
    <h1>Visão geral</h1>
    <div class="stats">
        <div class="card">
            <span class="label">Clientes</span>
            <strong><?= (int) $clientsCount ?></strong>
        </div>
        <div class="card">
            <span class="label">Produtos</span>
            <strong><?= (int) $productsCount ?></strong>
        </div>
        <div class="card">
            <span class="label">Orçamentos</span>
            <strong><?= (int) $quotesCount ?></strong>
        </div>
    </div>
    <div class="panel">
        <h2>Últimos orçamentos</h2>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Cliente</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Data</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentQuotes as $quote): ?>
                    <tr>
                        <td><a href="index.php?page=quotes&amp;action=show&amp;id=<?= (int) $quote['id'] ?>">#<?= (int) $quote['id'] ?></a></td>
                        <td><?= htmlspecialchars($quote['client_name']) ?></td>
                        <td>R$ <?= number_format((float) $quote['total'], 2, ',', '.') ?></td>
                        <td><span class="status status-<?= htmlspecialchars($quote['status']) ?>"><?= ucfirst($quote['status']) ?></span></td>
                        <td><?= date('d/m/Y H:i', strtotime($quote['issued_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($recentQuotes)): ?>
                    <tr>
                        <td colspan="5">Nenhum orçamento ainda.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
