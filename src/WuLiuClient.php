<?php
declare(strict_types=1);

namespace SixShop\AliyunWuliu;

use SixShop\Core\Helper;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class WuLiuClient
{

    private const string GATEWAY = 'https://wuliu.market.alicloudapi.com/';

    private HttpClientInterface $httpClient;

    public function __construct(private Config $config)
    {
        $this->httpClient = HttpClient::create([
            'base_uri' => self::GATEWAY,
            'headers' => [
                'Authorization' => 'APPCODE ' . $this->config->getAppCode(),
            ]
        ]);
    }

    /**
     * 获取物流信息
     * @param string $no 快递单号
     * @param string $type 快递公司编码
     * @return array
     */
    public function kdi(string $no, string $type = ''): array
    {
        $response = $this->httpClient->request('GET', 'kdi', [
            'query' => [
                'no' => $no,
                'type' => $type,
            ]
        ]);
        $result = json_decode($response->getContent(), true);
        if ($result['status'] == 0) {
            return $result['result'];
        } else {
            Helper::throw_logic_exception($result['msg']);
        }
    }
}