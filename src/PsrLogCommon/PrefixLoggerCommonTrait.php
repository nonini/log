<?php

namespace nonini\Log\PsrLogCommon;

use Psr\Log\LoggerInterface;

trait PrefixLoggerCommonTrait
{
    protected string $prefix;
    protected LoggerInterface $wrappedLogger;

    public function __construct(string $prefix, LoggerInterface $logger)
    {
        $this->prefix = $prefix;
        $this->wrappedLogger = $logger;
    }
}
