<?php

/**
 * 微信小程序工具类
 * 
 * @author AI
 * @description 招聘平台微信小程序对接工具类，提供登录授权、用户信息获取等功能
 */

class WechatMiniProgram
{
    /**
     * 小程序AppID
     * @var string
     */
    private $appId;

    /**
     * 小程序AppSecret
     * @var string
     */
    private $appSecret;

    /**
     * API基础URL
     * @var string
     */
    private $apiBaseUrl = 'https://api.weixin.qq.com';

    /**
     * 构造函数
     *
     * @param string $appId 小程序AppID
     * @param string $appSecret 小程序AppSecret
     */
    public function __construct($appId = null, $appSecret = null)
    {
        $config = \Phalcon\Di::getDefault()->getConfig();
        $this->appId = $appId ?: $config->wechat->miniprogram->app_id;
        $this->appSecret = $appSecret ?: $config->wechat->miniprogram->app_secret;
    }

    /**
     * 通过code获取session_key和openid
     *
     * @param string $code 小程序登录凭证
     * @return array
     */
    public function code2Session($code)
    {
        $url = $this->apiBaseUrl . '/sns/jscode2session';
        $params = [
            'appid' => $this->appId,
            'secret' => $this->appSecret,
            'js_code' => $code,
            'grant_type' => 'authorization_code'
        ];

        $response = $this->httpGet($url, $params);
        $result = json_decode($response, true);

        if (isset($result['errcode']) && $result['errcode'] != 0) {
            return [
                'success' => false,
                'message' => $result['errmsg'] ?? '获取session失败',
                'errcode' => $result['errcode']
            ];
        }

        return [
            'success' => true,
            'data' => [
                'openid' => $result['openid'],
                'session_key' => $result['session_key'],
                'unionid' => $result['unionid'] ?? null
            ]
        ];
    }

    /**
     * 解密用户敏感数据
     *
     * @param string $sessionKey 会话密钥
     * @param string $encryptedData 加密数据
     * @param string $iv 初始向量
     * @return array
     */
    public function decryptData($sessionKey, $encryptedData, $iv)
    {
        $aesKey = base64_decode($sessionKey);
        $aesIV = base64_decode($iv);
        $aesCipher = base64_decode($encryptedData);

        $result = openssl_decrypt($aesCipher, "AES-128-CBC", $aesKey, 1, $aesIV);
        $dataObj = json_decode($result, true);

        if ($dataObj == null) {
            return [
                'success' => false,
                'message' => '数据解密失败'
            ];
        }

        // 验证水印
        if ($dataObj['watermark']['appid'] !== $this->appId) {
            return [
                'success' => false,
                'message' => 'AppID不匹配'
            ];
        }

        return [
            'success' => true,
            'data' => $dataObj
        ];
    }

    /**
     * 获取小程序全局唯一后台接口调用凭据
     *
     * @return array
     */
    public function getAccessToken()
    {
        $cacheKey = 'wechat_miniprogram_access_token';
        $cache = \Phalcon\Di::getDefault()->get('cache');
        
        // 尝试从缓存获取
        $accessToken = $cache->get($cacheKey);
        if ($accessToken) {
            return [
                'success' => true,
                'data' => ['access_token' => $accessToken]
            ];
        }

        $url = $this->apiBaseUrl . '/cgi-bin/token';
        $params = [
            'grant_type' => 'client_credential',
            'appid' => $this->appId,
            'secret' => $this->appSecret
        ];

        $response = $this->httpGet($url, $params);
        $result = json_decode($response, true);

        if (isset($result['errcode'])) {
            return [
                'success' => false,
                'message' => $result['errmsg'] ?? '获取access_token失败',
                'errcode' => $result['errcode']
            ];
        }

        // 缓存access_token（提前5分钟过期）
        $cache->save($cacheKey, $result['access_token'], $result['expires_in'] - 300);

        return [
            'success' => true,
            'data' => $result
        ];
    }

    /**
     * 发送订阅消息
     *
     * @param string $openid 用户openid
     * @param string $templateId 模板ID
     * @param array $data 模板数据
     * @param string $page 跳转页面
     * @return array
     */
    public function sendSubscribeMessage($openid, $templateId, $data, $page = '')
    {
        $accessTokenResult = $this->getAccessToken();
        if (!$accessTokenResult['success']) {
            return $accessTokenResult;
        }

        $accessToken = $accessTokenResult['data']['access_token'];
        $url = $this->apiBaseUrl . '/cgi-bin/message/subscribe/send?access_token=' . $accessToken;

        $postData = [
            'touser' => $openid,
            'template_id' => $templateId,
            'page' => $page,
            'data' => $data,
            'miniprogram_state' => 'formal', // formal:正式版 trial:体验版 developer:开发版
            'lang' => 'zh_CN'
        ];

        $response = $this->httpPost($url, json_encode($postData));
        $result = json_decode($response, true);

        if (isset($result['errcode']) && $result['errcode'] != 0) {
            return [
                'success' => false,
                'message' => $result['errmsg'] ?? '发送消息失败',
                'errcode' => $result['errcode']
            ];
        }

        return [
            'success' => true,
            'message' => '消息发送成功'
        ];
    }

    /**
     * 生成小程序码
     *
     * @param string $scene 场景值
     * @param string $page 页面路径
     * @param int $width 二维码宽度
     * @return array
     */
    public function getUnlimitedQRCode($scene, $page = '', $width = 430)
    {
        $accessTokenResult = $this->getAccessToken();
        if (!$accessTokenResult['success']) {
            return $accessTokenResult;
        }

        $accessToken = $accessTokenResult['data']['access_token'];
        $url = $this->apiBaseUrl . '/wxa/getwxacodeunlimit?access_token=' . $accessToken;

        $postData = [
            'scene' => $scene,
            'page' => $page,
            'width' => $width,
            'auto_color' => false,
            'line_color' => ['r' => 0, 'g' => 0, 'b' => 0],
            'is_hyaline' => false
        ];

        $response = $this->httpPost($url, json_encode($postData));
        
        // 检查是否返回图片数据
        if (strpos($response, '{"errcode"') === 0) {
            $result = json_decode($response, true);
            return [
                'success' => false,
                'message' => $result['errmsg'] ?? '生成小程序码失败',
                'errcode' => $result['errcode']
            ];
        }

        return [
            'success' => true,
            'data' => $response // 二进制图片数据
        ];
    }

    /**
     * 验证消息推送签名
     *
     * @param string $signature 微信加密签名
     * @param string $timestamp 时间戳
     * @param string $nonce 随机数
     * @param string $token 验证token
     * @return bool
     */
    public function checkSignature($signature, $timestamp, $nonce, $token)
    {
        $tmpArr = [$token, $timestamp, $nonce];
        sort($tmpArr, SORT_STRING);
        $tmpStr = implode($tmpArr);
        $tmpStr = sha1($tmpStr);

        return $tmpStr === $signature;
    }

    /**
     * HTTP GET请求
     *
     * @param string $url 请求URL
     * @param array $params 请求参数
     * @return string
     */
    private function httpGet($url, $params = [])
    {
        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        $response = curl_exec($ch);
        curl_close($ch);

        return $response;
    }

    /**
     * HTTP POST请求
     *
     * @param string $url 请求URL
     * @param string $data POST数据
     * @return string
     */
    private function httpPost($url, $data)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Content-Length: ' . strlen($data)
        ]);
        
        $response = curl_exec($ch);
        curl_close($ch);

        return $response;
    }
}
