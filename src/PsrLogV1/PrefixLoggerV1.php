<?php

namespace nonini\Log\PsrLogV1;

use nonini\Log\Logger;
use nonini\Log\PsrLogCommon\PrefixLoggerCommonTrait;

class PrefixLoggerV1 extends Logger
{
    use PrefixLoggerCommonTrait;

    public function log($level, $message, array $context = [])
    {
        $this->wrappedLogger->log($level, $this->prefix . $message, $context);
    }
}
