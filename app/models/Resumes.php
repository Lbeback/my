<?php

/**
 * 简历模型
 * 
 * @author AI
 * @description 招聘平台个人简历管理模型，支持简历上传和管理功能
 */

class Resumes extends Base
{
    /**
     * 简历ID
     * @var int
     */
    public $id;

    /**
     * 用户ID
     * @var int
     */
    public $user_id;

    /**
     * 简历标题
     * @var string
     */
    public $title;

    /**
     * 简历文件路径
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
     * 简历状态 1:启用 0:禁用
     * @var int
     */
    public $status;

    /**
     * 是否为默认简历 1:是 0:否
     * @var int
     */
    public $is_default;

    /**
     * 下载次数
     * @var int
     */
    public $download_count;

    /**
     * 查看次数
     * @var int
     */
    public $view_count;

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
        
        $this->setSource('rp_resumes');
        
        // 关联用户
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
        
        $validator->add('user_id', new \Phalcon\Validation\Validator\PresenceOf([
            'message' => '用户ID不能为空'
        ]));
        
        $validator->add('title', new \Phalcon\Validation\Validator\PresenceOf([
            'message' => '简历标题不能为空'
        ]));
        
        $validator->add('title', new \Phalcon\Validation\Validator\StringLength([
            'max' => 200,
            'messageMaximum' => '简历标题最多200个字符'
        ]));
        
        $validator->add('file_path', new \Phalcon\Validation\Validator\PresenceOf([
            'message' => '简历文件路径不能为空'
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
        if (!isset($this->status)) {
            $this->status = 1;
        }
        
        if (!isset($this->is_default)) {
            $this->is_default = 0;
        }
        
        if (!isset($this->download_count)) {
            $this->download_count = 0;
        }
        
        if (!isset($this->view_count)) {
            $this->view_count = 0;
        }
    }

    /**
     * 设置为默认简历
     *
     * @return bool
     */
    public function setAsDefault()
    {
        // 先将该用户的其他简历设为非默认
        $this->getDI()->get('db')->execute(
            'UPDATE rp_resumes SET is_default = 0 WHERE user_id = ? AND id != ?',
            [$this->user_id, $this->id]
        );
        
        // 设置当前简历为默认
        $this->is_default = 1;
        return $this->save();
    }

    /**
     * 增加查看次数
     */
    public function incrementViewCount()
    {
        $this->view_count++;
        $this->save();
    }

    /**
     * 增加下载次数
     */
    public function incrementDownloadCount()
    {
        $this->download_count++;
        $this->save();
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
        return '/uploads/resumes/' . basename($this->file_path);
    }
}
