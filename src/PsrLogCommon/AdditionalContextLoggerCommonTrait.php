<?php

namespace nonini\Log\PsrLogCommon;

use Psr\Log\LoggerInterface;

trait AdditionalContextLoggerCommonTrait
{
    protected array $context;
    protected LoggerInterface $wrappedLogger;

    public function __construct(array $context, LoggerInterface $logger)
    {
        $this->context = $context;
        $this->wrappedLogger = $logger;
    }
}
