<?php

/**
 * 招聘平台基础控制器
 * 
 * @author AI
 * @description 提供通用控制器功能，包括用户认证、响应格式化等
 */

use Phalcon\Mvc\Controller;
use Phalcon\Http\Response;

class BaseController extends Controller
{
    /**
     * 初始化控制器
     */
    public function initialize()
    {
        $this->response->setContentType('application/json', 'UTF-8');
    }

    /**
     * 返回成功响应
     *
     * @param mixed $data 响应数据
     * @param string $message 响应消息
     * @param int $code 响应代码
     * @return Response
     */
    protected function success($data = null, $message = 'success', $code = 200)
    {
        return $this->response->setJsonContent([
            'code' => $code,
            'message' => $this->translate($message),
            'data' => $data,
            'timestamp' => time()
        ]);
    }

    /**
     * 返回错误响应
     *
     * @param string $message 错误消息
     * @param int $code 错误代码
     * @param mixed $data 错误数据
     * @return Response
     */
    protected function error($message = 'error', $code = 400, $data = null)
    {
        return $this->response->setJsonContent([
            'code' => $code,
            'message' => $this->translate($message),
            'data' => $data,
            'timestamp' => time()
        ]);
    }

    /**
     * 获取当前用户信息
     *
     * @return array|null
     */
    protected function getCurrentUser()
    {
        $userId = $this->session->get('user_id');
        if (!$userId) {
            return null;
        }

        $user = Users::findFirst($userId);
        return $user ? $user->toArray() : null;
    }

    /**
     * 检查用户是否已登录
     *
     * @return bool
     */
    protected function isLoggedIn()
    {
        return $this->session->has('user_id');
    }

    /**
     * 检查用户权限
     *
     * @param string $permission 权限名称
     * @return bool
     */
    protected function hasPermission($permission)
    {
        $user = $this->getCurrentUser();
        if (!$user) {
            return false;
        }

        // 这里可以根据用户角色和权限表进行权限检查
        return true;
    }

    /**
     * 验证请求参数
     *
     * @param array $rules 验证规则
     * @return array|bool 验证结果
     */
    protected function validate($rules)
    {
        $validation = new \Phalcon\Validation();
        
        foreach ($rules as $field => $rule) {
            if (isset($rule['required']) && $rule['required']) {
                $validation->add($field, new \Phalcon\Validation\Validator\PresenceOf([
                    'message' => $this->translate('field_required', ['field' => $field])
                ]));
            }
            
            if (isset($rule['email']) && $rule['email']) {
                $validation->add($field, new \Phalcon\Validation\Validator\Email([
                    'message' => $this->translate('invalid_email')
                ]));
            }
            
            if (isset($rule['min_length'])) {
                $validation->add($field, new \Phalcon\Validation\Validator\StringLength([
                    'min' => $rule['min_length'],
                    'messageMinimum' => $this->translate('min_length_error', ['min' => $rule['min_length']])
                ]));
            }
        }

        $messages = $validation->validate($this->request->getPost());
        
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
     * 翻译文本
     *
     * @param string $key 翻译键
     * @param array $params 参数
     * @return string
     */
    protected function translate($key, $params = [])
    {
        // 这里应该根据当前语言环境返回对应的翻译
        // 暂时返回原始键值
        $translations = [
            'success' => '操作成功',
            'error' => '操作失败',
            'field_required' => '字段 :field 是必填的',
            'invalid_email' => '邮箱格式不正确',
            'min_length_error' => '最少需要 :min 个字符',
            'user_not_found' => '用户不存在',
            'invalid_credentials' => '用户名或密码错误',
            'login_success' => '登录成功',
            'logout_success' => '退出成功',
            'register_success' => '注册成功',
            'upload_success' => '上传成功',
            'delete_success' => '删除成功',
            'update_success' => '更新成功',
        ];

        $text = isset($translations[$key]) ? $translations[$key] : $key;
        
        foreach ($params as $param => $value) {
            $text = str_replace(':' . $param, $value, $text);
        }

        return $text;
    }

    /**
     * 记录日志
     *
     * @param string $message 日志消息
     * @param string $level 日志级别
     */
    protected function log($message, $level = 'info')
    {
        $this->logger->log($level, $message);
    }
}
