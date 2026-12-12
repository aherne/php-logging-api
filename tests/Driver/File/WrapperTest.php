<?php

namespace Test\Lucinda\Logging\Driver\File;

use Lucinda\Logging\Driver\File\Logger;
use Lucinda\Logging\Driver\File\Wrapper;
use Lucinda\Logging\RequestInformation;
use Lucinda\UnitTest\Validator\Objects;

class WrapperTest
{
    public function getLogger()
    {
        $xml = simplexml_load_string(
            '<logger path="' . sys_get_temp_dir() . '/lucinda_file_wrapper_t' .
                'est" format="%v %m"/>'
        );
        $wrapper = new Wrapper($xml, new RequestInformation());

        return (new Objects(
            $wrapper->getLogger()
        ))->assertInstanceOf(Logger::class);
    }
}
