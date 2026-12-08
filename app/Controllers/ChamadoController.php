<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Models\Chamado;

class ChamadoController extends BaseController
{
    private Chamado $chamadoModel;
    public function __construct()
    {
        $this->chamadoModel = new Chamado();
    }
    public function index(): void
    {
        $chamados = $this->chamadoModel->listarTodos();

        $message = $_SESSION['flash_message'] ?? null;
        unset($_SESSION['flash_message']);

        require __DIR__ . '/../Views/chamados/listar.php';
    }
    public function listar(): void
    {
        $lista = $this->chamadoModel->listarTodos();
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(
            $lista,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
        );
    }
    public function apiListar(): void
    {
        $chamados = $this->chamadoModel->listarTodos();
        $this->jsonResponse($chamados, 200);
    }
    public function criar(): void
    {
        $erros = $_SESSION['flash_erros'] ?? [];
        $dadosAntigos = $_SESSION['flash_old'] ?? [];
        unset($_SESSION['flash_erros'], $_SESSION['flash_old']);
        require __DIR__ . '/../Views/chamados/criar.php';
    }
    public function salvar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método HTTP não permitido.');
        }
        $this->validarCSRF();
        // Limpa os dados
        $titulo = trim((string) ($_POST['titulo'] ?? ''));
        $descricao = trim((string) ($_POST['descricao'] ?? ''));
        $prioridade = trim((string) ($_POST['prioridade'] ?? 'Media'));
        // Validação
        $erros = $this->validarDadosChamado(
            $titulo,
            $descricao,
            $prioridade
        );
        if (!empty($erros)) {
            $_SESSION['flash_erros'] = $erros;
            $_SESSION['flash_old'] = [
                'titulo' => $titulo,
                'descricao' => $descricao,
                'prioridade' => $prioridade
            ];
            $this->redirecionar('?url=chamado/criar');
        }
        $sucesso = $this->chamadoModel->criar(
            $titulo,
            $descricao,
            $prioridade
        );
        if ($sucesso) {
            $_SESSION['flash_message'] =
                'Chamado técnico aberto com sucesso!';
        } else {
            $_SESSION['flash_message'] =
                'Erro interno ao registrar chamado.';
        }
        // Padrão PRG
        $this->redirecionar('?url=chamado/index');
    }
    
    
    public function excluir(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método HTTP não permitido.');
        }
        $this->validarCSRF();
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($id === false || $id === null || $id <= 0) {
            $_SESSION['flash_message'] = 'ID de chamado inválido.';
            $this->redirecionar('?url=chamado/index');
        }
        $chamado = $this->chamadoModel->buscarPorId($id);
        if (!$chamado) {
            $_SESSION['flash_message'] = 'Chamado não encontrado.';
            $this->redirecionar('?url=chamado/index');
        }
        if ($chamado['status'] === 'Concluido') {
            $_SESSION['flash_message'] = 'Não é permitido excluir chamados concluídos.';
            $this->redirecionar('?url=chamado/index');
        }
        $this->chamadoModel->excluir($id);
        $_SESSION['flash_message'] = "Chamado #{$id} removido com sucesso!";
        $this->redirecionar('?url=chamado/index');
    }

    private function validarDadosChamado(
        string $titulo,
        string $descricao,
        string $prioridade
    ): array {
        $erros = [];
        $prioridadePermitidas = ['Baixa', 'Media', 'Alta'];
        if (mb_strlen($titulo) < 5 || mb_strlen($titulo) > 120) {
            $erros[] =
                'O título deve conter entre 5 e 120 caracteres.';
        }
        if (mb_strlen($descricao) < 5) {
            $erros[] =
                'A descrição deve ser mais detalhada.';
        }
        if (!in_array($prioridade, $prioridadePermitidas, true)) {
            $erros[] = 'A prioridade selecionada é inválida.';
        }
        return $erros;
    }
    private function redirecionar(string $destino): void
    {
        header("Location: {$destino}");
        exit;
    }

    // Abrir tela de edição
    public function editar(string $id = '0'): void
    {
        $id = (int) $id;
        $chamado = $this->chamadoModel->buscarPorId($id);
        if (!$chamado) {
            $_SESSION['flash_message'] = 'Chamado não encontrado.';
            $this->redirecionar('?url=chamado/index');
        }
        $erros = $_SESSION['flash_erros'] ?? [];
        unset($_SESSION['flash_erros']);
        require __DIR__ . '/../Views/chamados/editar.php';
    }

    public function atualizar(): void{
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Método HTTP não permitido.');}
        $this->validarCSRF();
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id <= 0) {$_SESSION['flash_message'] = 'ID de chamado inválido.';
        $this->redirecionar('?url=chamado/index');}
    
        $chamadoAtual = $this->chamadoModel->buscarPorId($id);
        if (!$chamadoAtual) {
            $_SESSION['flash_message'] = 'Chamado não encontrado.';
            $this->redirecionar('?url=chamado/index');
        }

    $titulo = trim((string) ($_POST['titulo'] ?? ''));
    $descricao = trim((string) ($_POST['descricao'] ?? ''));
    $prioridade = trim((string) ($_POST['prioridade'] ?? ''));
    $status = trim((string) ($_POST['status'] ?? ''));

    $erros = $this->validarDadosChamado($titulo,$descricao,$prioridade);
    $statusPermitidos = ['Aberto', 'Em Andamento', 'Concluido'];
        if (!in_array($status, $statusPermitidos, true)) {
            $erros[] = 'O status selecionado é inválido.';
        }
        if (!empty($erros)) {
            $_SESSION['flash_erros'] = $erros;
            $this->redirecionar('?url=chamado/editar/' . $id);
        }
        if (
            $chamadoAtual['status'] === 'Concluido' &&
            $prioridade !== $chamadoAtual['prioridade']
        ) {
            $_SESSION['flash_message'] =
                'Não é permitido alterar a prioridade de um chamado concluído.';

            $this->redirecionar('?url=chamado/editar/' . $id);
        }
        $sucesso = $this->chamadoModel->atualizar((string) $id,$titulo,$descricao,$prioridade,$status);
        $_SESSION['flash_message'] = $sucesso ? 'Chamado atualizado com sucesso!' : 'Erro ao atualizar chamado.';
        $this->redirecionar('?url=chamado/index');
    }

    public function filtrar(string $status): void
    {
        $chamados = $this->chamadoModel->listarPorStatus($status);
        $message = null;
        $erros = [];
        require __DIR__ . '/../Views/chamados/listar.php';
    }

    
    private function validarCSRF(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (
            !is_string($token) ||
            empty($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            http_response_code(403);
            exit('Token CSRF inválido.');
        }
    }
}