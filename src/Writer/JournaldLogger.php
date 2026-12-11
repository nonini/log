<?php

namespace nonini\Log\Writer;

use nonini\Log\LogLevel;
use nonini\Log\LogWriterWithContext;
use nonini\systemd\NotificationMessage;
use nonini\systemd\NotificationSocket;

class JournaldLogger implements LogWriterWithContext
{
    public const JOURNALD_SOCKET = '/run/systemd/journal/socket';

    protected NotificationSocket $socket;
    protected array $extraFields = [];

    public function __construct(string $socket = null)
    {
        $this->socket = new NotificationSocket($socket ?: self::JOURNALD_SOCKET);
    }

    public function setIdentifier(?string $identifier): self
    {
        return $this->setExtraField('SYSLOG_IDENTIFIER', $identifier);
    }

    public function setExtraField(string $name, ?string $value): self
    {
        if ($value === null) {
            unset($this->extraFields[$name]);
        } else {
            $this->extraFields[$name] = $value;
        }

        return $this;
    }

    public function write(string $level, string $message, array $context = []): void
    {
        $this->socket->sendMessage(new NotificationMessage([
            'MESSAGE' => $message,
            'PRIORITY' => LogLevel::mapNameToNumeric($level),
        ] + $context + $this->extraFields));
    }
}
