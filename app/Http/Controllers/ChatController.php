<?php

namespace App\Http\Controllers;

use App\Services\ChatService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ChatController extends Controller
{
    protected $chatService;

    public function __construct(ChatService $chatService)
    {
        $this->chatService = $chatService;
    }

    /**
     * Enviar mensagem
     * POST /api/chat/enviar
     */
    public function enviarMensagem(Request $request): JsonResponse
    {
        try {
            $dados = $request->all();
            $mensagem = $this->chatService->enviarMensagem($dados);
            
            return response()->json([
                'success' => true,
                'data' => $mensagem,
                'message' => 'Mensagem enviada com sucesso'
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dados de validação inválidos',
                'errors' => $e->errors()
            ], 422);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao enviar mensagem',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Buscar conversa entre dois usuários
     * GET /api/chat/conversa/{usuario1Id}/{usuario2Id}
     */
    public function buscarConversa($usuario1Id, $usuario2Id, Request $request): JsonResponse
    {
        try {
            $limite = $request->get('limite', 50);
            $conversa = $this->chatService->buscarConversa($usuario1Id, $usuario2Id, $limite);
            
            return response()->json([
                'success' => true,
                'data' => $conversa,
                'message' => 'Conversa carregada com sucesso'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao carregar conversa',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Listar conversas do usuário
     * GET /api/chat/conversas/{usuarioId}
     */
    public function listarConversas($usuarioId): JsonResponse
    {
        try {
            $conversas = $this->chatService->listarConversas($usuarioId);
            
            return response()->json([
                'success' => true,
                'data' => $conversas,
                'message' => 'Conversas listadas com sucesso'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar conversas',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Marcar mensagens como lidas
     * PUT /api/chat/marcar-lida/{remetenteId}/{destinatarioId}
     */
    public function marcarComoLida($remetenteId, $destinatarioId): JsonResponse
    {
        try {
            $this->chatService->marcarComoLida($remetenteId, $destinatarioId);
            
            return response()->json([
                'success' => true,
                'message' => 'Mensagens marcadas como lidas'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao marcar mensagens como lidas',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
