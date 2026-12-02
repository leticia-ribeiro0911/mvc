<?php 

//nesse arquivo fica as rotas para acessar as outra páginas do projeto

declare(strict_types=1); //= 1 é porque está ligado

$autoloadPath = __DIR__ . "/../vendor/autoload.php";

if(!file_exists($autoloadPath)){
    http_response_code(500);
    exit('Erro: Execute: "composer dump-autoload" para gerar o autoload.php');
}
require_once $autoloadPath;

if(isset($_GET['url'])){
    $url = $_GET['url'];
} else {
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
    $url = trim($uri, '/');
    if ($url === ''){
        $url = 'chamado/index';
    }
}

$segmentos = explode('/', trim($url, '/'));

//encontrando o nome do Controller
$controllerNome = ucfirst($segmentos[0]) . 'Controller'; 
//aqui estou pegando o array segmentos e transformando a primeira letra em Maiuscula (ucfirst). O [0] é porque está na primeira parte da url

//Encontrando o método
$metodo = $segmentos[1] ?? 'index'; 
//vai guardar na variável metodo o valor 1 do array, senão tiver nada vai ser chamado de index. Não tem ucfirst porque é método, métodos não começam com letra maiuscula

//Encontrando os parâmetro:
$parametros = array_slice($segmentos, 2); 
//aqui estou falando para ele pegar 2 pedaços do segmentos sobrando apenas os parâmetros. Aqui daria para fazer igual acima, porém esse é outro jeito de fazer

//Encontrando o arquivo do Controller
$caminhoArquivo = "App\\Controllers\\{$controllerNome}"; 
// tem que colocar essas chaves para que ele fique dinâmico. Se eu colocasse o arquivo ChamadoController, esse projeto ficaria não dinâmico. Se eu tivesse outro nome de controller não seria dinâmico, pois pode ser que o controller tenha outro nome.

//Aqui eu vou fazer as verificações de Controller, método e classe:
    if(class_exists($caminhoArquivo)){
        $controller = new $caminhoArquivo();
        if(method_exists($controller, $metodo)){
            //chamando o método pssando os parâmetros da url dinamicamente:
            call_user_func_array([$controller, $metodo], $parametros); //o parametro está fora porque pode ser que eu esteja usando um método que não tenha parâmetro
        } else {
            http_response_code(404);
            echo "<h1> Erro 404</h1><br><p>Ação {$metodo} não encontrado no controller</p>";
        }
    } else {
        http_response_code(500);
        echo "<h1>Erro 500 </h1><br><p>Classe {$controllerNome} mal configurado. </p>";
    }
?>