<?php

namespace App\Backend\Rotas;

class Rotas
{
    public static function get()
    {
        return [
            "GET" => [
        // o caminho da URL    o nome do controller e o metodo do controller
        "/backend/usuarios" => "UsuarioController@index",
        "/backend/usuario/listar" => "UsuarioController@viewListarUsuarios",
        "/backend/usuario/criar" => "UsuarioController@viewCriarUsuarios",
        "/backend/usuario/editar" => "UsuarioController@viewEditarUsuarios",
        "/backend/usuario/excluir" => "UsuarioController@viewExcluirUsuarios",
    ],
    "POST" =>[
        "backend/usuarios/salvar" => "UsuarioController@salvarUsuario",
        "backend/usuarios/atualizar" => "UsuarioController@atualizarUsuario",
        "backend/usuarios/deletar" => "UsuarioController@deletarUsuario",
    ]
        ];
    }
}
