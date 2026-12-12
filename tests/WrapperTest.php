<?php

namespace Test\Lucinda\Logging;

use Lucinda\Logging\MultiLogger;
use Lucinda\Logging\RequestInformation;
use Lucinda\Logging\Wrapper;
use Lucinda\UnitTest\Validator\Objects;

class WrapperTest
{
    public function getLogger()
    {
        $xml = simplexml_load_string(
            '<xml><loggers><logger class="Lucinda\Logging\Drive' .
                'r\Null\Wrapper"/></loggers></xml>'
        );
        $wrapper = new Wrapper($xml, new RequestInformation());

        return (new Objects(
            $wrapper->getLogger()
        ))->assertInstanceOf(MultiLogger::class);
    }
}
