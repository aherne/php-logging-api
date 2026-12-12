<?php

namespace Lucinda\Logging\Driver\ErrorLog;

use Lucinda\Logging\LogFormatter;
use Lucinda\Logging\Exceptions\WriteException;

/**
 * Logs messages/errors through PHP's native error_log facility.
 */
final class Logger extends \Lucinda\Logging\Logger
{
    /**
     * Formatter converting messages and failures into log-entry text
     */
    private LogFormatter $formatter;

    /**
     * Creates logger instance.
     *
     * @param LogFormatter $formatter Class responsible in creating and
     * formatting logging message.
     */
    public function __construct(LogFormatter $formatter)
    {
        $this->formatter = $formatter;
    }

    /**
     * Performs the act of logging.
     *
     * @param string|\Throwable $info Information that needs being logged
     * @param integer $level Log level (see:
     * https://tools.ietf.org/html/rfc5424)
     * @throws WriteException If log cannot complete with the supplied
     * dependencies
     */
    protected function log(string|\Throwable $info, int $level): void
    {
        if (!@error_log($this->formatter->format($info, $level))) {
            throw new WriteException('Cannot write PHP error log');
        }
    }
}
