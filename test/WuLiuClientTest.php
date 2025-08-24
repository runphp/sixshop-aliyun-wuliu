<?php
declare(strict_types=1);
namespace SixShop\AliyunWuliu;

use PHPUnit\Framework\TestCase;

class WuLiuClientTest extends TestCase
{
    private WuLiuClient $client;
    protected function setUp(): void
    {
        $this->client = app(WuLiuClient::class);
    }


    public function testKdi(): void
    {
        $result = $this->client->kdi('DPK202576722639');
        $this->assertIsArray($result);
    }
}