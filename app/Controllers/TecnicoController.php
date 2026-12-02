<?php 
declare(strict_types=1);

namespace App\Controllers;

class TecnicoController{
    public function index():void{ //o void impede que dê algum retorno. Isso serve par que não retorne nenhum dado ao usuario
        echo "<h2>LogiTech Sistemas - Listagem de Técnicos</h2>";
        echo "<p> Técnico 1 </p>";
    }

    //aqui estou criando uma nova página sem precisar criar um arquivo novo:
    public function criar():void{
        echo "<h2>Formulário para novo chamado</h2>";
    }

    public function perfil(string $id = '0'):void{ //o 0 é para caso não tenha nenhum id, ele não dê erro
        echo "<h1>Exibindo Técnico: #{$id}</h1>";
    }
}
?>
