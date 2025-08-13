#!/usr/bin/env php
<?php

/*
    |--------------------------------------------------------------------------
    | MCP HTTP Server for Reverse Proxy Example
    |--------------------------------------------------------------------------
    |
    | This server is a simple MCP server that runs over HTTP.
    | It is intended to be used with a reverse proxy, such as NGINX.
    |
    | To Use:
    | 1. Run this script from your CLI: `php server.php`
    |    The server will listen on http://127.0.0.1:8080 by default.
    |
*/

declare(strict_types=1);

chdir(__DIR__);
require_once '../../vendor/autoload.php';

use PhpMcp\Server\Server;
use PhpMcp\Server\Transports\StreamableHttpServerTransport;
use Psr\Log\AbstractLogger;

class StderrLogger extends AbstractLogger
{
    public function log($level, \Stringable|string $message, array $context = []): void
    {
        fwrite(STDERR, sprintf("[%s][%s] %s %s\n", date('Y-m-d H:i:s'), strtoupper($level), $message, empty($context) ? '' : json_encode($context)));
    }
}

try {
    $logger = new StderrLogger();
    $logger->info('Starting MCP HTTP Server for Reverse Proxy Example...');

    $server = Server::make()
        ->withServerInfo('Reverse Proxy Example', '1.0.0')
        ->withLogger($logger)
        ->withTool(
            function (float $a, float $b, string $operation = 'add'): array {
                $result = match ($operation) {
                    'add' => $a + $b,
                    'subtract' => $a - $b,
                    'multiply' => $a * $b,
                    'divide' => $b != 0 ? $a / $b : throw new \InvalidArgumentException('Cannot divide by zero'),
                    default => throw new \InvalidArgumentException("Unknown operation: {$operation}")
                };

                return [
                    'operation' => $operation,
                    'operands' => [$a, $b],
                    'result' => $result
                ];
            },
            name: 'calculator',
            description: 'Perform basic math operations (add, subtract, multiply, divide)'
        )
        ->build();

    $transport = new StreamableHttpServerTransport('127.0.0.1', 8080, 'mcp');

    $server->listen($transport);

    $logger->info('Server listener stopped gracefully.');
    exit(0);
} catch (\Throwable $e) {
    fwrite(STDERR, "[MCP SERVER CRITICAL ERROR]\n");
    fwrite(STDERR, 'Error: ' . $e->getMessage() . "\n");
    fwrite(STDERR, 'File: ' . $e->getFile() . ':' . $e->getLine() . "\n");
    fwrite(STDERR, $e->getTraceAsString() . "\n");
    exit(1);
}
