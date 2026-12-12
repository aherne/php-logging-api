<?php

namespace Lucinda\Logging;

/**
 * Encapsulates user request information
 */
final class RequestInformation
{
    /**
     * Request URI captured for subsequent log entries
     */
    private ?string $uri = null;
    /**
     * Client address captured for subsequent log entries
     */
    private ?string $ipAddress = null;
    /**
     * User-agent identifier captured for subsequent log entries
     */
    private ?string $userAgent = null;

    /**
     * Sets relative URI (page) requested by client
     *
     * @param string $uri Application-relative URI associated with the request
     */
    public function setUri(string $uri): void
    {
        $this->uri = $uri;
    }

    /**
     * Sets ip address used by client
     *
     * @param string $ipAddress Client address associated with the request or
     * log entry
     */
    public function setIpAddress(string $ipAddress): void
    {
        $this->ipAddress = $ipAddress;
    }

    /**
     * Sets client's user agent
     *
     * @param string $userAgent User-agent identifier reported by the client
     */
    public function setUserAgent(string $userAgent): void
    {
        $this->userAgent = $userAgent;
    }

    /**
     * Gets relative URI (page) requested by client
     *
     * @return ?string Request URI captured for subsequent log entries
     */
    public function getUri(): ?string
    {
        return $this->uri;
    }

    /**
     * Gets ip address used by client
     *
     * @return ?string Client address captured for subsequent log entries
     */
    public function getIpAddress(): ?string
    {
        return $this->ipAddress;
    }

    /**
     * Gets client's user agent
     *
     * @return ?string User-agent identifier captured for subsequent log entries
     */
    public function getUserAgent(): ?string
    {
        return $this->userAgent;
    }
}
