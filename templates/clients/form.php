<section class="section">
    <h1><?= htmlspecialchars($title ?? 'Cliente') ?></h1>
    <form method="post" action="<?= $client ? 'index.php?page=clients&amp;action=update&amp;id=' . (int) $client['id'] : 'index.php?page=clients&amp;action=store' ?>" class="form-grid">
        <label>
            <span>Nome *</span>
            <input type="text" name="name" required value="<?= htmlspecialchars($client['name'] ?? '') ?>">
        </label>
        <label>
            <span>Email</span>
            <input type="email" name="email" value="<?= htmlspecialchars($client['email'] ?? '') ?>">
        </label>
        <label>
            <span>Telefone</span>
            <input type="text" name="phone" value="<?= htmlspecialchars($client['phone'] ?? '') ?>">
        </label>
        <label>
            <span>Documento</span>
            <input type="text" name="document" value="<?= htmlspecialchars($client['document'] ?? '') ?>">
        </label>
        <label class="full">
            <span>Endereço</span>
            <textarea name="address" rows="3"><?= htmlspecialchars($client['address'] ?? '') ?></textarea>
        </label>
        <div class="form-actions">
            <button type="submit" class="btn">Salvar</button>
            <a class="btn-secondary" href="index.php?page=clients">Cancelar</a>
        </div>
    </form>
</section>
