<?php

namespace Lucinda\Logging;

use Lucinda\Logging\Exceptions\ConfigurationException;

/**
 * Implements an abstract converter from an XML line (child of
 * loggers.{environment}) to a Logger instance @ LoggingAPI
 */
abstract class AbstractLoggerWrapper
{
    /**
     * Wrapped logger receiving formatted or filtered log entries
     */
    protected Logger $logger;
    /**
     * Request metadata included in generated log entries
     */
    protected RequestInformation $requestInformation;

    /**
     * Calls children to return a \Lucinda\Logger instance from matching
     * "logger" XML tag
     *
     * @param \SimpleXMLElement $xml XML tag that is child of
     * loggers.(environment)
     * @param RequestInformation $requestInformation Request metadata included
     * in generated log entries
     * @throws ConfigurationException If required settings or dependencies are
     * missing or invalid
     */
    public function __construct(
        \SimpleXMLElement $xml,
        RequestInformation $requestInformation
    ) {
        $this->requestInformation = $requestInformation;
        $this->logger = $this->setLogger($xml);
    }

    /**
     * Detects Logger instance based on XML tag supplied
     *
     * @param \SimpleXMLElement $xml XML tag that is child of
     * loggers.(environment)
     * @return Logger Resolved set logger produced by this abstract logger
     * wrapper
     * @throws ConfigurationException If resources referenced in XML do not
     * exist or do not extend/implement required blueprint.
     */
    abstract protected function setLogger(\SimpleXMLElement $xml): Logger;

    /**
     * Gets detected logger
     *
     * @return Logger Wrapped logger receiving formatted or filtered log entries
     */
    public function getLogger(): Logger
    {
        return $this->logger;
    }
}
