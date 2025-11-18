<section class="section">
    <div class="section-header">
        <h1>Orçamento #<?= (int) $quote['id'] ?></h1>
        <div class="actions">
            <?php if ($pdfUrl): ?>
                <a class="btn" href="<?= htmlspecialchars($pdfUrl) ?>" target="_blank" rel="noopener">Ver PDF</a>
            <?php endif; ?>
            <form method="post" action="index.php?page=quotes&amp;action=regenerate&amp;id=<?= (int) $quote['id'] ?>">
                <button type="submit" class="btn-outline">Atualizar PDF</button>
            </form>
        </div>
    </div>

    <div class="panel">
        <p><strong>Cliente:</strong> <?= htmlspecialchars($quote['client_name']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($quote['client_email'] ?? '-') ?></p>
        <p><strong>Telefone:</strong> <?= htmlspecialchars($quote['client_phone'] ?? '-') ?></p>
        <p><strong>Status atual:</strong> <span class="status status-<?= htmlspecialchars($quote['status']) ?>"><?= ucfirst($quote['status']) ?></span></p>
        <form method="post" action="index.php?page=quotes&amp;action=status&amp;id=<?= (int) $quote['id'] ?>" class="status-form">
            <label>
                <span>Mudar status</span>
                <select name="status">
                    <option value="enviado" <?= $quote['status'] === 'enviado' ? 'selected' : '' ?>>Enviado</option>
                    <option value="aprovado" <?= $quote['status'] === 'aprovado' ? 'selected' : '' ?>>Aprovado</option>
                    <option value="recusado" <?= $quote['status'] === 'recusado' ? 'selected' : '' ?>>Recusado</option>
                </select>
            </label>
            <button type="submit" class="btn">Salvar</button>
        </form>
        <?php if ($whatsappLink): ?>
            <a class="btn whatsapp" href="<?= htmlspecialchars($whatsappLink) ?>" target="_blank" rel="noopener">Enviar por WhatsApp</a>
        <?php endif; ?>
    </div>

    <div class="panel">
        <h2>Itens</h2>
        <table>
            <thead>
                <tr>
                    <th>Descrição</th>
                    <th>Qtd.</th>
                    <th>Valor unitário</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($quote['items'] as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['description']) ?></td>
                        <td><?= (float) $item['quantity'] ?></td>
                        <td>R$ <?= number_format((float) $item['unit_price'], 2, ',', '.') ?></td>
                        <td>R$ <?= number_format((float) $item['subtotal'], 2, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="total-box">
            <span>Total</span>
            <strong>R$ <?= number_format((float) $quote['total'], 2, ',', '.') ?></strong>
        </div>
        <?php if (!empty($quote['notes'])): ?>
            <p><strong>Observações:</strong><br><?= nl2br(htmlspecialchars($quote['notes'])) ?></p>
        <?php endif; ?>
    </div>
</section>
