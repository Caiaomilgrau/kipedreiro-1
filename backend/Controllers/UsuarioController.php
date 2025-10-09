<?php
namespace App\Backend\Controllers;

use App\Backend\Model\Usuario;
use App\Backend\Database\Database;
use App\Backend\Core\View;
use App\Backend\Core\Redirect;
use App\Backend\Validadores\UsuarioValidador;
use App\Backend\Core\FileManager;

class UsuarioController {
    public $usuario;
    public $db;
    public $gerenciarImagem;
    // public function __construct(Database $db, Usuario $usuario) {
    //     $this->db = $db;
    //     $this->usuario = $usuario;
    //     $this->gerenciarImagem = new FileManager('upload');
    // }
        
    // }
        // metodos de sla oq
        // index, registrar, login, logout, atualizar, deletar, chamada de api
    public function index() {
        $resultado = $this->usuario->buscaUsuarios();
        var_dump($resultado);
        // Example method code here
    }
    public function viewListarUsuarios(){
        $dados = $this->usuario->buscaUsuarios();
        $total = $this->usuario->totalDeUsuarios();
        $dados['total'] = $total[0];
        View::render("usuario/index", [
            "usuarios=> $dados",
            "total_usuarios" => $total[0],
            "total_inativos" => 22,
            "total_ativos" => 12,
        ]);

    }
    // public function viewListarUsuarios(){
    //     $dados = [
    //         "usuarios" => [
    //             ["id"=>1, "nome"=>"Rodrigo"],
    //             ["id"=>2, "nome"=>"Maria"],
    //             ["id"=>3, "nome"=>"João"],
    //         ]
    //         ];
    //     View::render("usuario/index", $dados);
    // }
    public function viewCriarUsuarios(){
        View::render("usuario/create");
    }
    public function viewEditarUsuarios($id){
        $dados = $this->usuario->buscaUsuarioPorID($id);
        foreach($dados as $usuario){
                $dados = $usuario;
        }
        View::render("usuario/edit", ["id_usuario"=>$dados]);
    }
    public function viewExcluirUsuarios($id){
        View::render("usuario/delete", ["id_usuario"=>$id]);
    }
    public function relatorioUsuario($id, $data1, $data2){
        View::render("usuario/relatorio", ["id"=> $id, "data1" => $data1, "data2" => $data2]);
    }
    public function salvarUsuario(){
        $erros = UsuarioValidador::ValidarEntradas($_POST);
        if(!empty($erros)){
            Redirect::redirecionarComMensagem("/usuarios/criar", "error", implode("<br>", $erros));
        }
        if($this->usuario->registraUsuario(
            $_POST["nome_usuario"],
            $_POST["email_usuario"],
            $_POST["senha_usuario"],
            $_POST["tipo_usuario"],
            "Ativo",
            $_POST["foto"]
        )){
            Redirect::redirecionarComMensagem("usuario/listar", "success", "Usuário cadastrado com sucesso!");
        }else{
            Redirect::redirecionarComMensagem("usuario/create","erorr","Erro ao cadastrar usuário");
        };
    }
    public function atualizarUsuario(){
        echo "Salvar Usuarios";
    }
    public function deletarusuario(){
        echo "Salvar Usuarios";
    }
   
}