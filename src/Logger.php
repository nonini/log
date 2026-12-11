<?php

namespace nonini\Log;

use nonini\Log\PsrLogV1\LoggerV1;
use nonini\Log\PsrLogV3\LoggerV3;

// @codingStandardsIgnoreStart
if (PsrVersion::isV3()) {
    class Logger extends LoggerV3
    {
    }
} else {
    class Logger extends LoggerV1
    {
    }
}
