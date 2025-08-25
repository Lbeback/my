<?php

/**
 * 个人用户资料模型
 * 
 * @author AI
 * @description 招聘平台个人用户详细资料信息
 */

class UserProfiles extends Base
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
     * 真实姓名
     * @var string
     */
    public $real_name;

    /**
     * 性别 1:男 2:女 0:未知
     * @var int
     */
    public $gender;

    /**
     * 生日
     * @var string
     */
    public $birthday;

    /**
     * 身份证号
     * @var string
     */
    public $id_card;

    /**
     * 地址
     * @var string
     */
    public $address;

    /**
     * 教育程度
     * @var string
     */
    public $education;

    /**
     * 工作经验（年）
     * @var int
     */
    public $work_experience;

    /**
     * 期望职位
     * @var string
     */
    public $expected_position;

    /**
     * 期望薪资
     * @var string
     */
    public $expected_salary;

    /**
     * 技能标签（JSON格式）
     * @var string
     */
    public $skills;

    /**
     * 个人简介
     * @var string
     */
    public $bio;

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
        
        $this->setSource('rp_user_profiles');
        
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
        
        $validator->add('real_name', new \Phalcon\Validation\Validator\StringLength([
            'max' => 50,
            'messageMaximum' => '姓名最多50个字符'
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
     * 获取技能数组
     *
     * @return array
     */
    public function getSkillsArray()
    {
        return $this->skills ? json_decode($this->skills, true) : [];
    }

    /**
     * 设置技能数组
     *
     * @param array $skills 技能数组
     */
    public function setSkillsArray($skills)
    {
        $this->skills = json_encode($skills, JSON_UNESCAPED_UNICODE);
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
     * 计算年龄
     *
     * @return int|null
     */
    public function getAge()
    {
        if (!$this->birthday) {
            return null;
        }
        
        $birthDate = new DateTime($this->birthday);
        $today = new DateTime();
        $age = $today->diff($birthDate)->y;
        
        return $age;
    }
}
