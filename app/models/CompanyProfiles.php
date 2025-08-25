<?php

/**
 * 企业用户资料模型
 * 
 * @author AI
 * @description 招聘平台企业用户详细资料信息，支持企业资质管理
 */

class CompanyProfiles extends Base
{
    /**
     * 资料ID
     * @var int
     */
    public $id;

    /**
     * 用户ID
     * @var int
     */
    public $user_id;

    /**
     * 企业名称
     * @var string
     */
    public $company_name;

    /**
     * 企业类型
     * @var string
     */
    public $company_type;

    /**
     * 统一社会信用代码
     * @var string
     */
    public $credit_code;

    /**
     * 法定代表人
     * @var string
     */
    public $legal_representative;

    /**
     * 注册资本
     * @var string
     */
    public $registered_capital;

    /**
     * 成立日期
     * @var string
     */
    public $established_date;

    /**
     * 企业地址
     * @var string
     */
    public $address;

    /**
     * 联系电话
     * @var string
     */
    public $contact_phone;

    /**
     * 企业网站
     * @var string
     */
    public $website;

    /**
     * 企业规模
     * @var string
     */
    public $company_size;

    /**
     * 所属行业
     * @var string
     */
    public $industry;

    /**
     * 企业简介
     * @var string
     */
    public $description;

    /**
     * 营业执照图片
     * @var string
     */
    public $business_license;

    /**
     * 认证状态 0:未认证 1:认证中 2:已认证 3:认证失败
     * @var int
     */
    public $verification_status;

    /**
     * 认证时间
     * @var string
     */
    public $verified_at;

    /**
     * 认证备注
     * @var string
     */
    public $verification_note;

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
        
        $this->setSource('rp_company_profiles');
        
        // 关联用户
        $this->belongsTo('user_id', 'Users', 'id', [
            'alias' => 'user'
        ]);
        
        // 关联企业资质
        $this->hasMany('id', 'CompanyQualifications', 'company_id', [
            'alias' => 'qualifications'
        ]);
    }

    /**
     * 验证数据
     */
    public function validation()
    {
        $validator = new \Phalcon\Validation();
        
        $validator->add('user_id', new \Phalcon\Validation\Validator\PresenceOf([
            'message' => '用户ID不能为空'
        ]));
        
        $validator->add('company_name', new \Phalcon\Validation\Validator\PresenceOf([
            'message' => '企业名称不能为空'
        ]));
        
        $validator->add('company_name', new \Phalcon\Validation\Validator\StringLength([
            'max' => 200,
            'messageMaximum' => '企业名称最多200个字符'
        ]));
        
        $validator->add('verification_status', new \Phalcon\Validation\Validator\InclusionIn([
            'domain' => [0, 1, 2, 3],
            'message' => '认证状态值无效'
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
        
        // 设置默认认证状态
        if (!isset($this->verification_status)) {
            $this->verification_status = 0;
        }
    }

    /**
     * 获取认证状态文本
     *
     * @return string
     */
    public function getVerificationStatusText()
    {
        $statusMap = [
            0 => '未认证',
            1 => '认证中',
            2 => '已认证',
            3 => '认证失败'
        ];
        
        return $statusMap[$this->verification_status] ?? '未知';
    }

    /**
     * 是否已认证
     *
     * @return bool
     */
    public function isVerified()
    {
        return $this->verification_status == 2;
    }

    /**
     * 是否认证中
     *
     * @return bool
     */
    public function isVerifying()
    {
        return $this->verification_status == 1;
    }

    /**
     * 设置认证状态
     *
     * @param int $status 认证状态
     * @param string $note 备注
     * @return bool
     */
    public function setVerificationStatus($status, $note = '')
    {
        $this->verification_status = $status;
        $this->verification_note = $note;
        
        if ($status == 2) { // 认证通过
            $this->verified_at = date('Y-m-d H:i:s');
        }
        
        return $this->save();
    }
}
