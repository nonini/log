<?php

namespace nonini\Log\PsrLogV3;

use nonini\Log\Logger;
use nonini\Log\PsrLogCommon\PrefixLoggerCommonTrait;

class PrefixLoggerV3 extends Logger
{
    use PrefixLoggerCommonTrait;

    public function log($level, string|\Stringable $message, array $context = []): void
    {
        $this->wrappedLogger->log($level, $this->prefix . $message, $context);
    }
}
