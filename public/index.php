<?php

require dirname(__DIR__) . '/bootstrap.php';

try {
    
    $response = app('router')->dispatch(app('request'));
    $response->send();

} catch (\Throwable $e) {
    echo "Error: " . $e->getMessage();
}