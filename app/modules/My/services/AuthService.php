<?php

/**
 * 认证服务类
 * 
 * @author AI
 * @description 招聘平台用户认证服务，支持个人用户和企业用户的注册登录功能
 */

namespace Multiple\My\Services;

use BaseService;
use Users;
use UserProfiles;
use CompanyProfiles;

class AuthService extends BaseService
{
    /**
     * 用户注册
     *
     * @param array $data 注册数据
     * @return array
     */
    public function register($data)
    {
        // 验证注册数据
        $validation = $this->validate($data, [
            'username' => ['required' => true, 'min_length' => 3, 'max_length' => 50],
            'email' => ['required' => true, 'email' => true],
            'password' => ['required' => true, 'min_length' => 6],
            'user_type' => ['required' => true],
        ]);

        if ($validation !== true) {
            return $this->error('注册信息验证失败', $validation);
        }

        // 检查用户名是否已存在
        $existingUser = Users::findFirst([
            'conditions' => 'username = :username: OR email = :email:',
            'bind' => [
                'username' => $data['username'],
                'email' => $data['email']
            ]
        ]);

        if ($existingUser) {
            return $this->error('用户名或邮箱已存在');
        }

        // 开始数据库事务
        $this->db->begin();

        try {
            // 创建用户
            $user = new Users();
            $user->username = $data['username'];
            $user->email = $data['email'];
            $user->password = $data['password'];
            $user->user_type = (int)$data['user_type'];
            $user->phone = $data['phone'] ?? null;

            if (!$user->save()) {
                throw new \Exception('用户创建失败');
            }

            // 根据用户类型创建对应的资料
            if ($user->user_type == 1) {
                // 个人用户
                $profile = new UserProfiles();
                $profile->user_id = $user->id;
                $profile->real_name = $data['real_name'] ?? '';
                
                if (!$profile->save()) {
                    throw new \Exception('个人资料创建失败');
                }
            } else {
                // 企业用户
                $profile = new CompanyProfiles();
                $profile->user_id = $user->id;
                $profile->company_name = $data['company_name'] ?? '';
                
                if (!$profile->save()) {
                    throw new \Exception('企业资料创建失败');
                }
            }

            $this->db->commit();
            
            $this->log('用户注册成功', 'info', ['user_id' => $user->id, 'username' => $user->username]);
            
            return $this->success([
                'user' => $user->toArraySafe(),
                'profile' => $profile->toArray()
            ], '注册成功');

        } catch (\Exception $e) {
            $this->db->rollback();
            $this->log('用户注册失败: ' . $e->getMessage(), 'error', $data);
            return $this->error('注册失败: ' . $e->getMessage());
        }
    }

    /**
     * 用户登录
     *
     * @param array $data 登录数据
     * @return array
     */
    public function login($data)
    {
        // 验证登录数据
        $validation = $this->validate($data, [
            'username' => ['required' => true],
            'password' => ['required' => true],
        ]);

        if ($validation !== true) {
            return $this->error('登录信息验证失败', $validation);
        }

        // 查找用户
        $user = Users::findFirstActive([
            'conditions' => '(username = :username: OR email = :username:) AND status = 1',
            'bind' => ['username' => $data['username']]
        ]);

        if (!$user) {
            $this->log('登录失败：用户不存在', 'warning', ['username' => $data['username']]);
            return $this->error('用户名或密码错误');
        }

        // 验证密码
        if (!$user->verifyPassword($data['password'])) {
            $this->log('登录失败：密码错误', 'warning', ['user_id' => $user->id]);
            return $this->error('用户名或密码错误');
        }

        // 更新最后登录信息
        $user->updateLastLogin($data['ip'] ?? null);

        // 获取用户资料
        $profile = null;
        if ($user->isPersonal()) {
            $profile = $user->profile;
        } else {
            $profile = $user->company;
        }

        // 创建会话
        $this->session->set('user_id', $user->id);
        $this->session->set('username', $user->username);
        $this->session->set('user_type', $user->user_type);

        $this->log('用户登录成功', 'info', ['user_id' => $user->id, 'username' => $user->username]);

        return $this->success([
            'user' => $user->toArraySafe(),
            'profile' => $profile ? $profile->toArray() : null,
            'token' => $this->generateToken($user)
        ], '登录成功');
    }

    /**
     * 用户登出
     *
     * @return array
     */
    public function logout()
    {
        $userId = $this->session->get('user_id');
        
        $this->session->destroy();
        
        if ($userId) {
            $this->log('用户登出', 'info', ['user_id' => $userId]);
        }

        return $this->success(null, '登出成功');
    }

    /**
     * 获取当前用户信息
     *
     * @return array
     */
    public function getCurrentUser()
    {
        $userId = $this->session->get('user_id');
        
        if (!$userId) {
            return $this->error('用户未登录');
        }

        $user = Users::findFirstActive($userId);
        if (!$user) {
            return $this->error('用户不存在');
        }

        // 获取用户资料
        $profile = null;
        if ($user->isPersonal()) {
            $profile = $user->profile;
        } else {
            $profile = $user->company;
        }

        return $this->success([
            'user' => $user->toArraySafe(),
            'profile' => $profile ? $profile->toArray() : null
        ]);
    }

    /**
     * 生成访问令牌
     *
     * @param Users $user 用户对象
     * @return string
     */
    private function generateToken($user)
    {
        $payload = [
            'user_id' => $user->id,
            'username' => $user->username,
            'user_type' => $user->user_type,
            'exp' => time() + (24 * 60 * 60) // 24小时过期
        ];

        return base64_encode(json_encode($payload));
    }
}
