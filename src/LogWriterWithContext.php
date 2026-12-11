<?php

namespace nonini\Log;

interface LogWriterWithContext extends LogWriter
{
    public function write(string $level, string $message, array $context = []): void;
}
