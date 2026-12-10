# Documentação do Projeto — Plataforma Web HomeSports&Bar

Esta documentação consolida o levantamento de requisitos, regras de negócio, estrutura de páginas (UX/UI), fluxos de agendamento e arquitetura técnica para o site da **HomeSports&Bar** (Canoas/RS), servindo como guia oficial antes da etapa de codificação.

---

## 1. Visão Geral e Posicionamento Estratégico

A **HomeSports&Bar** reúne quadra de Futebol 7 (grama sintética coberta), bar, churrasqueira/quiosque e área de lazer em um **ambiente único, integrado e seguro**.

Como grande parte dos clientes chega por anúncios patrocinados no **Instagram e Facebook** (majoritariamente pelo celular) e a marca busca ampliar seu reconhecimento em Canoas frente a concorrentes diretos (Orla, Breda, AABB, CSSGAPA) e casas de festas infantis, a plataforma terá **três pilares principais**:

1. **Vitrine de Alto Impacto Comercial:** Destacar os pontos fortes do espaço — cobertura, grama sintética, estacionamento e **acesso controlado com entrada e saída únicas** (argumento decisivo de segurança para famílias em festas).
2. **Central de Agendamento de Quadra & Quiosque:** Unificar a consulta de disponibilidade para jogos avulsos (com opção de adicionar churrasqueira/quiosque) integrada ao fluxo atual do cliente (**WebArena + WhatsApp**).
3. **Máquina de Vendas de FutFestas:** Aba exclusiva com prova social (fotos/vídeos do Instagram), comparativo de pacotes fixos com preço dinâmico por dia da semana e **Configurador Interativo ("Monte sua Festa")** com arrastar-e-soltar (*drag & drop*), cálculo em tempo real e envio de orçamento pré-formatado direto para o WhatsApp do proprietário.

---

## 2. Mapa do Site e Estrutura das Páginas (UX/UI)

### 2.1. Página Inicial (`Home`)
* **Hero Section (Topo):** Vídeo ou foto de destaque da quadra iluminada/evento acontecendo, headline forte (*"Futebol, Resenha e a Melhor Festa de Aniversário em Canoas"*) e dois botões claros: **`Montar minha FutFesta`** e **`Agendar Quadra / Churrasqueira`**.
* **Nossos Espaços & Diferenciais:** Cards visuais destacando:
  * Quadra Futebol 7 Coberta (Grama Sintética);
  * Espaço Integrado com Entrada e Saída Única (segurança total para crianças e convidados);
  * Quiosque com Churrasqueira (capacidade 40 pessoas) e Espaço Completo (até 120 pessoas);
  * Bar completo, mesa de sinuca, som ambiente e estacionamento.
* **Chamada Destaque FutFesta:** Prévia visual convidando para a aba exclusiva de aniversários.
* **Depoimentos e Avaliações:** Carrossel com avaliações reais de clientes e pais que realizaram festas ou jogam semanalmente.
* **Regras de Convivência & FAQ Rápido:** Ícones objetivos informando as normas da casa (uso exclusivo de chuteira society/futsal, não *pet friendly*, vedada entrada de alimentos/bebidas em jogos avulsos, proibido som externo/narguilé, uso obrigatório de camisa no bar).
* **Localização & Rodapé:** Mapa interativo (Google Maps em Canoas), horários de funcionamento e links rápidos.

---

### 2.2. Aba Exclusiva: `FutFestas` (Foco Principal de Conversão)

Dividida em **4 etapas fluidas**:

1. **O que é a FutFesta + Vitrine Instagram:** Explicação do formato de aniversário na quadra + galeria automática de fotos/Reels reais das últimas FutFestas.
2. **Seletor de Dia & Pacotes Fixos:** Atualização dinâmica dos valores conforme o dia da semana escolhido (**Sexta, Sábado ou Domingo**):
   * **Ouro (4h):** Sexta R$ 5.750 | Sábado R$ 6.150 | Domingo R$ 6.350 *(inclui alimentação completa para 40 pessoas — convidado extra acima de 40: +R$ 65/pessoa, combo brinquedos, 2 garçons extras, decoração, monitor, lembrancinhas e estacionamento)*.
   * **Prata (4h):** Sexta R$ 2.750 | Sábado R$ 3.150 | Domingo R$ 3.250 *(mesma estrutura, decoração, monitor e combo brinquedos + monitor; alimentação por conta do cliente)*.
   * **Bronze (4h):** Sexta R$ 1.850 | Sábado R$ 2.250 | Domingo R$ 2.350 *(espaço 4h, decoração, monitor de futebol, sinuca, estacionamento; sem brinquedos infláveis e sem alimentação)*.
   * **Light (4h):** Sexta R$ 1.150 | Sábado R$ 1.550 | Domingo R$ 1.650 *(espaço 4h, colete/bola, convite eletrônico, estacionamento)*.
   * **Mini (2h):** Sexta R$ 750 | Sábado R$ 850 | Domingo R$ 950 *(espaço 2h, colete/bola, convite eletrônico, estacionamento)*.
   * *Adicional de Hora Extra nos pacotes fixos:* R$ 450,00/hora.
3. **Configurador "Personalize o seu Pacote" (Drag & Drop + Touch Mobile):**
   * **Hora de Festa / Espaço Completo** *(mínimo obrigatório 1h)*: R$ 400,00/h
   * **Monitor de Futebol:** R$ 100,00/h
   * **Recreacionista:** R$ 100,00/h
   * **Combo Brinquedos (Inflável + Fliperama + Cama Elástica - mín. 4h):** R$ 700,00 *(ativa trava máx. 60 convidados)*
   * **Decoração Temática:** R$ 250,00
   * **Garçom (mín. 4h):** R$ 200,00
   * **Alimentação Básica (Salgados, doces, refri e água):** R$ 45,00/pessoa
   * **Alimentação Completa (Básica + Buffet de Salsipão):** R$ 65,00/pessoa
   * **Acesso ao Estacionamento:** R$ 10,00/veículo
   * **Convidados (Adultos + Crianças):** Valida lotação máxima (60 pessoas com brinquedos / 80 sem brinquedos).
4. **Checkout & WhatsApp:** Calcula total estimado, destaca o **sinal de 30% na reserva** (70% até o evento), permite escolher a forma de pagamento (PIX, Cartão, Dinheiro), apresenta a política de cancelamento (30 dias = 100% | 15 dias = 50% | <15 dias = 0%), salva protocolo no banco de dados e envia mensagem completa formatada para o WhatsApp do proprietário.

---

### 2.3. Página: `Agendamento de Quadra & Quiosque`
* Integração/link com **WebArena** + calendário semanal com bloqueios automáticos de escolinhas, mensalistas e festas confirmadas (+1h antes e +1h depois).
* Seleção entre **Só Quadra** (mín. 1h), **Quadra + Quiosque/Churrasqueira** ou **Só Quiosque** (4h, permitindo paralelismo com outro grupo na quadra quando não há FutFesta).
* Regra de pagamento presencial no dia do jogo e cancelamento até 4 dias antes sem cobrança.

---

### 2.4. Painel Administrativo (`/admin`)
* Acesso exclusivo do proprietário para editar preços de pacotes fixos e itens avulsos, gerenciar bloqueios/horários, acompanhar orçamentos enviados e atualizar fotos/depoimentos.

---

## 3. Stack Tecnológica
* **Frontend:** HTML5, Tailwind CSS, JavaScript Vanilla + SortableJS (Drag & Drop desktop e touch mobile).
* **Backend:** PHP 8+ com PDO.
* **Banco de Dados:** MySQL / MariaDB (compatível nativamente com XAMPP e hospedagens compartilhadas econômicas, estruturado com `arena_id` visando futura expansão SaaS para outras quadras).
