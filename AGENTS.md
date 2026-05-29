# LLPhant — Micro Framework com Chat IA

## Visão Geral

Micro framework PHP construído do zero com componentes Illuminate (Laravel) standalone.
Inclui um sistema de chat com IA usando o gateway **OpenCode Zen** e suporte multi-provedor
via **Strategy + Factory Pattern**.

## Stack

- **PHP 8.1+** com tipagem estrita
- **Laravel Illuminate** (container, config, routing, database, view, validation, http)
- **BladeOne** — template engine Blade standalone
- **GuzzleHttp** (PSR-18) — requisições HTTP
- **OpenCode Zen** — gateway de modelos de IA (OpenAI-compatible)
- **MySQL** configurado (SQLite também disponível)

## Arquitetura

```
public/index.php          → Front controller
bootstrap.php              → Service container (Illuminate Container)
routes/web.php            → Rotas
app/Http/Controllers/     → Controllers
app/Llm/                  → LLM layer (Strategy + Factory)
config/                   → Configurações
resources/views/          → Templates Blade (welcome.blade.php)
storage/prompts/          → System prompts (.md)
```

### Fluxo da Requisição

```
Request → public/index.php → bootstrap.php (container)
       → Router → LLMController::send()
       → LlmService → LlmFactory → ZenDriver
       → OpenCode Zen API → Response
       → JSON para o frontend
```

## LLM Layer — `app/Llm/`

### Contracts / Interface

**`app/Llm/Contracts/LlmDriver.php`**

```php
interface LlmDriver
{
    public function ask(string $prompt): string;
}
```

Todos os drivers implementam esta interface — **ISP** respeitado.

### Drivers disponíveis

| Driver | Provider | Endpoint | Auth |
|---|---|---|---|
| `zen` | OpenCode Zen | `POST /chat/completions` | `Authorization: Bearer` |
| `openai` | OpenAI | `POST /chat/completions` | `Authorization: Bearer` |
| `ollama` | Ollama (local) | `POST /chat/completions` | Nenhuma |
| `anthropic` | Anthropic | `POST /messages` | `x-api-key` |

### Driver Contract

Cada driver recebe **2 parâmetros** injetados pelo Factory:

```php
public function __construct(
    ClientInterface $http,  // PSR-18 client, pré-configurado pela Factory
    array $config           // Config específica do driver + system_prompt_path
)
```

Nunca criar HTTP Client dentro do driver — **DIP** respeitado.

### Trait `HandlesSystemPrompt`

Usada pelos drivers `ZenDriver`, `OpenAIDriver`, `OllamaDriver`.
Lê `$this->config['system_prompt_path']` e monta a `system` message.
Anthropic não usa a trait (API diferente — parâmetro `system` no topo do payload).

### Factory `LlmFactory`

```php
LlmFactory::make('zen')           // Retorna ZenDriver
LlmFactory::make()                // Usa config('services.llm.default')
LlmFactory::register('meu-driver', MeuDriver::class)  // Registra novo driver
```

A Factory:
1. Lê o nome do driver do config
2. Pega as configs específicas (`services.llm.drivers.<driver>`)
3. Injeta `system_prompt_path` no array de config
4. Cria o HTTP Client com `base_uri` e headers corretos
5. Instancia o driver com `($http, $config)`

### Service `LlmService`

Facade usado pelos controllers. Aceita driver opcional (se null, usa Factory):

```php
class LlmService
{
    public function __construct(?LlmDriver $driver = null)
    {
        $this->driver = $driver ?? LlmFactory::make();
    }
}
```

Registrado no container como singleton em `bootstrap.php`.

## System Prompt

Arquivo markdown em `storage/prompts/agente.md`.
Carregado como `system` role em todos os drivers (Cada driver com sua estratégia).

**Para mudar o comportamento do agente**, edite apenas este arquivo.

## Adicionar Novo Driver

1. Criar classe em `app/Llm/Drivers/` implementando `LlmDriver`
2. Adicionar config em `config/services.php` → `llm.drivers.<driver>`
3. Registrar no mapa da Factory: `LlmFactory::register('nome', Driver::class)`
4. A Factory cria o HTTP Client automaticamente — adicionar `match` em `createClient()` se precisar de config específica

## Configuração Principal

**`config/services.php`** — Config centralizada para todos os provedores:

```php
'llm' => [
    'default'            => env('LLM_DRIVER', 'zen'),
    'system_prompt_path' => basePath('storage/prompts/agente.md'),

    'drivers' => [
        'zen' => [
            'api_key'  => env('OPENAI_API_KEY'),
            'base_url' => env('OPENAI_BASE_URL', 'https://opencode.ai/zen/v1'),
            'model'    => 'big-pickle',
        ],
        // ...
    ],
],
```

Para trocar de provedor: mudar `LLM_DRIVER` no `.env`.

## Convenções de Código

- **PSR-4**: namespace `app\` → diretório `app/`
- **Injeção de dependência** via construtor (Container resolve automaticamente)
- **Helpers globais**: `app()`, `config()`, `view()`, `env()`, `basePath()`, `route()`, `response()`, `redirect()`
- **Interfaces** em `Contracts/`, traits em `Traits/`, exceções em `Exceptions/`
- **Configs**: toda config mutável em `config/`, valores fixos no array (não hardcoded em services)

## Rotas

| Método | URI | Controller | Descrição |
|---|---|---|---|
| GET | `/` | `LLMController::chat` | Página do chat |
| POST | `/chat/send` | `LLMController::send` | Envia prompt pra IA |

## Segurança

- `.env` no `.gitignore`
- Chaves de API configuradas via `.env`
- `storage/framework/views/*.php` no `.gitignore`

## Comandos

```bash
php -S localhost:8080 -t public    # Servidor de desenvolvimento
```

## Estrutura de Diretórios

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
│   ├── helpers/              → helpers.php (app, config, view, env...)
├── config/                   → app, database, services, view
├── resources/views/          → Templates Blade
├── routes/                   → web.php
├── storage/
│   ├── framework/views/      → Cache do Blade
│   └── prompts/              → agente.md (system prompt)
├── public/index.php
├── bootstrap.php
├── composer.json
├── AGENTS.md                 ← Este arquivo
```
