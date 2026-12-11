<?php

namespace nonini\Log\Writer;

use nonini\Log\LogWriter;
use React\Stream\WritableStreamInterface;

class WritableStreamWriter implements LogWriter
{
    protected const DEFAULT_SEPARATOR = PHP_EOL;

    protected WritableStreamInterface $stream;
    protected string $separator = self::DEFAULT_SEPARATOR;

    public function __construct(WritableStreamInterface $stream)
    {
        $this->setStream($stream);
    }

    public function setSeparator(string $separator): void
    {
        $this->separator = $separator;
    }

    public function setStream(WritableStreamInterface $stream): void
    {
        $this->stream = $stream;
    }

    public function write(string $level, string $message): void
    {
        $this->stream->write("$level: $message" . $this->separator);
    }
}
