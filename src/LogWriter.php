<?php

namespace nonini\Log;

interface LogWriter
{
    public function write(string $level, string $message);
}
