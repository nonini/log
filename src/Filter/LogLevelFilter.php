<?php

namespace nonini\Log\Filter;

use nonini\Log\LogFilter;
use nonini\Log\LogLevel;

class LogLevelFilter implements LogFilter
{
    protected int $level;

    public function __construct(string $level)
    {
        $this->level = LogLevel::mapNameToNumeric($level);
    }

    /**
     * @param string $level
     * @param string $message
     * @param array $context
     * @return bool
     */
    public function wants(string $level, string $message, array $context = []): bool
    {
        return LogLevel::mapNameToNumeric($level) <= $this->level;
    }

    public function getLevel(): string
    {
        return LogLevel::mapNumericToName($this->level);
    }
}
