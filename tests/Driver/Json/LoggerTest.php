<?php

namespace Test\Lucinda\Logging\Driver\Json;

use Lucinda\Logging\Driver\Json\Logger;
use Lucinda\Logging\RequestInformation;
use Lucinda\UnitTest\Validator\Arrays;
use Lucinda\UnitTest\Validator\Files;

class LoggerTest
{
    public function failures(): array
    {
        $results = [];
        $logger = new Logger(
            sys_get_temp_dir() . '/lucinda-missing-' . uniqid() . '/log',
            new RequestInformation()
        );
        try {
            $logger->info('write failure');
            $results[] = new \Lucinda\UnitTest\Result(false);
        } catch (\Lucinda\Logging\Exceptions\WriteException $error) {
            $results[] = new \Lucinda\UnitTest\Result(true);
        }
        try {
            $logger->info("\xB1");
            $results[] = new \Lucinda\UnitTest\Result(false);
        } catch (\Lucinda\Logging\Exceptions\WriteException $error) {
            $results[] = new \Lucinda\UnitTest\Result(
                $error->getPrevious() instanceof \JsonException
            );
        }
        return $results;
    }

    public function writes()
    {
        $filePath = sys_get_temp_dir() . "/lucinda_json_logger_test";
        $fileName = $filePath . "__" . date("Y-m-d") . ".json";
        if (file_exists($fileName)) {
            unlink($fileName);
        }

        $requestInformation = new RequestInformation();
        $requestInformation->setUri("/json");
        $logger = new Logger($filePath, $requestInformation, "Y-m-d");
        $logger->info("json-message");

        $payload = json_decode(trim(file_get_contents($fileName)), true);

        return [
            (new Files($fileName))->assertExists("creates json log file"),
            (new Arrays(
                $payload
            ))->assertContainsKey("timestamp", "writes timestamp"),
            (new Arrays($payload))->assertContainsKey("level", "writes level"),
            (new Arrays(
                $payload
            ))->assertContainsKey("message", "writes message"),
            (new Arrays(
                $payload
            ))->assertContainsValue("json-message", "writes message value"),
            (new Arrays(
                $payload
            ))->assertContainsValue("/json", "writes request uri")
        ];
    }
}
