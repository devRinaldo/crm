<section class="section">
    <h1>Novo orçamento</h1>
    <?php if (empty($clients)): ?>
        <p>Cadastre um cliente antes de criar orçamentos.</p>
        <a class="btn" href="index.php?page=clients&amp;action=create">Cadastrar cliente</a>
        <?php return; ?>
    <?php endif; ?>
    <form method="post" action="index.php?page=quotes&amp;action=store" id="quote-form">
        <label>
            <span>Cliente *</span>
            <select name="client_id" required>
                <option value="">Selecione</option>
                <?php foreach ($clients as $client): ?>
                    <option value="<?= (int) $client['id'] ?>" <?= $selectedClient === (int) $client['id'] ? 'selected' : '' ?>><?= htmlspecialchars($client['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            <span>Observações</span>
            <textarea name="notes" rows="4"></textarea>
        </label>
        <input type="hidden" name="status" value="enviado">

        <h2>Itens</h2>
        <table class="items-table" data-products='<?= htmlspecialchars(json_encode($products, JSON_UNESCAPED_UNICODE)) ?>'>
            <thead>
                <tr>
                    <th>Produto</th>
                    <th>Descrição</th>
                    <th>Qtd.</th>
                    <th>Valor unitário</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody id="items-body"></tbody>
        </table>
        <button type="button" class="btn-outline" id="add-item">Adicionar item</button>

        <div class="total-box">
            <span>Total</span>
            <strong id="quote-total">R$ 0,00</strong>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Gerar orçamento</button>
            <a class="btn-secondary" href="index.php?page=quotes">Cancelar</a>
        </div>
    </form>
</section>
