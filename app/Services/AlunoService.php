<?php

namespace App\Services;

use App\Models\Aluno;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AlunoService
{
    /**
     * Listar todos os alunos
     */
    public function listarTodos()
    {
        return Aluno::listarTodos();
    }

    /**
     * Buscar aluno por ID
     */
    public function buscarPorId($id)
    {
        $aluno = Aluno::buscarPorId($id);
        
        if (!$aluno) {
            throw new ModelNotFoundException('Aluno não encontrado');
        }
        
        return $aluno;
    }

    /**
     * Criar novo aluno
     */
    public function criar(array $dados)
    {
        $this->validarDados($dados);
        
        return Aluno::criar($dados);
    }

    /**
     * Atualizar aluno existente
     */
    public function atualizar($id, array $dados)
    {
        $this->validarDados($dados, $id);
        
        $aluno = Aluno::atualizar($id, $dados);
        
        if (!$aluno) {
            throw new ModelNotFoundException('Aluno não encontrado');
        }
        
        return $aluno;
    }

    /**
     * Excluir aluno
     */
    public function excluir($id)
    {
        $deletado = Aluno::excluir($id);
        
        if (!$deletado) {
            throw new ModelNotFoundException('Aluno não encontrado');
        }
        
        return true;
    }

    /**
     * Validar dados do aluno
     */
    private function validarDados(array $dados, $id = null)
    {
        // Validações básicas primeiro
        $regras = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ];

        $mensagens = [
            'name.required' => 'O nome é obrigatório',
            'name.string' => 'O nome deve ser um texto',
            'name.max' => 'O nome não pode ter mais que 255 caracteres',
            'email.required' => 'O email é obrigatório',
            'email.email' => 'O email deve ter um formato válido',
            'email.max' => 'O email não pode ter mais que 255 caracteres',
        ];

        $validator = Validator::make($dados, $regras, $mensagens);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        // Validação de unicidade do email
        if (isset($dados['email'])) {
            $emailExiste = Aluno::emailExiste($dados['email'], $id);
            
            if ($emailExiste) {
                $validator = Validator::make([], []);
                $validator->errors()->add('email', 'Este email já está sendo usado por outro aluno');
                throw new ValidationException($validator);
            }
        }
    }
}
