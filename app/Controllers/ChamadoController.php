<?php 
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Chamado;

class ChamadoController{
    public function index(): void {
    $chamados = $this->chamadoModel->listarTodos();
    
    $mensagem = $_SESSION['flash_message'] ?? null;
    unset($_SESSION['flash_message']);

    require __DIR__ . '/../Views/chamados/listar.php';
    }

    public function listar(): void{
    $lista = $this->chamadoModel->listarTodos();

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($lista, JSON_PRETTY_PRINT |JSON_UNESCAPED_UNICODE);
    }

    public function criar(): void{
        $erros = $_SESSION['flash_erros']??[];
        $dadosAntigos = $_SESSION['flash_old']??[];
        unset($_SESSION['flash-erros'], $_SESSION['flash_old']);

        require __DIR__ . '/../Views/chamados/criar.php';
    }

    public function salvar(): void{
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            http_response_code(405);
            exit('Método HTTP não permitido.');
        }

        //Limpa os dados
        $titulo = trim((string) ($_POST['titulo'] ?? ''));
        $descricao = trim((string) ($_POST['descricao'] ?? ''));
        $prioridade = trim((string) ($_POST['prioridade'] ?? 'Media'));

        //Validação
        $erros = $this->validarDadosChamado($titulo, $descricao, $prioridade);
        if(!empty($erros)){
            $_SESSION['flash_erros'] = $erros;
            $_SESSION['flash_old'] = [
                'titulo' => $titulo,
                'descricao' => $descricao,
                'prioridade' => $prioridade
            ];
            $this->redirecionar('?url=chamado/criar');
        }
        $chamadoModel = new Chamado();
        $sucesso = $chamadoModel->criar($titulo, $descricao, $prioridade);

        if($sucesso){
            $_SESSION['flash_messagem'] = 'Chamado técnico aberto com sucesso';
        }else{
            $_SESSION['flash_messagem'] = 'Erro inteirno ao registrar chamado';
        }
        //Padrão PRG
        $this->redirecionar('?url=chamado/index');
    }

    public function excluir():void{
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            http_response_code(405);
            exit('Método HTTP não permitido');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if(!$id || $id <= 0){
            $_SESSION['flash_messagem'] = 'ID de chamado inválido';
            $this->redirecionar('?url=chamado/index');
        }
        $chamadoModel = new Chamado();
        $chamadoModel->excluir($id);
        $_SESSION['flash_message'] = "Chamado #{$id} removido com sucesso!";
        $this->redirecionar('?url=chamado/index');
    }

    private function validarDadosChamado(string $titulo, string $descricao, string $prioridade): array{
        $erros = [];
        $prioridadePermitidas = ['Baixa', 'Media', 'Alta'];
        if(mb_strlen($titulo) < 5 || mb_strlen($titulo) > 120){
            $erros[] = 'O titulo deve conter entre 5 e 120 caracteres';
        }
        if(mb_strlen($descricao) < 5){
            $erros[] = 'A descrição deve ser mais detalhada';
        }
        if(in_array($prioridade, $prioridadePermitidas, true)){
            $erros[] = 'A prioridade selecionaa é invalida';
        }
        return $erros;
    }

    private function redirecionar(string $titulo, string $descricao, string $prioridade): void{
        header("Location: {destino");
        exit;
    }

    public function exibir(string $id = '0'): void{
    echo "<h2>Detalhes do chamado técnico #{$id}</h2>";
    }
}
?>