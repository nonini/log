<?php

namespace nonini\Log\Writer;

use nonini\Log\LogWriterWithContext;
use nonini\Protocol\JsonRpc\JsonRpcConnection;

use function iconv;
use function microtime;

class JsonRpcConnectionWriter implements LogWriterWithContext
{
    protected const DEFAULT_RPC_METHOD = 'logger.log';

    protected JsonRpcConnection $connection;
    protected string $method = self::DEFAULT_RPC_METHOD;
    protected array $defaultContext;

    public function __construct(JsonRpcConnection $connection, array $defaultContext = [])
    {
        $this->connection = $connection;
        $this->defaultContext = $defaultContext;
    }

    public function setMethod(string $method): void
    {
        $this->method = $method;
    }

    public function write(string $level, string $message, array $context = []): void
    {
        $message = iconv('UTF-8', 'UTF-8//IGNORE', $message);
        $this->connection->notification($this->method, $this->defaultContext + [
            'level'     => $level,
            'timestamp' => microtime(true),
            'message'   => $message,
            'context'   => $context,
        ]);
    }
}
