<?php

namespace Lucinda\Logging;

use Lucinda\Logging\Exceptions\ConfigurationException;

/**
 * Locates and instances loggers based on XML content.
 */
final class Wrapper
{
    /**
     * Delegated loggers receiving each accepted log entry
     *
     * @var Logger[]
     */
    private array $loggers = array();

    /**
     * Reads XML tag loggers.{environment}, finds and saves loggers found.
     *
     * @param \SimpleXMLElement $xml XML containing logger settings.
     * @param RequestInformation $requestInformation Request metadata included
     * in generated log entries
     * @throws ConfigurationException If pointed file doesn't exist or is
     * invalid
     */
    public function __construct(
        \SimpleXMLElement $xml,
        RequestInformation $requestInformation
    ) {
        if (empty($xml->loggers)) {
            return;
        }
        $this->setLoggers($xml->loggers, $requestInformation);
    }

    /**
     * Reads XML tag for loggers and saves them for later use.
     *
     * @param \SimpleXMLElement $xml XML containing individual logger settings.
     * @param RequestInformation $requestInformation Request metadata included
     * in generated log entries
     * @throws ConfigurationException If pointed file doesn't exist or is
     * invalid
     */
    private function setLoggers(
        \SimpleXMLElement $xml,
        RequestInformation $requestInformation
    ): void {
        $list = $xml->xpath("logger");
        foreach ($list as $xmlProperties) {
            // detects class name
            $className = (string) $xmlProperties["class"];
            if (!$className) {
                throw new ConfigurationException(
                    "Attribute 'class' is mandatory for 'logger' tag"
                );
            }

            // detects wrapper for loggers
            $loggerWrapper = new $className(
                $xmlProperties,
                $requestInformation
            );
            $this->loggers[] = $loggerWrapper->getLogger();
        }
    }

    /**
     * Gets detected logger.
     *
     * @return Logger List of loggers found.
     */
    public function getLogger(): Logger
    {
        return new MultiLogger($this->loggers);
    }
}
