<?php

namespace App\Controllers;

use App\Support\View;

abstract class Controller
{
    protected array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    protected function render(string $template, array $data = []): void
    {
        View::render($template, $data + ['config' => $this->config]);
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . $path);
        exit;
    }
}
