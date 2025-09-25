<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;

class Aluno extends Authenticatable
{
    use HasFactory, HasApiTokens;

    /**
     * Nome da tabela no banco de dados
     */
    protected $table = 'users';

    /**
     * Campos que podem ser preenchidos em massa
     */
    protected $fillable = [
        'name',
        'email',
    ];

    /**
     * Campos que devem ser ocultados na serialização
     */
    protected $hidden = [
        'password',
        'remember_token',
        'email_verified_at',
    ];

    /**
     * Campos que devem ser convertidos para tipos específicos
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Listar todos os alunos
     */
    public static function listarTodos()
    {
        $sql = "
            SELECT id, name, email, created_at, updated_at 
            FROM users 
            ORDER BY created_at DESC
        ";
        
        return DB::select($sql);
    }

    /**
     * Buscar aluno por ID
     */
    public static function buscarPorId($id)
    {
        $sql = "
            SELECT id, name, email, created_at, updated_at 
            FROM users 
            WHERE id = ? 
            LIMIT 1
        ";
        
        $resultado = DB::select($sql, [$id]);
        
        return empty($resultado) ? null : $resultado[0];
    }

    /**
     * Criar novo aluno
     */
    public static function criar(array $dados)
    {
        $sql = "
            INSERT INTO users (name, email, password, created_at, updated_at) 
            VALUES (?, ?, ?, NOW(), NOW())
        ";
        
        $senha = isset($dados['password'])
            ? Hash::make($dados['password'])
            : Hash::make('123456');
        
        DB::insert($sql, [
            $dados['name'],
            $dados['email'],
            $senha
        ]);
        
        // Buscar o aluno recém criado
        $id = DB::getPdo()->lastInsertId();
        return self::buscarPorId($id);
    }

    /**
     * Atualizar aluno
     */
    public static function atualizar($id, array $dados)
    {
        $sql = "
            UPDATE users 
            SET name = ?, email = ?, updated_at = NOW() 
            WHERE id = ?
        ";
        
        $affected = DB::update($sql, [
            $dados['name'],
            $dados['email'],
            $id
        ]);
        
        // Se nenhuma linha foi afetada, o aluno não existe
        if ($affected === 0) {
            return null;
        }
        
        // Retornar o aluno atualizado
        return self::buscarPorId($id);
    }

    /**
     * Excluir aluno
     */
    public static function excluir($id)
    {
        $sql = "DELETE FROM users WHERE id = ?";
        
        $affected = DB::delete($sql, [$id]);
        
        // Retorna true se uma linha foi deletada, false caso contrário
        return $affected > 0;
    }

    /**
     * Verificar se email já existe
     */
    public static function emailExiste($email, $excluirId = null)
    {
        $sql = "SELECT COUNT(*) as total FROM users WHERE email = ?";
        $params = [$email];
        
        if ($excluirId) {
            $sql .= " AND id != ?";
            $params[] = $excluirId;
        }
        
        $resultado = DB::select($sql, $params);
        
        return $resultado[0]->total > 0;
    }

    /**
     * Buscar aluno por email
     */
    public static function buscarPorEmail($email)
    {
        $sql = "
            SELECT id, name, email, password, created_at, updated_at 
            FROM users 
            WHERE email = ? 
            LIMIT 1
        ";
        
        $resultado = DB::select($sql, [$email]);
        
        return empty($resultado) ? null : $resultado[0];
    }

    /**
     * Criar token de autenticação
     */
    public function createAuthToken($tokenName = 'auth-token')
    {
        return $this->createToken($tokenName)->plainTextToken;
    }

    /**
     * Revogar todos os tokens do usuário
     */
    public function revogarTodosTokens()
    {
        return $this->tokens()->delete();
    }
}
