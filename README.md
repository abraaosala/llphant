# LLPhant — Micro Framework com Chat IA

Micro framework PHP construído do zero com componentes Illuminate (Laravel) standalone.
Inclui um sistema de chat com IA multi-provedor via **Strategy + Factory Pattern**.

## Requisitos

- PHP 8.1+
- Composer

## Instalação

```bash
composer install
cp .env.example .env
```

Configure as credenciais no `.env`:

```env
OPENAI_API_KEY=ss-sua-chave
OPENAI_BASE_URL=https://opencode.ai/zen/v1
```

## Executar

```bash
php -S localhost:8080 -t public
```

Acesse `http://localhost:8080`.

## Provedores Disponíveis

| Variável `.env` | Driver | Provedor |
|---|---|---|
| `OPENAI_API_KEY` + `OPENAI_BASE_URL` | `zen` | OpenCode Zen |
| `OPENAI_API_KEY` | `openai` | OpenAI |
| `OLLAMA_BASE_URL` | `ollama` | Ollama (local) |
| `ANTHROPIC_API_KEY` | `anthropic` | Anthropic |

Troque com `LLM_DRIVER=openai` no `.env`.

## Estrutura

```
├── app/
│   ├── Http/Controllers/     → LLMController, Controller base
│   ├── Llm/
│   │   ├── Contracts/        → LlmDriver interface
│   │   ├── Drivers/          → ZenDriver, OpenAIDriver, OllamaDriver, AnthropicDriver
│   │   ├── Exceptions/       → LlmException
│   │   ├── Traits/           → HandlesSystemPrompt
│   │   ├── LlmFactory.php    → Factory dos drivers
│   │   └── LlmService.php    → Facade usado pelos controllers
│   ├── helpers/              → Helpers (app, config, view, etc.)
├── config/                   → Config (app, database, services, view)
├── public/
│   └── index.php             → Front controller
├── resources/
│   └── views/                → Templates Blade
├── routes/
│   └── web.php               → Rotas
├── storage/
│   ├── framework/views/      → Cache do Blade
│   └── prompts/              → System prompt do agente
└── bootstrap.php              → Bootstrap do container
```

## Rotas

| Método | URI | Controller | Descrição |
|---|---|---|---|
| GET | `/` | `LLMController::chat` | Página do chat |
| POST | `/chat/send` | `LLMController::send` | Envia prompt pra IA |
