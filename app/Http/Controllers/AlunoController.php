<?php

namespace App\Http\Controllers;

use App\Services\AlunoService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AlunoController extends Controller
{
    protected $alunoService;

    public function __construct(AlunoService $alunoService)
    {
        $this->alunoService = $alunoService;
    }

    /**
     * Listar todos os alunos
     * GET /api/alunos
     */
    public function index(): JsonResponse
    {
        try {
            $alunos = $this->alunoService->listarTodos();
            
            return response()->json([
                'success' => true,
                'data' => $alunos,
                'message' => 'Alunos listados com sucesso'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar alunos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Buscar aluno por ID
     * GET /api/alunos/{id}
     */
    public function show($id): JsonResponse
    {
        try {
            $aluno = $this->alunoService->buscarPorId($id);
            
            return response()->json([
                'success' => true,
                'data' => $aluno,
                'message' => 'Aluno encontrado com sucesso'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao buscar aluno',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Criar novo aluno
     * POST /api/alunos
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $aluno = $this->alunoService->criar($request->all());
            
            return response()->json([
                'success' => true,
                'data' => $aluno,
                'message' => 'Aluno criado com sucesso'
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dados de validação inválidos',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar aluno',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Atualizar aluno existente
     * PUT /api/alunos/{id}
     */
    public function update(Request $request, $id): JsonResponse
    {
        try {
            $aluno = $this->alunoService->atualizar($id, $request->all());
            
            return response()->json([
                'success' => true,
                'data' => $aluno,
                'message' => 'Aluno atualizado com sucesso'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dados de validação inválidos',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar aluno',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Excluir aluno
     * DELETE /api/alunos/{id}
     */
    public function destroy($id): JsonResponse
    {
        try {
            $this->alunoService->excluir($id);
            
            return response()->json([
                'success' => true,
                'message' => 'Aluno excluído com sucesso'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao excluir aluno',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
