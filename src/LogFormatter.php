<?php

namespace nonini\Log;

interface LogFormatter
{
    public function format(string $level, string $message, array $context = []);
}
