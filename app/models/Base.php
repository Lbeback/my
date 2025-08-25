<?php

/**
 * 招聘平台基础模型
 * 
 * @author AI
 * @description 提供通用模型功能，包括数据验证、时间戳等
 */

use Phalcon\Mvc\Model;
use Phalcon\Mvc\Model\Behavior\Timestampable;

class Base extends Model
{
    /**
     * 初始化模型
     */
    public function initialize()
    {
        // 添加时间戳行为
        $this->addBehavior(new Timestampable([
            'beforeCreate' => [
                'field' => ['created_at', 'updated_at'],
                'format' => 'Y-m-d H:i:s'
            ],
            'beforeUpdate' => [
                'field' => 'updated_at',
                'format' => 'Y-m-d H:i:s'
            ]
        ]));
    }

    /**
     * 获取表前缀
     *
     * @return string
     */
    public function getSource()
    {
        return 'rp_' . strtolower(str_replace('\\', '_', get_class($this)));
    }

    /**
     * 验证数据
     *
     * @return bool
     */
    public function validation()
    {
        return true;
    }

    /**
     * 创建前的钩子
     */
    public function beforeCreate()
    {
        if (property_exists($this, 'status') && !$this->status) {
            $this->status = 1; // 默认状态为启用
        }
    }

    /**
     * 软删除
     *
     * @return bool
     */
    public function softDelete()
    {
        if (property_exists($this, 'deleted_at')) {
            $this->deleted_at = date('Y-m-d H:i:s');
            return $this->save();
        }
        
        return $this->delete();
    }

    /**
     * 获取未删除的记录
     *
     * @param array $parameters
     * @return \Phalcon\Mvc\Model\ResultsetInterface
     */
    public static function findActive($parameters = null)
    {
        if (property_exists(get_called_class(), 'deleted_at')) {
            $conditions = 'deleted_at IS NULL';
            
            if (is_array($parameters)) {
                if (isset($parameters['conditions'])) {
                    $parameters['conditions'] = $conditions . ' AND (' . $parameters['conditions'] . ')';
                } else {
                    $parameters['conditions'] = $conditions;
                }
            } else {
                $parameters = ['conditions' => $conditions];
            }
        }
        
        return static::find($parameters);
    }

    /**
     * 查找第一个未删除的记录
     *
     * @param array $parameters
     * @return Model|null
     */
    public static function findFirstActive($parameters = null)
    {
        if (property_exists(get_called_class(), 'deleted_at')) {
            $conditions = 'deleted_at IS NULL';
            
            if (is_array($parameters)) {
                if (isset($parameters['conditions'])) {
                    $parameters['conditions'] = $conditions . ' AND (' . $parameters['conditions'] . ')';
                } else {
                    $parameters['conditions'] = $conditions;
                }
            } else {
                $parameters = ['conditions' => $conditions];
            }
        }
        
        return static::findFirst($parameters);
    }

    /**
     * 转换为数组（排除敏感字段）
     *
     * @param array $excludeFields 要排除的字段
     * @return array
     */
    public function toArraySafe($excludeFields = ['password', 'salt'])
    {
        $data = $this->toArray();
        
        foreach ($excludeFields as $field) {
            if (isset($data[$field])) {
                unset($data[$field]);
            }
        }
        
        return $data;
    }
}
