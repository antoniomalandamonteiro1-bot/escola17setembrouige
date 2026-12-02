<?php
declare(strict_types=1);

namespace App\Controllers\Api\V1;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;

class QuizController {
    public function listar(): never {
        $pdo = Database::getConnection();
        $rows = $pdo->query('SELECT q.*, d.nome AS disciplina_nome FROM quizzes q JOIN disciplinas d ON d.id = q.disciplina_id ORDER BY q.id ASC')->fetchAll();
        Response::success($rows);
    }

    public function submeter(Request $request): never {
        $user = Auth::requireRole(['aluno', 'professor', 'admin']);
        $data = $request->body();
        $quizId = (int) ($data['quiz_id'] ?? 0);
        $respostas = $data['respostas'] ?? [];

        if ($quizId <= 0 || !is_array($respostas)) {
            Response::error('Dados do quiz inválidos.', 422);
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT id, correta, explicacao FROM perguntas WHERE quiz_id = :qid');
        $stmt->execute(['qid' => $quizId]);
        $perguntas = $stmt->fetchAll();

        $total = count($perguntas);
        $acertos = 0;
        $correcao = [];

        foreach ($perguntas as $p) {
            $pid = (string) $p['id'];
            $marcada = strtoupper((string) ($respostas[$pid] ?? ''));
            $ok = ($marcada === $p['correta']);
            if ($ok) {
                $acertos++;
            }
            $correcao[] = [
                'pergunta_id' => (int) $p['id'],
                'marcada' => $marcada,
                'correta' => $p['correta'],
                'acertou' => $ok,
                'explicacao' => $p['explicacao'],
            ];
        }

        $pontuacao = $total > 0 ? round(($acertos / $total) * 20, 2) : 0; // Escala angolana 0-20 valores

        $ins = $pdo->prepare('INSERT INTO tentativas_quiz (user_id, quiz_id, pontuacao, acertos, total_perguntas) VALUES (:uid, :qid, :pts, :ac, :tot)');
        $ins->execute([
            'uid' => $user['id'],
            'qid' => $quizId,
            'pts' => $pontuacao,
            'ac' => $acertos,
            'tot' => $total,
        ]);

        Response::success([
            'acertos' => $acertos,
            'total' => $total,
            'nota_20' => $pontuacao,
            'correcao' => $correcao,
        ], 'Quiz corrigido com sucesso!');
    }
}
