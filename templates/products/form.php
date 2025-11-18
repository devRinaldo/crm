<section class="section">
    <h1><?= htmlspecialchars($title ?? 'Produto/serviço') ?></h1>
    <form method="post" action="<?= $product ? 'index.php?page=products&amp;action=update&amp;id=' . (int) $product['id'] : 'index.php?page=products&amp;action=store' ?>" class="form-grid">
        <label class="full">
            <span>Nome *</span>
            <input type="text" name="name" required value="<?= htmlspecialchars($product['name'] ?? '') ?>">
        </label>
        <label class="full">
            <span>Descrição</span>
            <textarea name="description" rows="3"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
        </label>
        <label>
            <span>Preço unitário *</span>
            <input type="number" step="0.01" min="0" name="unit_price" required value="<?= htmlspecialchars($product['unit_price'] ?? '0.00') ?>">
        </label>
        <div class="form-actions">
            <button type="submit" class="btn">Salvar</button>
            <a class="btn-secondary" href="index.php?page=products">Cancelar</a>
        </div>
    </form>
</section>
