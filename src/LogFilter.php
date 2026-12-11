<?php

namespace nonini\Log;

interface LogFilter
{
    public function wants(string $level, string $message, array $context = []): bool;
}
