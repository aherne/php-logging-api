<?php

namespace Lucinda\Logging\Driver\Null;

/**
 * Creates a logger that discards messages.
 */
final class Wrapper extends \Lucinda\Logging\AbstractLoggerWrapper
{
    /**
     * Detects Logger instance based on XML tag supplied
     *
     * @param \SimpleXMLElement $xml XML tag that is child of
     * loggers.(environment)
     * @return Logger Resolved set logger produced by this wrapper
     */
    protected function setLogger(
        \SimpleXMLElement $xml
    ): \Lucinda\Logging\Logger {
        return new Logger();
    }
}
