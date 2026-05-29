<?php

if (!function_exists('app')) {
    function app($abstract = null, array $parameters = [])
    {
        $container = Illuminate\Container\Container::getInstance();
        if (is_null($abstract)) return $container;
        return $container->make($abstract, $parameters);
    }
}

if (!function_exists('config')) {
    function config($key = null, $default = null)
    {
        $repository = app('config');
        if (is_null($key)) return $repository;
        return $repository->get($key, $default);
    }
}

if (!function_exists('view')) {
    function view($view, array $data = [], array $mergeData = [])
    {
        return app('view')->make($view, $data, $mergeData);
    }
}

if (!function_exists('response')) {
    function response($content = '', $status = 200, array $headers = [])
    {
        $factory = app(Illuminate\Contracts\Routing\ResponseFactory::class);
        if (func_num_args() === 0) return $factory;
        return $factory->make($content, $status, $headers);
    }
}

if (!function_exists('redirect')) {
    function redirect($to = null, $status = 302, $headers = [], $secure = null)
    {
        $redirector = app('redirect');
        if (is_null($to)) return $redirector;
        return $redirector->to($to, $status, $headers, $secure);
    }
}

if (!function_exists('route')) {
    function route($name, $parameters = [], $absolute = true)
    {
        return app('url')->route($name, $parameters, $absolute);
    }
}

if (!function_exists('basePath')) {
    function basePath(string $path = ''): string
    {
        $root = dirname(__DIR__, 2);
        return $path ? $root . DIRECTORY_SEPARATOR . ltrim($path, '/\\') : $root;
    }
}

if (!function_exists('env')) {
    function env($key, $default = null)
    {
        $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
        if ($value === false) {
            return $default;
        }
        return match (strtolower((string) $value)) {
            'true', '(true)'  => true,
            'false', '(false)' => false,
            'null', '(null)'   => null,
            default            => $value,
        };
    }
}