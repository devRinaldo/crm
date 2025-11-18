<?php
$company = $config['app']['company'] ?? [];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #333; font-size: 12px; }
        h1 { font-size: 20px; margin-bottom: 10px; }
        .header { display: flex; justify-content: space-between; margin-bottom: 20px; }
        .company, .client { width: 48%; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f0f0f0; }
        .totals { margin-top: 20px; text-align: right; }
        .status { display: inline-block; padding: 4px 10px; border-radius: 4px; text-transform: uppercase; font-size: 11px; }
        .status-enviado { background: #cfe2ff; }
        .status-aprovado { background: #d1e7dd; }
        .status-recusado { background: #f8d7da; }
    </style>
</head>
<body>
    <h1>Orçamento #<?= (int) $quote['id'] ?></h1>
    <div class="header">
        <div class="company">
            <h2><?= htmlspecialchars($company['name'] ?? '') ?></h2>
            <p><?= htmlspecialchars($company['document'] ?? '') ?></p>
            <p><?= htmlspecialchars($company['address'] ?? '') ?></p>
            <p><?= htmlspecialchars($company['phone'] ?? '') ?></p>
            <p><?= htmlspecialchars($company['email'] ?? '') ?></p>
        </div>
        <div class="client">
            <h3>Cliente</h3>
            <p><strong><?= htmlspecialchars($quote['client_name']) ?></strong></p>
            <p><?= htmlspecialchars($quote['client_document'] ?? '') ?></p>
            <p><?= htmlspecialchars($quote['client_email'] ?? '') ?></p>
            <p><?= htmlspecialchars($quote['client_phone'] ?? '') ?></p>
            <p><?= htmlspecialchars($quote['client_address'] ?? '') ?></p>
            <p>Emitido em <?= date('d/m/Y H:i', strtotime($quote['issued_at'])) ?></p>
            <p>Status: <span class="status status-<?= htmlspecialchars($quote['status']) ?>"><?= strtoupper($quote['status']) ?></span></p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Descrição</th>
                <th>Qtd.</th>
                <th>Valor unitário</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($quote['items'] as $index => $item): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($item['description']) ?></td>
                    <td><?= number_format((float) $item['quantity'], 2, ',', '.') ?></td>
                    <td>R$ <?= number_format((float) $item['unit_price'], 2, ',', '.') ?></td>
                    <td>R$ <?= number_format((float) $item['subtotal'], 2, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="totals">
        <p><strong>Total:</strong> R$ <?= number_format((float) $quote['total'], 2, ',', '.') ?></p>
    </div>

    <?php if (!empty($quote['notes'])): ?>
        <h3>Observações</h3>
        <p><?= nl2br(htmlspecialchars($quote['notes'])) ?></p>
    <?php endif; ?>
</body>
</html>
