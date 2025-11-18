<?php

namespace App\Support;

class View
{
    public static function render(string $template, array $data = []): void
    {
        $flashMessages = Flash::pull();
        $data['flash'] = $flashMessages;
        extract($data, EXTR_SKIP);
        $templatePath = __DIR__ . '/../../templates/' . $template . '.php';
        $layoutPath = __DIR__ . '/../../templates/layout.php';

        if (!file_exists($templatePath)) {
            exit('Template não encontrado: ' . htmlspecialchars($template));
        }

        ob_start();
        include $templatePath;
        $content = ob_get_clean();

        include $layoutPath;
    }

    public static function partial(string $template, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $templatePath = __DIR__ . '/../../templates/' . $template . '.php';

        if (!file_exists($templatePath)) {
            return;
        }

        include $templatePath;
    }
}
