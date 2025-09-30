<?php
namespace App\Backend\Controllers;

use App\Backend\Model\Usuario;
use App\Backend\Database\Database;
use App\Backend\Core\View;

class UsuarioController {
    public $usuario;
    public $db;
    // public function __construct() {
    //     $this->db = Database:: getInstance();
    //     $this->usuario = new Usuario($this->db);
        
    // }
        // metodos de sla oq
        // index, registrar, login, logout, atualizar, deletar, chamada de api
    public function index() {
        $resultado = $this->usuario->buscaUsuarios();
        var_dump($resultado);
        // Example method code here
    }
    public function viewListarUsuarios(){
        $dados = [
            "usuarios" => [
                ["id"=>1, "nome"=>"Rodrigo"],
                ["id"=>2, "nome"=>"Maria"],
                ["id"=>3, "nome"=>"João"],
            ]
            ];
        View::render("usuario/index", $dados);
    }
    public function viewCriarUsuarios(){
        View::render("usuario/create");
    }
    public function viewEditarUsuarios(){
        View::render("usuario/edit");
    }
    public function viewExcluirUsuarios(){
        View::render("usuario/delete");
    }
    public function salvarUsuario(){
        echo "Salvar Usuarios";
    }
    public function atualizarUsuario(){
        echo "Salvar Usuarios";
    }
    public function deletarusuario(){
        echo "Salvar Usuarios";
    }
   
}