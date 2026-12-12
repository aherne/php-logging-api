<?php

namespace Test\Lucinda\Logging\Exceptions;

use Lucinda\Logging\Exceptions\ConfigurationException;
use Lucinda\UnitTest\Validator\Objects;

class ConfigurationExceptionTest
{
    public function exception()
    {
        return (new Objects(
            new ConfigurationException("test")
        ))->assertInstanceOf(\Exception::class);
    }
}
