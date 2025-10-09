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
        "/backend/usuario/editar/{id}" => "UsuarioController@viewEditarUsuarios",
        "/backend/usuario/excluir/{id}" => "UsuarioController@viewExcluirUsuarios",
        "/usuario/{id}/relatorio/{data1}/{data2}" => "UsuarioController@relatorioUsuario",
    ],
    "POST" =>[
        "backend/usuarios/salvar" => "UsuarioController@salvarUsuario",
        "backend/usuarios/atualizar/{id}" => "UsuarioController@atualizarUsuario",
        "backend/usuarios/deletar/{id}" => "UsuarioController@deletarUsuario",
    ]
        ];
    }
}
