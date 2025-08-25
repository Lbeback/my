<?php

/**
 * 用户模型
 * 
 * @author AI
 * @description 招聘平台用户模型，支持个人用户和企业用户
 */

class Users extends Base
{
    /**
     * 用户ID
     * @var int
     */
    public $id;

    /**
     * 用户名
     * @var string
     */
    public $username;

    /**
     * 邮箱
     * @var string
     */
    public $email;

    /**
     * 密码
     * @var string
     */
    public $password;

    /**
     * 盐值
     * @var string
     */
    public $salt;

    /**
     * 用户类型 1:个人用户 2:企业用户
     * @var int
     */
    public $user_type;

    /**
     * 手机号
     * @var string
     */
    public $phone;

    /**
     * 头像
     * @var string
     */
    public $avatar;

    /**
     * 状态 1:启用 0:禁用
     * @var int
     */
    public $status;

    /**
     * 邮箱验证状态 1:已验证 0:未验证
     * @var int
     */
    public $email_verified;

    /**
     * 手机验证状态 1:已验证 0:未验证
     * @var int
     */
    public $phone_verified;

    /**
     * 最后登录时间
     * @var string
     */
    public $last_login_at;

    /**
     * 最后登录IP
     * @var string
     */
    public $last_login_ip;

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
        
        $this->setSource('rp_users');
        
        // 关联个人资料
        $this->hasOne('id', 'UserProfiles', 'user_id', [
            'alias' => 'profile'
        ]);
        
        // 关联企业资料
        $this->hasOne('id', 'CompanyProfiles', 'user_id', [
            'alias' => 'company'
        ]);
        
        // 关联简历
        $this->hasMany('id', 'Resumes', 'user_id', [
            'alias' => 'resumes'
        ]);
    }

    /**
     * 验证数据
     */
    public function validation()
    {
        $validator = new \Phalcon\Validation();
        
        $validator->add('username', new \Phalcon\Validation\Validator\PresenceOf([
            'message' => '用户名不能为空'
        ]));
        
        $validator->add('username', new \Phalcon\Validation\Validator\StringLength([
            'min' => 3,
            'max' => 50,
            'messageMinimum' => '用户名至少需要3个字符',
            'messageMaximum' => '用户名最多50个字符'
        ]));
        
        $validator->add('email', new \Phalcon\Validation\Validator\PresenceOf([
            'message' => '邮箱不能为空'
        ]));
        
        $validator->add('email', new \Phalcon\Validation\Validator\Email([
            'message' => '邮箱格式不正确'
        ]));
        
        $validator->add('password', new \Phalcon\Validation\Validator\PresenceOf([
            'message' => '密码不能为空'
        ]));
        
        $validator->add('password', new \Phalcon\Validation\Validator\StringLength([
            'min' => 6,
            'messageMinimum' => '密码至少需要6个字符'
        ]));
        
        $validator->add('user_type', new \Phalcon\Validation\Validator\InclusionIn([
            'domain' => [1, 2],
            'message' => '用户类型必须是个人用户或企业用户'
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
        
        // 生成盐值和加密密码
        if ($this->password) {
            $this->salt = $this->generateSalt();
            $this->password = $this->hashPassword($this->password, $this->salt);
        }
        
        // 设置默认值
        $this->status = 1;
        $this->email_verified = 0;
        $this->phone_verified = 0;
    }

    /**
     * 更新前的钩子
     */
    public function beforeUpdate()
    {
        // 如果密码被修改，重新加密
        if ($this->hasChanged('password') && $this->password) {
            $this->salt = $this->generateSalt();
            $this->password = $this->hashPassword($this->password, $this->salt);
        }
    }

    /**
     * 生成盐值
     *
     * @return string
     */
    private function generateSalt()
    {
        return bin2hex(random_bytes(16));
    }

    /**
     * 密码加密
     *
     * @param string $password 原始密码
     * @param string $salt 盐值
     * @return string
     */
    private function hashPassword($password, $salt)
    {
        return hash('sha256', $password . $salt);
    }

    /**
     * 验证密码
     *
     * @param string $password 原始密码
     * @return bool
     */
    public function verifyPassword($password)
    {
        return $this->password === $this->hashPassword($password, $this->salt);
    }

    /**
     * 是否为个人用户
     *
     * @return bool
     */
    public function isPersonal()
    {
        return $this->user_type == 1;
    }

    /**
     * 是否为企业用户
     *
     * @return bool
     */
    public function isCompany()
    {
        return $this->user_type == 2;
    }

    /**
     * 更新最后登录信息
     *
     * @param string $ip IP地址
     */
    public function updateLastLogin($ip = null)
    {
        $this->last_login_at = date('Y-m-d H:i:s');
        $this->last_login_ip = $ip ?: $_SERVER['REMOTE_ADDR'] ?? '';
        $this->save();
    }

    /**
     * 转换为数组（排除敏感字段）
     *
     * @return array
     */
    public function toArraySafe()
    {
        return parent::toArraySafe(['password', 'salt']);
    }
}
