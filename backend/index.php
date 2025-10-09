<?php
namespace App\Kipedreiro;
require_once __DIR__.'/../vendor/autoload.php';

use Bramus\Router\Router;
use App\Backend\Rotas\Rotas;

$router = new Router();
$rotas = Rotas::get();
$router->setNamespace('\App\Backend\Controllers');

foreach ($rotas as $metodoHttp => $rota) {
    foreach ($rota as $uri => $acao) {
        $metodoBramus = strtolower($metodoHttp);
        $router->{$metodoBramus}($uri, $acao);
    }
}

$router->set404(function (){
    header($_SERVER['SERVER_PROTOCOL'] . ' 404 Not Found');
    echo '404, Rota não Encontrada!';
});

if (!isset($_SESSION)) {
    session_start();
}

$rotas = Rotas::get();


$metodoHttp = $_SERVER["REQUEST_METHOD"];
$rota = $_SERVER["REQUEST_URI"];
if(array_key_exists($rota, $rotas[$metodoHttp]) === false){
    http_response_code(404);
    echo "Página nao encontrada";
    exit;
}
// retorno string para separar em partes
$partes = explode("@", $rotas[ $metodoHttp ][ $rota ] );
$nomeController = $partes[0];
$metodoController = $partes[1];
$nomeCompletoController = "App\\Backend\\Controllers\\" . $nomeController;
if(!class_exists($nomeCompletoController)){
    http_response_code(500);
    echo "O controlador não encontrado";
    exit;
}
$controller = new $nomeCompletoController();
$controller->$metodoController();