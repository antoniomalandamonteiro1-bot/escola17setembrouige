<?php
declare(strict_types=1);

namespace App\Controllers\Api\V1;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;

class CurriculoController {
    public function disciplinas(): never {
        $pdo = Database::getConnection();
        $rows = $pdo->query('SELECT d.*, c.nome AS classe_nome, a.nome AS area_nome FROM disciplinas d LEFT JOIN classes c ON c.id = d.classe_id LEFT JOIN areas a ON a.id = d.area_id ORDER BY d.id ASC')->fetchAll();
        Response::success($rows);
    }

    public function aulas(Request $request): never {
        $pdo = Database::getConnection();
        $discId = $request->query('disciplina_id');
        if ($discId) {
            $stmt = $pdo->prepare('SELECT a.*, d.nome AS disciplina_nome FROM aulas a JOIN disciplinas d ON d.id = a.disciplina_id WHERE a.disciplina_id = :did ORDER BY a.ordem ASC');
            $stmt->execute(['did' => (int) $discId]);
            Response::success($stmt->fetchAll());
        }
        $rows = $pdo->query('SELECT a.*, d.nome AS disciplina_nome FROM aulas a JOIN disciplinas d ON d.id = a.disciplina_id ORDER BY a.id ASC')->fetchAll();
        Response::success($rows);
    }

    public function concluirAula(Request $request): never {
        $user = Auth::requireRole(['aluno', 'professor', 'admin']);
        $data = $request->body();
        $aulaId = (int) ($data['aula_id'] ?? 0);
        if ($aulaId <= 0) {
            Response::error('ID da aula inválido.', 422);
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('INSERT INTO progresso_alunos (user_id, aula_id, concluida, percentagem) VALUES (:uid, :aid, 1, 100) ON DUPLICATE KEY UPDATE concluida = 1, percentagem = 100');
        $stmt->execute(['uid' => $user['id'], 'aid' => $aulaId]);

        Response::success(['aula_id' => $aulaId], 'Progresso registado com sucesso!');
    }
}
