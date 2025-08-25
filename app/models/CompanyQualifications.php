<?php

/**
 * 企业资质模型
 * 
 * @author AI
 * @description 招聘平台企业资质管理模型，支持企业资质文件上传和管理
 */

class CompanyQualifications extends Base
{
    /**
     * 资质ID
     * @var int
     */
    public $id;

    /**
     * 企业资料ID
     * @var int
     */
    public $company_id;

    /**
     * 资质名称
     * @var string
     */
    public $name;

    /**
     * 资质类型
     * @var string
     */
    public $type;

    /**
     * 资质编号
     * @var string
     */
    public $certificate_number;

    /**
     * 颁发机构
     * @var string
     */
    public $issuing_authority;

    /**
     * 颁发日期
     * @var string
     */
    public $issued_date;

    /**
     * 有效期至
     * @var string
     */
    public $expiry_date;

    /**
     * 资质文件路径
     * @var string
     */
    public $file_path;

    /**
     * 原始文件名
     * @var string
     */
    public $original_filename;

    /**
     * 文件大小（字节）
     * @var int
     */
    public $file_size;

    /**
     * 文件类型
     * @var string
     */
    public $file_type;

    /**
     * 审核状态 0:待审核 1:审核中 2:审核通过 3:审核拒绝
     * @var int
     */
    public $audit_status;

    /**
     * 审核时间
     * @var string
     */
    public $audited_at;

    /**
     * 审核备注
     * @var string
     */
    public $audit_note;

    /**
     * 状态 1:启用 0:禁用
     * @var int
     */
    public $status;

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
        
        $this->setSource('rp_company_qualifications');
        
        // 关联企业资料
        $this->belongsTo('company_id', 'CompanyProfiles', 'id', [
            'alias' => 'company'
        ]);
    }

    /**
     * 验证数据
     */
    public function validation()
    {
        $validator = new \Phalcon\Validation();
        
        $validator->add('company_id', new \Phalcon\Validation\Validator\PresenceOf([
            'message' => '企业ID不能为空'
        ]));
        
        $validator->add('name', new \Phalcon\Validation\Validator\PresenceOf([
            'message' => '资质名称不能为空'
        ]));
        
        $validator->add('name', new \Phalcon\Validation\Validator\StringLength([
            'max' => 200,
            'messageMaximum' => '资质名称最多200个字符'
        ]));
        
        $validator->add('audit_status', new \Phalcon\Validation\Validator\InclusionIn([
            'domain' => [0, 1, 2, 3],
            'message' => '审核状态值无效'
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
        if (!isset($this->audit_status)) {
            $this->audit_status = 0;
        }
        
        if (!isset($this->status)) {
            $this->status = 1;
        }
    }

    /**
     * 获取审核状态文本
     *
     * @return string
     */
    public function getAuditStatusText()
    {
        $statusMap = [
            0 => '待审核',
            1 => '审核中',
            2 => '审核通过',
            3 => '审核拒绝'
        ];
        
        return $statusMap[$this->audit_status] ?? '未知';
    }

    /**
     * 是否已审核通过
     *
     * @return bool
     */
    public function isApproved()
    {
        return $this->audit_status == 2;
    }

    /**
     * 是否审核中
     *
     * @return bool
     */
    public function isPending()
    {
        return $this->audit_status == 1;
    }

    /**
     * 是否已过期
     *
     * @return bool
     */
    public function isExpired()
    {
        if (!$this->expiry_date) {
            return false;
        }
        
        return strtotime($this->expiry_date) < time();
    }

    /**
     * 设置审核状态
     *
     * @param int $status 审核状态
     * @param string $note 审核备注
     * @return bool
     */
    public function setAuditStatus($status, $note = '')
    {
        $this->audit_status = $status;
        $this->audit_note = $note;
        $this->audited_at = date('Y-m-d H:i:s');
        
        return $this->save();
    }

    /**
     * 获取文件大小（格式化）
     *
     * @return string
     */
    public function getFormattedFileSize()
    {
        $bytes = $this->file_size;
        
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' B';
        }
    }

    /**
     * 检查文件是否存在
     *
     * @return bool
     */
    public function fileExists()
    {
        return file_exists($this->file_path);
    }

    /**
     * 获取文件URL
     *
     * @return string
     */
    public function getFileUrl()
    {
        return '/uploads/company_docs/' . basename($this->file_path);
    }
}
