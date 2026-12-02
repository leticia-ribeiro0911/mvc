<?php 
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Chamado;

class ChamadoController{
    public function index():void{ //o void impede que dê algum retorno. Isso serve par que não retorne nenhum dado ao usuario
        echo "<h2>LogiTech Sistemas - Listagem de chamados</h2>";
        echo "<p>Rota padrão adicionada com sucesso!</p>";
    }

    //aqui estou criando uma nova página sem precisar criar um arquivo novo:
    public function criar():void{
        echo "<h2>Formulário para novo chamado</h2>";
    }

    public function exibir():void{ 
        $chamadoModel= new Chamado();
        $lista = $chamadoModel->listarTodos();

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}
?>
