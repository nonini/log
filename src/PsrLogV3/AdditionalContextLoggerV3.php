<?php

namespace nonini\Log\PsrLogV3;

use nonini\Log\Logger;
use nonini\Log\PsrLogCommon\AdditionalContextLoggerCommonTrait;

class AdditionalContextLoggerV3 extends Logger
{
    use AdditionalContextLoggerCommonTrait;

    public function log($level, string|\Stringable $message, array $context = []): void
    {
        $this->wrappedLogger->log($level, $message, $context + $this->context);
    }
}
