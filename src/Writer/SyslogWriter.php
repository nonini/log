<?php

namespace nonini\Log\Writer;

use nonini\Log\LogLevel;
use nonini\Log\LogWriter;

use function openlog;
use function syslog;

class SyslogWriter implements LogWriter
{
    protected string $ident;
    protected string $facility;

    public function __construct(string $ident, string $facility)
    {
        $this->ident = $ident;
        $this->facility = $facility;
    }

    public function write(string $level, string $message): void
    {
        openlog($this->ident, LOG_PID, $this->facility);
        syslog(LogLevel::mapNameToNumeric($level), str_replace("\n", '    ', $message));
    }
}
