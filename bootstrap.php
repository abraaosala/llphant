<?php

require __DIR__ . '/vendor/autoload.php';

use Illuminate\Container\Container;
use Illuminate\Config\Repository;
use Illuminate\Support\Facades\Facade;

// Carrega os arquivos de funções auxiliares
require __DIR__ . "/app/helpers/helpers.php";

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

$app = Container::getInstance();
Container::setInstance($app);
Facade::setFacadeApplication($app);

$app->singleton('config', function () {
    $dbConfig = require __DIR__ . '/config/database.php';
    return new Repository([
        'app'      => require __DIR__ . '/config/app.php',
        'database' => $dbConfig,
        'view'     => require __DIR__ . '/config/view.php',
        "services"=> require __DIR__."/config/services.php"
    ]);
});


$systemPromptPath = basePath('storage/prompts/agente.md');
$systemPromptContent = $systemPromptPath && file_exists($systemPromptPath)
    ? file_get_contents($systemPromptPath) : null;
app('config')->set('services.llm.system_prompt_content', $systemPromptContent);

$app->singleton('events', fn ($app) => new Illuminate\Events\Dispatcher($app));

$app->singleton('files', fn () => new Illuminate\Filesystem\Filesystem);
$app->singleton(\app\Llm\LlmService::class, fn () => new \app\Llm\LlmService());

$app->singleton('translator', function ($app) {
    $loader = new Illuminate\Translation\FileLoader(
        $app['files'],
        $app['config']['app.locale_path']
    );
    return new Illuminate\Translation\Translator($loader, $app['config']['app.locale']);
});

$app->singleton('db.factory', fn ($app) => new Illuminate\Database\Connectors\ConnectionFactory($app));
$app->singleton('db', fn ($app) => new Illuminate\Database\DatabaseManager($app, $app['db.factory']));
$app->bind('db.connection', fn ($app) => $app['db']->connection());

$app->singleton('view.finder', fn ($app) => new Illuminate\View\FileViewFinder(
    $app['files'], $app['config']['view.paths']
));

$app->singleton('blade.compiler', fn ($app) => new Illuminate\View\Compilers\BladeCompiler(
    $app['files'], $app['config']['view.compiled']
));

$app->singleton('view', function ($app) {
    $resolver = new Illuminate\View\Engines\EngineResolver;
    $resolver->register('blade', fn () => new Illuminate\View\Engines\CompilerEngine($app['blade.compiler']));
    $resolver->register('php', fn () => new Illuminate\View\Engines\PhpEngine);

    $factory = new Illuminate\View\Factory($resolver, $app['view.finder'], $app['events']);
    $factory->setContainer($app);
    $factory->share('app', $app);
    return $factory;
});

$app->singleton('validator', function ($app) {
    $factory = new Illuminate\Validation\Factory($app['translator'], $app);
    if (isset($app['db'])) {
        $factory->setPresenceVerifier(new Illuminate\Validation\DatabasePresenceVerifier($app['db']));
    }
    return $factory;
});

$app->singleton('router', fn ($app) => new Illuminate\Routing\Router($app['events'], $app));
$app->singleton(Illuminate\Routing\Contracts\CallableDispatcher::class, fn ($app) => new Illuminate\Routing\CallableDispatcher($app));
$app->singleton(Illuminate\Routing\Contracts\ControllerDispatcher::class, fn ($app) => new Illuminate\Routing\ControllerDispatcher($app));

require __DIR__ . '/routes/web.php';
app('router')->getRoutes()->refreshNameLookups();

$app->singleton(Illuminate\Contracts\Routing\ResponseFactory::class, function ($app) {
    return new Illuminate\Routing\ResponseFactory(
        $app['view'],
        $app['redirect']
    );
});

$app->singleton('redirect', fn ($app) => new Illuminate\Routing\Redirector($app['url']));

$app->singleton('url', function ($app) {
    $routes = $app['router']->getRoutes();
    $app->instance('routes', $routes);
    return new Illuminate\Routing\UrlGenerator(
        $routes,
        $app->rebinding('request', fn ($app, $request) => $app['url']->setRequest($request)),
        $app['config']['app.url']
    );
});

$app->singleton('request', fn () => Illuminate\Http\Request::capture());
$app->rebinding('request', fn ($app, $request) => $app['url']->setRequest($request));
$app['request']->setRouteResolver(fn () => $app['router']->current() ?? null);

$app->singleton(Psr\Http\Message\ServerRequestInterface::class, function ($app) {
    try {
        return (new Symfony\Bridge\PsrHttpMessage\Factory\PsrHttpFactory)
            ->createRequest($app['request']);
    } catch (\Throwable $e) {
        return new Nyholm\Psr7\ServerRequest('GET', 'http://localhost');
    }
});

$app->singleton(Psr\Http\Message\ResponseInterface::class, fn () => new Nyholm\Psr7\Response);

$app->singleton(eftec\bladeone\BladeOne::class, fn () => new eftec\bladeone\BladeOne(
    $app['config']['view.paths'],
    $app['config']['view.compiled'],
    eftec\bladeone\BladeOne::MODE_AUTO
));
