<?php

namespace App\Services;

use App\Models\Chat;
use App\Models\Aluno;
use App\Events\MensagemEnviada;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ChatService
{
    /**
     * Enviar mensagem
     */
    public function enviarMensagem(array $dados)
    {
        $this->validarMensagem($dados);
        $this->verificarUsuarios($dados['remetente_id'], $dados['destinatario_id']);
        
        $mensagem = Chat::criarMensagem($dados);
        broadcast(new MensagemEnviada($mensagem, $dados['destinatario_id']));
        
        return $mensagem;
    }

    /**
     * Buscar conversa entre dois usuários
     */
    public function buscarConversa($usuario1Id, $usuario2Id, $limite = 50)
    {
        // Verificar se usuários existem
        $this->verificarUsuarios($usuario1Id, $usuario2Id);
        
        return Chat::buscarConversa($usuario1Id, $usuario2Id, $limite);
    }

    /**
     * Listar conversas do usuário
     */
    public function listarConversas($usuarioId)
    {
        // Verificar se usuário existe
        $usuario = Aluno::buscarPorId($usuarioId);
        if (!$usuario) {
            throw new ModelNotFoundException('Usuário não encontrado');
        }
        
        return Chat::listarConversas($usuarioId);
    }

    /**
     * Marcar mensagens como lidas
     */
    public function marcarComoLida($remetenteId, $destinatarioId)
    {
        // Verificar se usuários existem
        $this->verificarUsuarios($remetenteId, $destinatarioId);
        
        return Chat::marcarComoLida($remetenteId, $destinatarioId);
    }

    /**
     * Validar dados da mensagem
     */
    private function validarMensagem(array $dados)
    {
        $regras = [
            'remetente_id' => 'required|integer|min:1',
            'destinatario_id' => 'required|integer|min:1|different:remetente_id',
            'mensagem' => 'required|string|max:1000',
        ];

        $mensagens = [
            'remetente_id.required' => 'ID do remetente é obrigatório',
            'remetente_id.integer' => 'ID do remetente deve ser um número',
            'destinatario_id.required' => 'ID do destinatário é obrigatório',
            'destinatario_id.integer' => 'ID do destinatário deve ser um número',
            'destinatario_id.different' => 'Remetente e destinatário devem ser diferentes',
            'mensagem.required' => 'Mensagem é obrigatória',
            'mensagem.string' => 'Mensagem deve ser um texto',
            'mensagem.max' => 'Mensagem não pode ter mais que 1000 caracteres',
        ];

        $validator = Validator::make($dados, $regras, $mensagens);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
    }

    /**
     * Verificar se usuários existem
     */
    private function verificarUsuarios($usuario1Id, $usuario2Id)
    {
        $usuario1 = Aluno::buscarPorId($usuario1Id);
        if (!$usuario1) {
            throw new ModelNotFoundException('Remetente não encontrado');
        }

        $usuario2 = Aluno::buscarPorId($usuario2Id);
        if (!$usuario2) {
            throw new ModelNotFoundException('Destinatário não encontrado');
        }
    }
}
