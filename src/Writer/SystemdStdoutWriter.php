<?php

namespace nonini\Log\Writer;

use nonini\Log\LogLevel;
use nonini\Log\LogWriter;
use InvalidArgumentException;
use React\Stream\WritableResourceStream;
use React\Stream\WritableStreamInterface;

use function sprintf;

class SystemdStdoutWriter implements LogWriter
{
    // local0
    protected const DEFAULT_FACILITY = 10;

    protected WritableStreamInterface $stdOut;
    protected int $facility = self::DEFAULT_FACILITY;

    /**
     * @param WritableStreamInterface|null $stdOut
     */
    public function __construct(?WritableStreamInterface $stdOut = null)
    {
        if ($stdOut === null) {
            $this->stdOut = new WritableResourceStream(STDOUT);
        } else {
            $this->stdOut = $stdOut;
        }
    }

    public function setFacility(int $facility): void
    {
        if ($facility < 0 || $facility > 23) {
            throw new InvalidArgumentException("Facility needs to be between 0 and 23, got $facility");
        }
        $this->facility = $facility;
    }

    public function write(string $level, string $message): void
    {
        $this->stdOut->write(sprintf(
            "<%d>%s\n",
            LogLevel::mapNameToNumeric($level),
            $message
        ));
    }
}
