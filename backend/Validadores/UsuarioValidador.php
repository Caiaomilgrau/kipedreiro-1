<?php
namespace App\Backend\Validadores;

class UsuarioValidador{
    public static function ValidarEntradas($dados){
        $erros = [];
        if(empty($dados['nome'])){
            $erros[] = "O campo nome é obrigatorio";
        }
        if(isset($dados['email']) && empty($dados['email'])){
            $erros[] = "O campo email é obrigatorio";
        } elseif (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)){
            $erros[] = "o campo email deve ser um endereço de email válido.";
        }
        if(isset($dados['senha']) && empty($dados['senha'])){
            $erros[] = "O campo senha é obrigatorio";
        } elseif(strlen($dados['senha']) < 6){
            $erros[] = "O campo senha deve ter pelo menos 6 caracteres.";
        }
        return $erros;
        
    }
}