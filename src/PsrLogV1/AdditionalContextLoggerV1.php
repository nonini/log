<?php

namespace nonini\Log\PsrLogV1;

use nonini\Log\Logger;
use nonini\Log\PsrLogCommon\AdditionalContextLoggerCommonTrait;

class AdditionalContextLoggerV1 extends Logger
{
    use AdditionalContextLoggerCommonTrait;

    public function log($level, $message, array $context = [])
    {
        $this->wrappedLogger->log($level, $message, $context + $this->context);
    }
}
