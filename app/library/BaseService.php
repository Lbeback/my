<?php

/**
 * 招聘平台基础服务类
 * 
 * @author AI
 * @description 提供通用业务逻辑处理，遵循服务层设计模式
 */

use Phalcon\Di\Injectable;

class BaseService extends Injectable
{
    /**
     * 成功响应
     *
     * @param mixed $data 响应数据
     * @param string $message 响应消息
     * @return array
     */
    protected function success($data = null, $message = 'success')
    {
        return [
            'success' => true,
            'message' => $message,
            'data' => $data
        ];
    }

    /**
     * 错误响应
     *
     * @param string $message 错误消息
     * @param mixed $data 错误数据
     * @return array
     */
    protected function error($message = 'error', $data = null)
    {
        return [
            'success' => false,
            'message' => $message,
            'data' => $data
        ];
    }

    /**
     * 验证数据
     *
     * @param array $data 要验证的数据
     * @param array $rules 验证规则
     * @return array|bool
     */
    protected function validate($data, $rules)
    {
        $validation = new \Phalcon\Validation();
        
        foreach ($rules as $field => $rule) {
            if (isset($rule['required']) && $rule['required']) {
                $validation->add($field, new \Phalcon\Validation\Validator\PresenceOf([
                    'message' => "字段 {$field} 是必填的"
                ]));
            }
            
            if (isset($rule['email']) && $rule['email']) {
                $validation->add($field, new \Phalcon\Validation\Validator\Email([
                    'message' => '邮箱格式不正确'
                ]));
            }
            
            if (isset($rule['min_length'])) {
                $validation->add($field, new \Phalcon\Validation\Validator\StringLength([
                    'min' => $rule['min_length'],
                    'messageMinimum' => "最少需要 {$rule['min_length']} 个字符"
                ]));
            }
            
            if (isset($rule['max_length'])) {
                $validation->add($field, new \Phalcon\Validation\Validator\StringLength([
                    'max' => $rule['max_length'],
                    'messageMaximum' => "最多允许 {$rule['max_length']} 个字符"
                ]));
            }
        }

        $messages = $validation->validate($data);
        
        if (count($messages)) {
            $errors = [];
            foreach ($messages as $message) {
                $errors[] = $message->getMessage();
            }
            return $errors;
        }

        return true;
    }

    /**
     * 记录日志
     *
     * @param string $message 日志消息
     * @param string $level 日志级别
     * @param array $context 上下文信息
     */
    protected function log($message, $level = 'info', $context = [])
    {
        $logMessage = $message;
        if (!empty($context)) {
            $logMessage .= ' Context: ' . json_encode($context, JSON_UNESCAPED_UNICODE);
        }
        
        $this->logger->log($level, $logMessage);
    }

    /**
     * 生成唯一ID
     *
     * @return string
     */
    protected function generateUniqueId()
    {
        return uniqid() . mt_rand(1000, 9999);
    }

    /**
     * 处理文件上传
     *
     * @param \Phalcon\Http\Request\File $file 上传文件
     * @param string $uploadPath 上传路径
     * @param array $allowedTypes 允许的文件类型
     * @param int $maxSize 最大文件大小（字节）
     * @return array
     */
    protected function handleFileUpload($file, $uploadPath, $allowedTypes = [], $maxSize = 10485760)
    {
        if (!$file->isUploadedFile()) {
            return $this->error('无效的上传文件');
        }

        // 检查文件大小
        if ($file->getSize() > $maxSize) {
            return $this->error('文件大小超过限制');
        }

        // 检查文件类型
        $extension = strtolower(pathinfo($file->getName(), PATHINFO_EXTENSION));
        if (!empty($allowedTypes) && !in_array($extension, $allowedTypes)) {
            return $this->error('不支持的文件类型');
        }

        // 生成唯一文件名
        $fileName = $this->generateUniqueId() . '.' . $extension;
        $filePath = $uploadPath . $fileName;

        // 确保上传目录存在
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        // 移动文件
        if ($file->moveTo($filePath)) {
            return $this->success([
                'filename' => $fileName,
                'filepath' => $filePath,
                'original_name' => $file->getName(),
                'size' => $file->getSize(),
                'extension' => $extension
            ], '文件上传成功');
        }

        return $this->error('文件上传失败');
    }

    /**
     * 分页处理
     *
     * @param \Phalcon\Mvc\Model\Query\Builder $builder 查询构建器
     * @param int $page 页码
     * @param int $limit 每页数量
     * @return array
     */
    protected function paginate($builder, $page = 1, $limit = 20)
    {
        $page = max(1, (int)$page);
        $limit = min(100, max(1, (int)$limit));
        $offset = ($page - 1) * $limit;

        // 获取总数
        $totalBuilder = clone $builder;
        $total = $totalBuilder->getQuery()->execute()->count();

        // 获取数据
        $data = $builder->limit($limit, $offset)->getQuery()->execute()->toArray();

        return [
            'data' => $data,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $limit,
                'total' => $total,
                'total_pages' => ceil($total / $limit),
                'has_more' => $page * $limit < $total
            ]
        ];
    }
}
