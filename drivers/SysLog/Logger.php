<?php

namespace Lucinda\Logging\Driver\SysLog;

use Lucinda\Logging\LogFormatter;
use Lucinda\Logging\Exceptions\WriteException;

/**
 * Logs messages/errors into syslog service.
 */
final class Logger extends \Lucinda\Logging\Logger
{
    /**
     * Application identifier included in provider or system-log requests
     */
    private string $applicationName;
    /**
     * Formatter converting messages and failures into log-entry text
     */
    private LogFormatter $formatter;

    /**
     * Creates a logger instance.
     *
     * @param string       $applicationName Name of your application to appear
     * in log lines.
     * @param LogFormatter $formatter       Class responsible in creating and
     * formatting logging message.
     */
    public function __construct(
        string $applicationName,
        LogFormatter $formatter
    ) {
        $this->applicationName = $applicationName;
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
        $message = $this->formatter->format($info, $level);

        if (!@openlog($this->applicationName, LOG_NDELAY, LOG_USER)) {
            throw new WriteException('Cannot open system log');
        }

        try {
            if (!@syslog($level, $message)) {
                throw new WriteException('Cannot write system log');
            }
        } finally {
            @closelog();
        }
    }
}
