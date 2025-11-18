<section class="section">
    <div class="section-header">
        <h1><?= htmlspecialchars($client['name']) ?></h1>
        <a class="btn" href="index.php?page=quotes&amp;action=create&amp;client=<?= (int) $client['id'] ?>">Novo orçamento</a>
    </div>
    <div class="panel">
        <p><strong>Email:</strong> <?= htmlspecialchars($client['email'] ?? '-') ?></p>
        <p><strong>Telefone:</strong> <?= htmlspecialchars($client['phone'] ?? '-') ?></p>
        <p><strong>Documento:</strong> <?= htmlspecialchars($client['document'] ?? '-') ?></p>
        <p><strong>Endereço:</strong> <?= nl2br(htmlspecialchars($client['address'] ?? '-')) ?></p>
    </div>
    <div class="panel">
        <h2>Histórico de orçamentos</h2>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Data</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($history as $quote): ?>
                    <tr>
                        <td><a href="index.php?page=quotes&amp;action=show&amp;id=<?= (int) $quote['id'] ?>">#<?= (int) $quote['id'] ?></a></td>
                        <td>R$ <?= number_format((float) $quote['total'], 2, ',', '.') ?></td>
                        <td><span class="status status-<?= htmlspecialchars($quote['status']) ?>"><?= ucfirst($quote['status']) ?></span></td>
                        <td><?= date('d/m/Y H:i', strtotime($quote['issued_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($history)): ?>
                    <tr>
                        <td colspan="4">Nenhum orçamento ainda.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
