<?php

/**
 * 微信小程序用户模型
 * 
 * @author AI
 * @description 招聘平台微信小程序用户绑定模型，管理微信用户信息和系统用户绑定关系
 */

class WechatUsers extends Base
{
    /**
     * 记录ID
     * @var int
     */
    public $id;

    /**
     * 绑定的系统用户ID
     * @var int
     */
    public $user_id;

    /**
     * 微信小程序openid
     * @var string
     */
    public $openid;

    /**
     * 微信unionid
     * @var string
     */
    public $unionid;

    /**
     * 会话密钥
     * @var string
     */
    public $session_key;

    /**
     * 微信昵称
     * @var string
     */
    public $nickname;

    /**
     * 微信头像
     * @var string
     */
    public $avatar_url;

    /**
     * 性别 0:未知 1:男 2:女
     * @var int
     */
    public $gender;

    /**
     * 国家
     * @var string
     */
    public $country;

    /**
     * 省份
     * @var string
     */
    public $province;

    /**
     * 城市
     * @var string
     */
    public $city;

    /**
     * 语言
     * @var string
     */
    public $language;

    /**
     * 手机号
     * @var string
     */
    public $phone;

    /**
     * 是否已绑定系统账户 1:已绑定 0:未绑定
     * @var int
     */
    public $is_bound;

    /**
     * 最后登录时间
     * @var string
     */
    public $last_login_at;

    /**
     * 订阅消息设置(JSON)
     * @var string
     */
    public $subscribe_messages;

    /**
     * 创建时间
     * @var string
     */
    public $created_at;

    /**
     * 更新时间
     * @var string
     */
    public $updated_at;

    /**
     * 删除时间
     * @var string
     */
    public $deleted_at;

    /**
     * 初始化模型
     */
    public function initialize()
    {
        parent::initialize();
        
        $this->setSource('rp_wechat_users');
        
        // 关联系统用户
        $this->belongsTo('user_id', 'Users', 'id', [
            'alias' => 'user'
        ]);
    }

    /**
     * 验证数据
     */
    public function validation()
    {
        $validator = new \Phalcon\Validation();
        
        $validator->add('openid', new \Phalcon\Validation\Validator\PresenceOf([
            'message' => 'openid不能为空'
        ]));
        
        $validator->add('openid', new \Phalcon\Validation\Validator\StringLength([
            'max' => 100,
            'messageMaximum' => 'openid最多100个字符'
        ]));
        
        $validator->add('gender', new \Phalcon\Validation\Validator\InclusionIn([
            'domain' => [0, 1, 2],
            'message' => '性别值无效'
        ]));

        $messages = $validator->validate($this->toArray());
        
        if (count($messages)) {
            foreach ($messages as $message) {
                $this->appendMessage(new \Phalcon\Mvc\Model\Message($message->getMessage(), $message->getField()));
            }
            return false;
        }
        
        return true;
    }

    /**
     * 创建前的钩子
     */
    public function beforeCreate()
    {
        parent::beforeCreate();
        
        // 设置默认值
        if (!isset($this->is_bound)) {
            $this->is_bound = 0;
        }
        
        if (!isset($this->language)) {
            $this->language = 'zh_CN';
        }
        
        if (!isset($this->gender)) {
            $this->gender = 0;
        }
    }

    /**
     * 是否已绑定系统用户
     *
     * @return bool
     */
    public function isBound()
    {
        return $this->is_bound == 1 && $this->user_id > 0;
    }

    /**
     * 绑定系统用户
     *
     * @param int $userId 系统用户ID
     * @return bool
     */
    public function bindUser($userId)
    {
        $this->user_id = $userId;
        $this->is_bound = 1;
        return $this->save();
    }

    /**
     * 解绑系统用户
     *
     * @return bool
     */
    public function unbindUser()
    {
        $this->user_id = null;
        $this->is_bound = 0;
        return $this->save();
    }

    /**
     * 更新最后登录时间
     */
    public function updateLastLogin()
    {
        $this->last_login_at = date('Y-m-d H:i:s');
        $this->save();
    }

    /**
     * 获取订阅消息设置
     *
     * @return array
     */
    public function getSubscribeMessagesArray()
    {
        return $this->subscribe_messages ? json_decode($this->subscribe_messages, true) : [];
    }

    /**
     * 设置订阅消息
     *
     * @param array $messages 订阅消息设置
     */
    public function setSubscribeMessagesArray($messages)
    {
        $this->subscribe_messages = json_encode($messages, JSON_UNESCAPED_UNICODE);
    }

    /**
     * 获取性别文本
     *
     * @return string
     */
    public function getGenderText()
    {
        $genderMap = [
            0 => '未知',
            1 => '男',
            2 => '女'
        ];
        
        return $genderMap[$this->gender] ?? '未知';
    }

    /**
     * 根据openid查找用户
     *
     * @param string $openid 微信openid
     * @return WechatUsers|null
     */
    public static function findByOpenid($openid)
    {
        return static::findFirstActive([
            'conditions' => 'openid = :openid:',
            'bind' => ['openid' => $openid]
        ]);
    }

    /**
     * 根据unionid查找用户
     *
     * @param string $unionid 微信unionid
     * @return WechatUsers|null
     */
    public static function findByUnionid($unionid)
    {
        if (empty($unionid)) {
            return null;
        }
        
        return static::findFirstActive([
            'conditions' => 'unionid = :unionid:',
            'bind' => ['unionid' => $unionid]
        ]);
    }

    /**
     * 根据系统用户ID查找微信用户
     *
     * @param int $userId 系统用户ID
     * @return WechatUsers|null
     */
    public static function findByUserId($userId)
    {
        return static::findFirstActive([
            'conditions' => 'user_id = :user_id: AND is_bound = 1',
            'bind' => ['user_id' => $userId]
        ]);
    }
}
