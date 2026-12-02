USE `escola17_db`;

INSERT INTO `areas` (`id`, `nome`, `descricao`) VALUES
(1, 'Ciências Físicas e Biológicas', 'Área vocacionada para Matemática, Física, Química e Biologia.'),
(2, 'Ciências Económicas e Jurídicas', 'Área vocacionada para Economia, Direito, Geografia e História.'),
(3, 'Tronco Comum / Geral', 'Disciplinas transversais do Ensino Secundário.');

INSERT INTO `classes` (`id`, `nome`, `nivel`) VALUES
(1, '10ª Classe', 'II Ciclo do Ensino Secundário'),
(2, '11ª Classe', 'II Ciclo do Ensino Secundário'),
(3, '12ª Classe', 'II Ciclo do Ensino Secundário');

-- Senha padrão para todos os utilizadores de teste: 123456
-- Hash bcrypt válido gerado para '123456'
INSERT INTO `users` (`id`, `nome`, `email`, `password_hash`, `role`, `classe_id`, `area_id`, `ativo`) VALUES
(1, 'Administrador Colégio 17', 'admin@colegio17.ao', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL, NULL, 1),
(2, 'Prof. Manuel António', 'professor@colegio17.ao', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'professor', NULL, 1, 1),
(3, 'Estudante Joana Bunga', 'aluno@colegio17.ao', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'aluno', 2, 1, 1);

INSERT INTO `disciplinas` (`id`, `codigo`, `nome`, `descricao`, `classe_id`, `area_id`, `cor_destaque`, `icone`) VALUES
(1, 'MAT-11', 'Matemática', 'Funções reais, trigonometria, sucessões e introdução ao cálculo.', 2, 1, '#1d4ed8', 'calculator'),
(2, 'FIS-11', 'Física', 'Mecânica clássica, leis de Newton, trabalho, energia e eletrostática.', 2, 1, '#0284c7', 'atom'),
(3, 'QUI-11', 'Química', 'Ligações químicas, estequiometria, soluções e equilíbrio químico.', 2, 1, '#059669', 'flask'),
(4, 'BIO-11', 'Biologia', 'Biologia celular, metabolismo energético, genética e ecologia.', 2, 1, '#16a34a', 'dna'),
(5, 'POR-11', 'Língua Portuguesa', 'Interpretação textual, gramática normativa e literatura angolana.', 2, 3, '#d97706', 'book-open'),
(6, 'INF-11', 'Informática', 'Algoritmos, lógica de programação, redes e bases de dados.', 2, 1, '#4f46e5', 'cpu');

INSERT INTO `unidades` (`id`, `disciplina_id`, `numero`, `titulo`, `resumo`) VALUES
(1, 1, 1, 'Funções Reais de Variável Real', 'Domínio, contradomínio, zeros e monotonia de funções.'),
(2, 2, 1, 'Dinâmica e Leis de Newton', 'Forças, massa, aceleração e aplicações práticas.'),
(3, 3, 1, 'Cálculos Estequiométricos', 'Mole, massa molar e rendimento das reações químicas.'),
(4, 6, 1, 'Fundamentos de Algoritmia', 'Estruturas sequenciais, condicionais e repetitivas.');

INSERT INTO `aulas` (`id`, `disciplina_id`, `unidade_id`, `professor_id`, `titulo`, `resumo`, `conteudo`, `duracao_min`, `ordem`) VALUES
(1, 1, 1, 2, 'Estudo Completo da Função Quadrática', 'Vértice, concavidade, discriminante e esboço gráfico.',
'<h3>1. Definição</h3><p>Uma função quadrática é definida por <strong>f(x) = ax² + bx + c</strong>, com <em>a ≠ 0</em>.</p><h3>2. Discriminante (Δ)</h3><p>Calcula-se por <strong>Δ = b² - 4ac</strong>:</p><ul><li>Se Δ &gt; 0: duas raízes reais distintas.</li><li>Se Δ = 0: uma raiz real dupla.</li><li>Se Δ &lt; 0: não existem raízes reais.</li></ul><h3>3. Coordenadas do Vértice</h3><p>Xv = -b / (2a) e Yv = -Δ / (4a).</p>', 35, 1),
(2, 2, 2, 2, 'As Três Leis de Newton na Prática', 'Inércia, princípio fundamental da dinâmica e ação-reação.',
'<h3>1ª Lei (Inércia)</h3><p>Todo corpo permanece em repouso ou em movimento retilíneo uniforme se a resultante das forças for nula.</p><h3>2ª Lei (Princípio Fundamental)</h3><p>A força resultante é igual ao produto da massa pela aceleração: <strong>F = m · a</strong> (em Newtons).</p><h3>3ª Lei (Ação e Reação)</h3><p>A toda ação corresponde uma reação de igual intensidade, mesma direção e sentido oposto.</p>', 40, 1),
(3, 3, 3, 2, 'Conceito de Mole e Massa Molar', 'Relação entre massa, número de Avogadro e quantidade de substância.',
'<h3>Constante de Avogadro</h3><p>1 mole contém exatamente <strong>6,022 × 10²³</strong> entidades elementares.</p><h3>Fórmula Fundamental</h3><p><strong>n = m / M</strong>, onde <em>n</em> é o número de moles (mol), <em>m</em> é a massa (g) e <em>M</em> é a massa molar (g/mol).</p>', 30, 1),
(4, 6, 4, 2, 'Estruturas Condicionais em Algoritmos', 'Tomada de decisão com SE...ENTÃO...SENÃO.',
'<h3>Lógica de Decisão</h3><p>Permite que o programa execute blocos diferentes conforme uma condição lógica seja verdadeira ou falsa.</p><pre>Se media &gt;= 10 Entao
   Escreva("Aprovado")
Senao
   Escreva("Recurso")
FimSe</pre>', 30, 1);

INSERT INTO `quizzes` (`id`, `disciplina_id`, `aula_id`, `titulo`, `descricao`, `tempo_limite_min`) VALUES
(1, 1, 1, 'Quiz: Função Quadrática', 'Avalia os teus conhecimentos sobre raízes e vértice da parábola.', 10),
(2, 2, 2, 'Quiz: Leis de Newton', 'Exercícios rápidos de dinâmica clássica.', 10);

INSERT INTO `perguntas` (`id`, `quiz_id`, `enunciado`, `opcao_a`, `opcao_b`, `opcao_c`, `opcao_d`, `correta`, `explicacao`) VALUES
(1, 1, 'Qual é o valor do discriminante Δ da função f(x) = x² - 5x + 6?', '1', '25', '-1', '12', 'A', 'Δ = (-5)² - 4(1)(6) = 25 - 24 = 1.'),
(2, 1, 'Quando o coeficiente "a" é negativo (a < 0), a concavidade da parábola volta-se para:', 'Cima', 'Baixo', 'Direita', 'Esquerda', 'B', 'Para a < 0, a parábola tem concavidade voltada para baixo e admite valor máximo.'),
(3, 2, 'Qual é a força resultante necessária para acelerar um corpo de 4 kg a 3 m/s²?', '7 N', '1,33 N', '12 N', '24 N', 'C', 'Pela 2ª Lei de Newton: F = m · a = 4 × 3 = 12 N.');

INSERT INTO `provas_anteriores` (`id`, `disciplina_id`, `titulo`, `ano_letivo`, `trimestre`, `conteudo_resumo`) VALUES
(1, 1, 'Prova Trimestral de Matemática - 11ª Classe', '2025/2026', '1º Trimestre', 'Inclui estudo de funções quadráticas, inequações e problemas aplicados.'),
(2, 2, 'Exame de Física - Mecânica', '2025/2026', '1º Trimestre', 'Questões sobre cinemática escalar e Leis de Newton.');

INSERT INTO `glossario` (`id`, `disciplina_id`, `termo`, `definicao`) VALUES
(1, 1, 'Discriminante (Δ)', 'Expressão b² - 4ac que determina a natureza das raízes de uma equação do 2º grau.'),
(2, 2, 'Inércia', 'Propriedade da matéria de resistir a qualquer variação no seu estado de repouso ou movimento.'),
(3, 3, 'Massa Molar', 'Massa de uma mole de átomos ou moléculas de uma substância, expressa em g/mol.');
