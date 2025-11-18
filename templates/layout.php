<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($config['app']['name'] ?? 'CRM') ?></title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<div class="app">
    <?php App\Support\View::partial('partials/nav', ['config' => $config]); ?>
    <main class="content">
        <?php if (!empty($flash)): ?>
            <div class="flash">
                <?php foreach ($flash as $type => $messages): ?>
                    <?php foreach ($messages as $message): ?>
                        <div class="flash-item flash-<?= htmlspecialchars($type) ?>"><?= htmlspecialchars($message) ?></div>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <?= $content ?>
    </main>
</div>
<script src="js/app.js"></script>
</body>
</html>
