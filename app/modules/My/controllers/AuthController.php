<?php

/**
 * 认证控制器
 * 
 * @author AI
 * @description 招聘平台用户认证API控制器，处理注册、登录、登出等功能
 */

namespace Multiple\My\Controllers;

use BaseController;

class AuthController extends BaseController
{
    /**
     * 用户注册
     */
    public function registerAction()
    {
        if (!$this->request->isPost()) {
            return $this->error('请求方法不正确', 405);
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'user_type' => $this->request->getPost('user_type'),
            'phone' => $this->request->getPost('phone'),
            'real_name' => $this->request->getPost('real_name'),
            'company_name' => $this->request->getPost('company_name'),
        ];

        $authService = $this->getDI()->get('authService');
        $result = $authService->register($data);

        if ($result['success']) {
            return $this->success($result['data'], $result['message']);
        } else {
            return $this->error($result['message'], 400, $result['data']);
        }
    }

    /**
     * 用户登录
     */
    public function loginAction()
    {
        if (!$this->request->isPost()) {
            return $this->error('请求方法不正确', 405);
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'password' => $this->request->getPost('password'),
            'ip' => $this->request->getClientAddress()
        ];

        $authService = $this->getDI()->get('authService');
        $result = $authService->login($data);

        if ($result['success']) {
            return $this->success($result['data'], $result['message']);
        } else {
            return $this->error($result['message'], 401, $result['data']);
        }
    }

    /**
     * 用户登出
     */
    public function logoutAction()
    {
        if (!$this->request->isPost()) {
            return $this->error('请求方法不正确', 405);
        }

        $authService = $this->getDI()->get('authService');
        $result = $authService->logout();

        return $this->success($result['data'], $result['message']);
    }

    /**
     * 获取当前用户信息
     */
    public function profileAction()
    {
        if (!$this->request->isGet()) {
            return $this->error('请求方法不正确', 405);
        }

        if (!$this->isLoggedIn()) {
            return $this->error('用户未登录', 401);
        }

        $authService = $this->getDI()->get('authService');
        $result = $authService->getCurrentUser();

        if ($result['success']) {
            return $this->success($result['data'], $result['message']);
        } else {
            return $this->error($result['message'], 400, $result['data']);
        }
    }
}
