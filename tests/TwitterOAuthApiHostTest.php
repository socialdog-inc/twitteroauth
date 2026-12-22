<?php

declare(strict_types=1);

namespace Abraham\TwitterOAuth\Test;

use PHPUnit\Framework\TestCase;
use Abraham\TwitterOAuth\TwitterOAuth;

class TwitterOAuthApiHostTest extends TestCase
{
    /**
     * @dataProvider provideRequests
     */
    public function testRequestHost(
        string $apiVersion,
        string $method,
        string $expectedUrl
    ) {
        $twitter = new class (CONSUMER_KEY, CONSUMER_SECRET) extends
            TwitterOAuth
        {
            protected function apiUrl(string $host, string $path)
            {
                // Expose the URL without sending the request.
                throw new \RuntimeException(parent::apiUrl($host, $path));
            }
        };
        $twitter->setApiVersion($apiVersion);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage($expectedUrl);
        $twitter->$method('path');
    }

    public function provideRequests(): array
    {
        $cases = [];
        foreach (['get', 'post', 'put', 'delete'] as $method) {
            $cases["v2 {$method}"] = ['2', $method, 'https://api.x.com/2/path'];
            $cases["v1.1 {$method}"] = [
                '1.1',
                $method,
                'https://api.twitter.com/1.1/path.json',
            ];
        }
        return $cases;
    }
}
