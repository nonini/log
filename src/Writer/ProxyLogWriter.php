<?php

namespace nonini\Log\Writer;

use nonini\Log\Logger;
use nonini\Log\LogWriterWithContext;

class ProxyLogWriter extends Logger implements LogWriterWithContext
{
    public function write(string $level, string $message, array $context = []): void
    {
        $this->log($level, $message, $context);
    }
}
