<?php
declare(strict_types=1);

namespace App\Agent;

use App\Core\Database;

class TutorAgent {
    public function responder(int $userId, string $mensagem, ?int $disciplinaId = null): array {
        $pdo = Database::getConnection();

        // Cria ou recupera conversa ativa
        $stmt = $pdo->prepare('SELECT id FROM conversas WHERE user_id = :uid ORDER BY id DESC LIMIT 1');
        $stmt->execute(['uid' => $userId]);
        $conv = $stmt->fetch();

        if (!$conv) {
            $ins = $pdo->prepare('INSERT INTO conversas (user_id, disciplina_id, titulo) VALUES (:uid, :did, :tit)');
            $ins->execute(['uid' => $userId, 'did' => $disciplinaId, 'tit' => mb_substr($mensagem, 0, 60)]);
            $conversaId = (int) $pdo->lastInsertId();
        } else {
            $conversaId = (int) $conv['id'];
        }

        // Guarda pergunta do aluno
        $insMsg = $pdo->prepare('INSERT INTO mensagens (conversa_id, remetente, conteudo) VALUES (:cid, "user", :txt)');
        $insMsg->execute(['cid' => $conversaId, 'txt' => $mensagem]);

        // Tenta API LLM externa se configurada no .env
        $apiKey = (string) env('LLM_API_KEY', '');
        $resposta = '';
        if ($apiKey !== '') {
            $resposta = $this->chamarLLM($mensagem, $apiKey);
        }

        // Contingência pedagógica inteligente baseada na Base de Conhecimento da escola
        if ($resposta === '') {
            $resposta = $this->gerarRespostaPedagogicaLocal($pdo, $mensagem);
        }

        $insResp = $pdo->prepare('INSERT INTO mensagens (conversa_id, remetente, conteudo) VALUES (:cid, "assistant", :txt)');
        $insResp->execute(['cid' => $conversaId, 'txt' => $resposta]);

        return [
            'conversa_id' => $conversaId,
            'resposta' => $resposta,
        ];
    }

    private function chamarLLM(string $mensagem, string $apiKey): string {
        $url = (string) env('LLM_API_URL', 'https://api.openai.com/v1/chat/completions');
        $model = (string) env('LLM_MODEL', 'gpt-4o-mini');

        $payload = json_encode([
            'model' => $model,
            'messages' => [
                ['role' => 'system', 'content' => 'És o Tutor IA oficial do Colégio 17 de Setembro (Uíge, Angola). Explica matérias do ensino secundário angolano de forma clara, estruturada e motivadora em português.'],
                ['role' => 'user', 'content' => $mensagem],
            ],
            'temperature' => 0.5,
        ]);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $apiKey,
            ],
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_TIMEOUT => 15,
        ]);

        $raw = curl_exec($ch);
        curl_close($ch);

        if ($raw) {
            $json = json_decode($raw, true);
            if (!empty($json['choices'][0]['message']['content'])) {
                return trim((string) $json['choices'][0]['message']['content']);
            }
        }
        return '';
    }

    private function gerarRespostaPedagogicaLocal(\PDO $pdo, string $pergunta): string {
        $termo = '%' . trim($pergunta) . '%';
        $stmt = $pdo->prepare('SELECT titulo, resumo FROM aulas WHERE titulo LIKE :t OR conteudo LIKE :t2 LIMIT 2');
        $stmt->execute(['t' => $termo, 't2' => $termo]);
        $aulas = $stmt->fetchAll();

        $gloss = $pdo->prepare('SELECT termo, definicao FROM glossario WHERE termo LIKE :t OR definicao LIKE :t2 LIMIT 2');
        $gloss->execute(['t' => $termo, 't2' => $termo]);
        $termos = $gloss->fetchAll();

        $texto = "Olá! Analisei a tua dúvida sobre **"{$pergunta}"** com base no currículo do Colégio 17 de Setembro.

";

        if (!empty($termos)) {
            $texto .= "📘 **Conceitos-chave encontrados:**
";
            foreach ($termos as $t) {
                $texto .= "• **{$t['termo']}:** {$t['definicao']}
";
            }
            $texto .= "
";
        }

        if (!empty($aulas)) {
            $texto .= "📚 **Aulas recomendadas na plataforma:**
";
            foreach ($aulas as $a) {
                $texto .= "• **{$a['titulo']}** — {$a['resumo']}
";
            }
            $texto .= "
";
        }

        if (empty($termos) && empty($aulas)) {
            $texto .= "💡 **Plano de Estudo Sugerido:**
1. Identifica a disciplina e a fórmula ou regra principal do tema.
2. Resolve um exemplo passo a passo antes de avançar para os exercícios.
3. Testa os teus conhecimentos na aba **Quizzes**.

Se quiseres, escreve o enunciado exato do exercício que estás a tentar resolver!";
        } else {
            $texto .= "Queres que eu te dê um exercício prático sobre este tema?";
        }

        return $texto;
    }
}
