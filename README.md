# 🎫 Sistema de Atendimento e Priorização de Chamados em PHP 8+

![PHP Version](https://img.shields.io/badge/PHP-8.0%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Paradigma](https://img.shields.io/badge/Estruturas_de_Dados-FIFO_%7C_LIFO_%7C_Bubble_Sort-0ea5e9?style=for-the-badge)
![Strict Types](https://img.shields.io/badge/Strict_Types-Enabled-10b981?style=for-the-badge)
![Status](https://img.shields.io/badge/Status-Concluído-success?style=for-the-badge)

Simulador de gerenciamento, triagem e priorização de chamados técnicos desenvolvido em **PHP 8+ puro**, sem o uso de atalhos nativos de ordenação (`sort()`), com foco no domínio de estruturas de dados clássicas, tipagem estrita e análise de complexidade algorítmica para entrevistas técnicas.

---

## 📋 Índice

- [Sobre o Projeto](#-sobre-o-projeto)
- [Conceitos e Estruturas Implementadas](#-conceitos-e-estruturas-implementadas)
- [Análise de Complexidade (Big-O)](#-análise-de-complexidade-big-o)
- [Pré-requisitos](#-pré-requisitos)
- [Como Executar](#-como-executar)
- [Exemplo de Saída no Terminal](#-exemplo-de-saída-no-terminal)
- [Estrutura do Código](#-estrutura-do-código)
- [Evoluções Futuras (Roadmap)](#-evoluções-futuras-roadmap)
- [Autor](#-autor)

---

## 🎯 Sobre o Projeto

Este projeto consolida os fundamentos essenciais de lógica de programação e ciência da computação aplicados ao ecossistema PHP moderno. A aplicação simula o fluxo completo de um sistema de Help Desk:

1. **Armazenamento** de tickets em arrays multidimensionais associativos.
2. **Classificação de status** com segurança de tipos (`strict_types=1`) e expressão `match()`.
3. **Filtragem de fluxo** ignorando tickets cancelados (`continue`) e controlando paradas críticas (`break`).
4. **Atendimento sequencial** utilizando **Fila (FIFO)** e histórico com funcionalidade de *"Desfazer (Ctrl+Z)"* utilizando **Pilha (LIFO)**.
5. **Ranking de urgência** implementado manualmente com o algoritmo **Bubble Sort**.

---

## 🧠 Conceitos e Estruturas Implementadas

| Etapa | Recurso / Estrutura | Descrição Técnica |
| :--- | :--- | :--- |
| **1. Modelagem** | `array` Multidimensional | Estrutura indexada contendo arrays associativos com `id`, `titulo`, `status` e `prioridade` (1 a 5). |
| **2. Tipagem e Decisão** | `declare(strict_types=1)` e `match()` | Garante comparação estrita (`===`) e bloqueia coerções silenciosas de tipos em tempo de execução. |
| **3. Controle de Fluxo** | `foreach`, `continue` e `break` | Filtra chamados ativos e prepara a fila apenas com tickets abertos (`status === 1`). |
| **4. Fila (FIFO)** | `array_push()` + `array_shift()` | *First-In, First-Out*: o primeiro chamado a entrar na fila é o primeiro a ser atendido. |
| **5. Pilha (LIFO)** | `array_push()` + `array_pop()` | *Last-In, First-Out*: registra o histórico de concluídos e permite desfazer o último atendimento. |
| **6. Ordenação Manual** | **Bubble Sort** | Manipulação direta de índices (`$i`, `$j`) e troca via variável auxiliar (`$temp`) da maior para a menor prioridade. |

---

## 📊 Análise de Complexidade (Big-O)

Como parte do estudo de performance algorítmica, a ordenação manual via Bubble Sort foi comparada às principais estratégias de mercado:

| Algoritmo | Tempo (Melhor Caso) | Tempo (Pior Caso) | Espaço Extra | Cenário de Uso |
| :--- | :---: | :---: | :---: | :--- |
| **Bubble Sort** *(Implementado)* | $O(n)$ | $O(n^2)$ | $O(1)$ | Validação de lógica de laços aninhados, swap manual e listas pequenas. |
| **Merge Sort** | $O(n \log n)$ | $O(n \log n)$ | $O(n)$ | Grandes volumes de dados que exigem ordenação estável e tempo previsível. |
| **Quick Sort** | $O(n \log n)$ | $O(n^2)$ | $O(\log n)$ | Padrão de mercado; excelente desempenho prático *in-place*. |

---

## ⚙️ Pré-requisitos

Para rodar este projeto localmente, você precisa apenas ter o **PHP 8.0 ou superior** instalado na sua máquina.

Verifique sua versão no terminal:
```bash
php -v


🚀 Como Executar
Clone este repositório:

git clone [https://github.com/seu-usuario/sistema-chamados-php.git](https://github.com/seu-usuario/sistema-chamados-php.git)

Acesse a pasta do projeto:
cd sistema-chamados-php

Execute o script via CLI:
php atividade.php

💻 Exemplo de Saída no Terminal
Ao executar php atividade.php, o console exibirá o processamento completo de todas as etapas:

Total de chamados registrados: 5

--- Listagem de Chamados Ativos ---
#101 Erro no login (Aberto)
#103 Queda do servidor (Aberto)
#104 Relatório lento (Em Atendimento)
#105 Backup pendente (Aberto)

--- Processamento da Fila (FIFO) e Histórico (LIFO) ---
Atendendo agora: Erro no login
Atendendo agora: Queda do servidor
Atendendo agora: Backup pendente
Última ação desfeita (LIFO): Backup pendente

--- Ranking de Prioridade (Bubble Sort) ---
[P5] Queda do servidor
[P4] Erro no login
[P3] Relatório lento
[P2] Backup pendente
[P1] Ajuste de cor


📂 Estrutura do Código
📁 sistema-chamados-php/
 ├── 📄 atividade.php   # Script principal contendo todas as 6 etapas comentadas
 └── 📄 README.md       # Documentação do projeto

 🔮 Evoluções Futuras (Roadmap)[ ] Refatorar o código procedural para Programação Orientada a Objetos (POO) encapsulando as regras na classe GerenciadorChamados.[ ] Adicionar flag de otimização ($trocou) no Bubble Sort para atingir $O(n)$ no melhor caso.[ ] Implementar uma segunda versão de ordenação utilizando Quick Sort recursivo.[ ] Adicionar testes unitários com PHPUnit.
 👨‍💻 Autor Conrado 
 Desenvolvido como atividade prática de Estruturas de Dados e Algoritmos em PHP 8+.
