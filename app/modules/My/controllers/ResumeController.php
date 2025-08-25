<?php

/**
 * 简历控制器
 * 
 * @author AI
 * @description 招聘平台简历管理API控制器，处理简历上传、查看、下载等功能
 */

namespace Multiple\My\Controllers;

use BaseController;

class ResumeController extends BaseController
{
    /**
     * 上传简历
     */
    public function uploadAction()
    {
        if (!$this->request->isPost()) {
            return $this->error('请求方法不正确', 405);
        }

        if (!$this->isLoggedIn()) {
            return $this->error('用户未登录', 401);
        }

        $currentUser = $this->getCurrentUser();
        if (!$currentUser || $currentUser['user_type'] != 1) {
            return $this->error('只有个人用户可以上传简历', 403);
        }

        // 检查是否有上传文件
        if (!$this->request->hasFiles()) {
            return $this->error('请选择要上传的简历文件');
        }

        $file = $this->request->getUploadedFiles()[0];
        $data = [
            'user_id' => $currentUser['id'],
            'title' => $this->request->getPost('title', 'string', '我的简历'),
        ];

        $resumeService = $this->getDI()->get('resumeService');
        $result = $resumeService->uploadResume($data, $file);

        if ($result['success']) {
            return $this->success($result['data'], $result['message']);
        } else {
            return $this->error($result['message'], 400, $result['data']);
        }
    }

    /**
     * 获取简历列表
     */
    public function listAction()
    {
        if (!$this->request->isGet()) {
            return $this->error('请求方法不正确', 405);
        }

        if (!$this->isLoggedIn()) {
            return $this->error('用户未登录', 401);
        }

        $currentUser = $this->getCurrentUser();
        if (!$currentUser || $currentUser['user_type'] != 1) {
            return $this->error('只有个人用户可以查看简历', 403);
        }

        $page = $this->request->getQuery('page', 'int', 1);
        $limit = $this->request->getQuery('limit', 'int', 20);

        $resumeService = $this->getDI()->get('resumeService');
        $result = $resumeService->getUserResumes($currentUser['id'], $page, $limit);

        if ($result['success']) {
            return $this->success($result['data'], $result['message']);
        } else {
            return $this->error($result['message'], 400, $result['data']);
        }
    }

    /**
     * 查看简历详情
     */
    public function viewAction()
    {
        if (!$this->request->isGet()) {
            return $this->error('请求方法不正确', 405);
        }

        $resumeId = $this->dispatcher->getParam('id');
        if (!$resumeId) {
            return $this->error('简历ID不能为空');
        }

        $userId = null;
        if ($this->isLoggedIn()) {
            $currentUser = $this->getCurrentUser();
            $userId = $currentUser['id'];
        }

        $resumeService = $this->getDI()->get('resumeService');
        $result = $resumeService->getResumeDetail($resumeId, $userId);

        if ($result['success']) {
            return $this->success($result['data'], $result['message']);
        } else {
            return $this->error($result['message'], 400, $result['data']);
        }
    }

    /**
     * 更新简历信息
     */
    public function updateAction()
    {
        if (!$this->request->isPut()) {
            return $this->error('请求方法不正确', 405);
        }

        if (!$this->isLoggedIn()) {
            return $this->error('用户未登录', 401);
        }

        $resumeId = $this->dispatcher->getParam('id');
        if (!$resumeId) {
            return $this->error('简历ID不能为空');
        }

        $currentUser = $this->getCurrentUser();
        if (!$currentUser || $currentUser['user_type'] != 1) {
            return $this->error('只有个人用户可以更新简历', 403);
        }

        $data = [
            'title' => $this->request->getPut('title'),
        ];

        $resumeService = $this->getDI()->get('resumeService');
        $result = $resumeService->updateResume($resumeId, $data);

        if ($result['success']) {
            return $this->success($result['data'], $result['message']);
        } else {
            return $this->error($result['message'], 400, $result['data']);
        }
    }

    /**
     * 删除简历
     */
    public function deleteAction()
    {
        if (!$this->request->isDelete()) {
            return $this->error('请求方法不正确', 405);
        }

        if (!$this->isLoggedIn()) {
            return $this->error('用户未登录', 401);
        }

        $resumeId = $this->dispatcher->getParam('id');
        if (!$resumeId) {
            return $this->error('简历ID不能为空');
        }

        $currentUser = $this->getCurrentUser();
        if (!$currentUser || $currentUser['user_type'] != 1) {
            return $this->error('只有个人用户可以删除简历', 403);
        }

        $resumeService = $this->getDI()->get('resumeService');
        $result = $resumeService->deleteResume($resumeId, $currentUser['id']);

        if ($result['success']) {
            return $this->success($result['data'], $result['message']);
        } else {
            return $this->error($result['message'], 400, $result['data']);
        }
    }

    /**
     * 设置默认简历
     */
    public function setDefaultAction()
    {
        if (!$this->request->isPost()) {
            return $this->error('请求方法不正确', 405);
        }

        if (!$this->isLoggedIn()) {
            return $this->error('用户未登录', 401);
        }

        $resumeId = $this->dispatcher->getParam('id');
        if (!$resumeId) {
            return $this->error('简历ID不能为空');
        }

        $currentUser = $this->getCurrentUser();
        if (!$currentUser || $currentUser['user_type'] != 1) {
            return $this->error('只有个人用户可以设置默认简历', 403);
        }

        $resumeService = $this->getDI()->get('resumeService');
        $result = $resumeService->setDefaultResume($resumeId, $currentUser['id']);

        if ($result['success']) {
            return $this->success($result['data'], $result['message']);
        } else {
            return $this->error($result['message'], 400, $result['data']);
        }
    }
}
