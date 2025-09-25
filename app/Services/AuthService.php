<?php

namespace App\Services;

use App\Models\Aluno;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AuthService
{
    /**
     * Fazer login do usuário
     */
    public function login(array $credenciais)
    {
        $this->validarCredenciaisLogin($credenciais);
        
        // Buscar usuário por email
        $usuario = Aluno::buscarPorEmail($credenciais['email']);
        
        if (!$usuario) {
            throw new ModelNotFoundException('Usuário não encontrado');
        }
        
        // Verificar senha
        if (!Hash::check($credenciais['password'], $usuario->password)) {
            throw new ValidationException(
                Validator::make([], []),
                ['password' => ['Senha incorreta']]
            );
        }
        
        // Criar instância do modelo para usar Sanctum
        $alunoModel = new Aluno();
        $alunoModel->id = $usuario->id;
        $alunoModel->name = $usuario->name;
        $alunoModel->email = $usuario->email;
        $alunoModel->password = $usuario->password;
        $alunoModel->created_at = $usuario->created_at;
        $alunoModel->updated_at = $usuario->updated_at;
        $alunoModel->exists = true;
        
        // Revogar tokens antigos
        $alunoModel->revogarTodosTokens();
        
        // Criar novo token
        $token = $alunoModel->createAuthToken('chat-token');
        
        return [
            'usuario' => [
                'id' => $alunoModel->id,
                'name' => $alunoModel->name,
                'email' => $alunoModel->email,
                'created_at' => $alunoModel->created_at,
                'updated_at' => $alunoModel->updated_at,
            ],
            'token' => $token,
            'token_type' => 'Bearer'
        ];
    }

    /**
     * Fazer logout do usuário
     */
    public function logout($usuario)
    {
        return $usuario->revogarTodosTokens();
    }

    /**
     * Registrar novo usuário
     */
    public function registrar(array $dados)
    {
        $this->validarDadosRegistro($dados);
        
        // Adicionar senha hasheada
        $dados['password'] = Hash::make($dados['password']);
        
        // Criar usuário
        $usuario = Aluno::criar($dados);
        
        // Converter para modelo Sanctum
        $alunoModel = new Aluno();
        $alunoModel->id = $usuario->id;
        $alunoModel->name = $usuario->name;
        $alunoModel->email = $usuario->email;
        $alunoModel->password = $dados['password'];
        $alunoModel->created_at = $usuario->created_at;
        $alunoModel->updated_at = $usuario->updated_at;
        $alunoModel->exists = true;
        
        // Criar token
        $token = $alunoModel->createAuthToken('chat-token');
        
        return [
            'usuario' => [
                'id' => $alunoModel->id,
                'name' => $alunoModel->name,
                'email' => $alunoModel->email,
                'created_at' => $alunoModel->created_at,
                'updated_at' => $alunoModel->updated_at,
            ],
            'token' => $token,
            'token_type' => 'Bearer'
        ];
    }

    /**
     * Obter dados do usuário autenticado
     */
    public function me($usuario)
    {
        return [
            'id' => $usuario->id,
            'name' => $usuario->name,
            'email' => $usuario->email,
            'created_at' => $usuario->created_at,
            'updated_at' => $usuario->updated_at,
        ];
    }

    /**
     * Validar credenciais de login
     */
    private function validarCredenciaisLogin(array $credenciais)
    {
        $regras = [
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ];

        $mensagens = [
            'email.required' => 'Email é obrigatório',
            'email.email' => 'Email deve ter um formato válido',
            'password.required' => 'Senha é obrigatória',
            'password.min' => 'Senha deve ter pelo menos 6 caracteres',
        ];

        $validator = Validator::make($credenciais, $regras, $mensagens);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
    }

    /**
     * Validar dados de registro
     */
    private function validarDadosRegistro(array $dados)
    {
        $regras = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:6|confirmed',
        ];

        $mensagens = [
            'name.required' => 'Nome é obrigatório',
            'name.string' => 'Nome deve ser um texto',
            'name.max' => 'Nome não pode ter mais que 255 caracteres',
            'email.required' => 'Email é obrigatório',
            'email.email' => 'Email deve ter um formato válido',
            'email.max' => 'Email não pode ter mais que 255 caracteres',
            'password.required' => 'Senha é obrigatória',
            'password.min' => 'Senha deve ter pelo menos 6 caracteres',
            'password.confirmed' => 'Confirmação de senha não confere',
        ];

        $validator = Validator::make($dados, $regras, $mensagens);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        // Verificar se email já existe
        if (Aluno::emailExiste($dados['email'])) {
            $validator = Validator::make([], []);
            $validator->errors()->add('email', 'Este email já está sendo usado');
            throw new ValidationException($validator);
        }
    }
}
