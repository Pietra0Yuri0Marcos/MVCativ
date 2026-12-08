<?php
declare(strict_types=1);
namespace App\Controllers;

abstract class BaseController
{
    // Exibir uma View
    protected function render(string $view, array $dados = []): void
    {
        extract($dados);

        require __DIR__ . '/../Views/' . $view . '.php';
    }
    // Redirecionar
    protected function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }
    // Retornar resposta JSON
    protected function jsonResponse(
        array $dados,
        int $statusCode = 200
    ): void {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(
            $dados,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
        );
        exit;
    }
}