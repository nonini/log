<?php

namespace nonini\Log\PsrLogCommon;

use nonini\Log\LogFilter;
use nonini\Log\LogWriter;
use Psr\Log\LoggerTrait;

use function array_values;
use function spl_object_hash;

trait LoggerCommonTrait
{
    use LoggerTrait;

    /** @var LogWriter[] */
    protected array $writers = [];

    /** @var LogFilter[] */
    protected array $filters = [];

    public function addWriter(LogWriter $writer): void
    {
        $this->writers[spl_object_hash($writer)] = $writer;
    }

    public function addFilter(LogFilter $filter): void
    {
        $this->filters[spl_object_hash($filter)] = $filter;
    }

    public function getWriters(): array
    {
        return array_values($this->writers);
    }

    public function getFilters(): array
    {
        return array_values($this->filters);
    }

    public function removeWriter(LogWriter $writer): void
    {
        unset($this->filters[spl_object_hash($writer)]);
    }

    public function removeFilter(LogFilter $filter): void
    {
        unset($this->filters[spl_object_hash($filter)]);
    }

    public function wants(string $level, string $message, array $context = []): bool
    {
        foreach ($this->filters as $filter) {
            if (! $filter->wants($level, $message, $context)) {
                return false;
            }
        }

        return true;
    }

    protected function formatMessage(string $message, array $context = []): string
    {
        if (empty($context)) {
            return $message;
        } else {
            return \sprintf($message, $context);
        }
    }
}
