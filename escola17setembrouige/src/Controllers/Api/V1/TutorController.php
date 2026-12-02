<?php
declare(strict_types=1);

namespace App\Controllers\Api\V1;

use App\Agent\TutorAgent;
use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;

class TutorController {
    public function perguntar(Request $request): never {
        $user = Auth::requireRole(['aluno', 'professor', 'admin']);
        $data = $request->body();
        $mensagem = trim((string) ($data['mensagem'] ?? ''));
        $disciplinaId = !empty($data['disciplina_id']) ? (int) $data['disciplina_id'] : null;

        if ($mensagem === '') {
            Response::error('Escreve uma dúvida ou pergunta para o Tutor IA.', 422);
        }

        $agent = new TutorAgent();
        $resultado = $agent->responder((int) $user['id'], $mensagem, $disciplinaId);

        Response::success($resultado, 'Resposta gerada.');
    }
}
