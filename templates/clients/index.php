<section class="section">
    <div class="section-header">
        <h1>Clientes</h1>
        <a class="btn" href="index.php?page=clients&amp;action=create">+ Novo cliente</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Email</th>
                <th>Telefone</th>
                <th>Documento</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($clients as $client): ?>
                <tr>
                    <td><a href="index.php?page=clients&amp;action=show&amp;id=<?= (int) $client['id'] ?>"><?= htmlspecialchars($client['name']) ?></a></td>
                    <td><?= htmlspecialchars($client['email']) ?></td>
                    <td><?= htmlspecialchars($client['phone']) ?></td>
                    <td><?= htmlspecialchars($client['document']) ?></td>
                    <td class="table-actions">
                        <a href="index.php?page=clients&amp;action=edit&amp;id=<?= (int) $client['id'] ?>">Editar</a>
                        <form method="post" action="index.php?page=clients&amp;action=delete&amp;id=<?= (int) $client['id'] ?>" onsubmit="return confirm('Confirma exclusão?');">
                            <button type="submit" class="link">Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($clients)): ?>
                <tr>
                    <td colspan="5">Cadastre seu primeiro cliente.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</section>
