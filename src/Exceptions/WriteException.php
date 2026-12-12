<?php

namespace Lucinda\Logging\Exceptions;

/**
 * Reports failure to write a framework-owned logging destination.
 *
 * Retains the original failure as the previous exception when wrapping it.
 */
final class WriteException extends \RuntimeException
{
}
