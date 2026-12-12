<?php

namespace Lucinda\Logging\Driver\Stream;

use Lucinda\Logging\Exceptions\ConfigurationException;
use Lucinda\Logging\LogFormatter;
use Lucinda\Logging\Exceptions\WriteException;

/**
 * Logs messages/errors into stdout or stderr.
 */
final class Logger extends \Lucinda\Logging\Logger
{
    /**
     * Open stream receiving output
     */
    private string $stream;
    /**
     * Formatter converting messages and failures into log-entry text
     */
    private LogFormatter $formatter;

    /**
     * Creates logger instance.
     *
     * @param string       $stream    Stream URI to write into.
     * @param LogFormatter $formatter Class responsible in creating and
     * formatting logging message.
     * @throws ConfigurationException If stream is not supported.
     */
    public function __construct(string $stream, LogFormatter $formatter)
    {
        if (!in_array($stream, ["php://stdout", "php://stderr"], true)) {
            throw new ConfigurationException(
                "Stream logger only supports 'php://stdout' or 'php://stderr'"
            );
        }

        $this->stream = $stream;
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
        $line = $this->formatter->format($info, $level) . "\n";
        if (@file_put_contents($this->stream, $line) !== strlen($line)) {
            throw new WriteException('Cannot write log stream');
        }
    }
}
