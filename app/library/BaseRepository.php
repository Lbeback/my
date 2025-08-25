<?php

/**
 * 招聘平台基础仓储类
 * 
 * @author AI
 * @description 提供通用数据访问层功能，遵循仓储模式设计
 */

use Phalcon\Di\Injectable;
use Phalcon\Mvc\Model\Query\Builder;

class BaseRepository extends Injectable
{
    /**
     * 模型类名
     * @var string
     */
    protected $modelClass;

    /**
     * 构造函数
     *
     * @param string $modelClass 模型类名
     */
    public function __construct($modelClass = null)
    {
        if ($modelClass) {
            $this->modelClass = $modelClass;
        }
    }

    /**
     * 查找所有记录
     *
     * @param array $parameters 查询参数
     * @return \Phalcon\Mvc\Model\ResultsetInterface
     */
    public function findAll($parameters = null)
    {
        $modelClass = $this->modelClass;
        return $modelClass::findActive($parameters);
    }

    /**
     * 根据ID查找记录
     *
     * @param int $id 记录ID
     * @return \Phalcon\Mvc\ModelInterface|null
     */
    public function findById($id)
    {
        $modelClass = $this->modelClass;
        return $modelClass::findFirstActive([
            'conditions' => 'id = :id:',
            'bind' => ['id' => $id]
        ]);
    }

    /**
     * 创建记录
     *
     * @param array $data 数据
     * @return array
     */
    public function create($data)
    {
        $modelClass = $this->modelClass;
        $model = new $modelClass();

        foreach ($data as $key => $value) {
            if (property_exists($model, $key)) {
                $model->$key = $value;
            }
        }

        if ($model->save()) {
            return [
                'success' => true,
                'data' => $model->toArray(),
                'message' => '创建成功'
            ];
        }

        return [
            'success' => false,
            'errors' => $model->getMessages(),
            'message' => '创建失败'
        ];
    }

    /**
     * 更新记录
     *
     * @param int $id 记录ID
     * @param array $data 更新数据
     * @return array
     */
    public function update($id, $data)
    {
        $model = $this->findById($id);
        if (!$model) {
            return [
                'success' => false,
                'message' => '记录不存在'
            ];
        }

        foreach ($data as $key => $value) {
            if (property_exists($model, $key)) {
                $model->$key = $value;
            }
        }

        if ($model->save()) {
            return [
                'success' => true,
                'data' => $model->toArray(),
                'message' => '更新成功'
            ];
        }

        return [
            'success' => false,
            'errors' => $model->getMessages(),
            'message' => '更新失败'
        ];
    }

    /**
     * 删除记录
     *
     * @param int $id 记录ID
     * @return array
     */
    public function delete($id)
    {
        $model = $this->findById($id);
        if (!$model) {
            return [
                'success' => false,
                'message' => '记录不存在'
            ];
        }

        if ($model->softDelete()) {
            return [
                'success' => true,
                'message' => '删除成功'
            ];
        }

        return [
            'success' => false,
            'errors' => $model->getMessages(),
            'message' => '删除失败'
        ];
    }

    /**
     * 分页查询
     *
     * @param int $page 页码
     * @param int $limit 每页数量
     * @param array $conditions 查询条件
     * @param array $order 排序
     * @return array
     */
    public function paginate($page = 1, $limit = 20, $conditions = [], $order = [])
    {
        $page = max(1, (int)$page);
        $limit = min(100, max(1, (int)$limit));
        $offset = ($page - 1) * $limit;

        $builder = new Builder();
        $builder->from($this->modelClass);

        // 添加软删除条件
        $modelClass = $this->modelClass;
        $model = new $modelClass();
        if (property_exists($model, 'deleted_at')) {
            $builder->andWhere('deleted_at IS NULL');
        }

        // 添加查询条件
        foreach ($conditions as $condition => $value) {
            if (is_array($value)) {
                $builder->inWhere($condition, $value);
            } else {
                $builder->andWhere("{$condition} = :{$condition}:", [$condition => $value]);
            }
        }

        // 添加排序
        if (!empty($order)) {
            $orderBy = [];
            foreach ($order as $field => $direction) {
                $orderBy[] = "{$field} {$direction}";
            }
            $builder->orderBy(implode(', ', $orderBy));
        } else {
            $builder->orderBy('id DESC');
        }

        // 获取总数
        $totalBuilder = clone $builder;
        $total = $totalBuilder->getQuery()->execute()->count();

        // 获取数据
        $data = $builder->limit($limit, $offset)->getQuery()->execute();

        return [
            'data' => $data->toArray(),
            'pagination' => [
                'current_page' => $page,
                'per_page' => $limit,
                'total' => $total,
                'total_pages' => ceil($total / $limit),
                'has_more' => $page * $limit < $total
            ]
        ];
    }

    /**
     * 批量查询
     *
     * @param array $ids ID数组
     * @return \Phalcon\Mvc\Model\ResultsetInterface
     */
    public function findByIds($ids)
    {
        if (empty($ids)) {
            return [];
        }

        $modelClass = $this->modelClass;
        return $modelClass::findActive([
            'conditions' => 'id IN ({ids:array})',
            'bind' => ['ids' => $ids]
        ]);
    }

    /**
     * 根据条件查找单条记录
     *
     * @param array $conditions 查询条件
     * @return \Phalcon\Mvc\ModelInterface|null
     */
    public function findFirst($conditions)
    {
        $modelClass = $this->modelClass;
        return $modelClass::findFirstActive($conditions);
    }

    /**
     * 统计记录数
     *
     * @param array $conditions 查询条件
     * @return int
     */
    public function count($conditions = [])
    {
        $builder = new Builder();
        $builder->from($this->modelClass);

        // 添加软删除条件
        $modelClass = $this->modelClass;
        $model = new $modelClass();
        if (property_exists($model, 'deleted_at')) {
            $builder->andWhere('deleted_at IS NULL');
        }

        // 添加查询条件
        foreach ($conditions as $condition => $value) {
            if (is_array($value)) {
                $builder->inWhere($condition, $value);
            } else {
                $builder->andWhere("{$condition} = :{$condition}:", [$condition => $value]);
            }
        }

        return $builder->getQuery()->execute()->count();
    }
}
