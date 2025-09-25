<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;

class Chat extends Model
{
    use HasFactory;

    protected $fillable = [
        'remetente_id',
        'destinatario_id',
        'mensagem',
        'lida',
    ];

    protected $casts = [
        'lida' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relacionamento com usuário remetente
     */
    public function remetente()
    {
        return $this->belongsTo(Aluno::class, 'remetente_id');
    }

    /**
     * Relacionamento com usuário destinatário
     */
    public function destinatario()
    {
        return $this->belongsTo(Aluno::class, 'destinatario_id');
    }

    /**
     * Buscar conversa entre dois usuários
     */
    public static function buscarConversa($usuario1Id, $usuario2Id, $limite = 50)
    {
        $sql = "
            SELECT c.*, 
                   u1.name as remetente_nome,
                   u2.name as destinatario_nome
            FROM chats c
            LEFT JOIN users u1 ON c.remetente_id = u1.id
            LEFT JOIN users u2 ON c.destinatario_id = u2.id
            WHERE (c.remetente_id = ? AND c.destinatario_id = ?)
               OR (c.remetente_id = ? AND c.destinatario_id = ?)
            ORDER BY c.created_at ASC
            LIMIT ?
        ";
        
        return DB::select($sql, [$usuario1Id, $usuario2Id, $usuario2Id, $usuario1Id, $limite]);
    }

    /**
     * Criar nova mensagem
     */
    public static function criarMensagem(array $dados)
    {
        $sql = "
            INSERT INTO chats (remetente_id, destinatario_id, mensagem, lida, created_at, updated_at)
            VALUES (?, ?, ?, false, NOW(), NOW())
        ";
        
        DB::insert($sql, [
            $dados['remetente_id'],
            $dados['destinatario_id'],
            $dados['mensagem']
        ]);
        
        // Buscar a mensagem recém criada
        $id = DB::getPdo()->lastInsertId();
        
        $sql = "
            SELECT c.*, 
                   u1.name as remetente_nome,
                   u2.name as destinatario_nome
            FROM chats c
            LEFT JOIN users u1 ON c.remetente_id = u1.id
            LEFT JOIN users u2 ON c.destinatario_id = u2.id
            WHERE c.id = ?
        ";
        
        $resultado = DB::select($sql, [$id]);
        return $resultado[0] ?? null;
    }

    /**
     * Marcar mensagens como lidas
     */
    public static function marcarComoLida($remetenteId, $destinatarioId)
    {
        $sql = "
            UPDATE chats 
            SET lida = true, updated_at = NOW()
            WHERE remetente_id = ? AND destinatario_id = ? AND lida = false
        ";
        
        return DB::update($sql, [$remetenteId, $destinatarioId]);
    }

    /**
     * Listar conversas do usuário
     */
    public static function listarConversas($usuarioId)
    {
        $sql = "
            SELECT 
                u.id as contato_id,
                u.name as contato_nome,
                COALESCE(ultima.mensagem, '') as ultima_mensagem,
                COALESCE(ultima.created_at, NOW()) as ultima_mensagem_data,
                COALESCE(nao_lidas.total, 0) as mensagens_nao_lidas
            FROM users u
            LEFT JOIN (
                SELECT 
                    CASE 
                        WHEN c.remetente_id = ? THEN c.destinatario_id
                        ELSE c.remetente_id
                    END as outro_usuario_id,
                    c.mensagem,
                    c.created_at
                FROM chats c
                WHERE c.remetente_id = ? OR c.destinatario_id = ?
                ORDER BY c.created_at DESC
                LIMIT 1
            ) ultima ON u.id = ultima.outro_usuario_id
            LEFT JOIN (
                SELECT 
                    remetente_id,
                    COUNT(*) as total
                FROM chats 
                WHERE destinatario_id = ? AND lida = false
                GROUP BY remetente_id
            ) nao_lidas ON u.id = nao_lidas.remetente_id
            WHERE u.id != ?
            AND (ultima.outro_usuario_id IS NOT NULL OR nao_lidas.remetente_id IS NOT NULL)
            ORDER BY ultima_mensagem_data DESC
        ";
        
        return DB::select($sql, [$usuarioId, $usuarioId, $usuarioId, $usuarioId, $usuarioId]);
    }
}
