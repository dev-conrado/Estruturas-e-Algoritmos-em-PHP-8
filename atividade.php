<?php
declare(strict_types=1);

// =========================================================
// ETAPA 1: Estrutura de Dados Base (Arrays)
// =========================================================
$chamados = [
    ['id' => 101, 'titulo' => 'Erro no login',     'status' => 1, 'prioridade' => 4],
    ['id' => 102, 'titulo' => 'Ajuste de cor',     'status' => 3, 'prioridade' => 1],
    ['id' => 103, 'titulo' => 'Queda do servidor', 'status' => 1, 'prioridade' => 5],
    ['id' => 104, 'titulo' => 'Relatório lento',   'status' => 2, 'prioridade' => 3],
    ['id' => 105, 'titulo' => 'Backup pendente',   'status' => 1, 'prioridade' => 2],
];

echo "Total de chamados registrados: " . count($chamados) . "\n\n";

// =========================================================
// ETAPA 2: Seleção Múltipla com match()
// =========================================================
function descreverStatus(int $status): string {
    return match ($status) {
        1 => 'Aberto',
        2 => 'Em Atendimento',
        3 => 'Cancelado',
        default => 'Desconhecido',
    };
}

// =========================================================
// ETAPA 3: Controle de Fluxo (foreach, continue e break)
// =========================================================
echo "--- Listagem de Chamados Ativos ---\n";
$filaAtendimento = [];

foreach ($chamados as $item) {
    // Pula chamados cancelados (status 3)
    if ($item['status'] === 3) {
        continue;
    }

    $statusTexto = descreverStatus($item['status']);
    echo "#{$item['id']} {$item['titulo']} ({$statusTexto})\n";

    // Adiciona apenas os abertos (status 1) na fila de atendimento
    if ($item['status'] === 1) {
        array_push($filaAtendimento, $item);
    }
}

// =========================================================
// ETAPA 4: Estruturas de Dados: Fila (FIFO) e Pilha (LIFO)
// =========================================================
echo "\n--- Processamento da Fila (FIFO) e Histórico (LIFO) ---\n";
$historicoConcluidos = [];

// Processando a Fila (FIFO - Primeiro a entrar, primeiro a sair)
while (count($filaAtendimento) > 0) {
    $atual = array_shift($filaAtendimento); // Remove do início da fila
    echo "Atendendo agora: {$atual['titulo']}\n";

    // Empilha no histórico (LIFO - Último a entrar, primeiro a sair)
    array_push($historicoConcluidos, $atual);
}

// Simulando um "Desfazer" (Ctrl+Z) na última ação usando Pilha (LIFO)
$ultimoAtendido = array_pop($historicoConcluidos); // Remove do topo da pilha
echo "Última ação desfeita (LIFO): {$ultimoAtendido['titulo']}\n";

// =========================================================
// ETAPA 5: Ordenação Manual com Bubble Sort
// =========================================================
function ordenarPorPrioridade(array $lista): array {
    $n = count($lista);

    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            // Ordena da MAIOR para a MENOR prioridade
            if ($lista[$j]['prioridade'] < $lista[$j + 1]['prioridade']) {
                // Troca temporária (swap)
                $temp = $lista[$j];
                $lista[$j] = $lista[$j + 1];
                $lista[$j + 1] = $temp;
            }
        }
    }

    return $lista;
}

$ordenados = ordenarPorPrioridade($chamados);

echo "\n--- Ranking de Prioridade (Bubble Sort) ---\n";
foreach ($ordenados as $c) {
    echo "[P{$c['prioridade']}] {$c['titulo']}\n";
}
