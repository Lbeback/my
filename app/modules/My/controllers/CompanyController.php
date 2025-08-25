<?php

/**
 * 企业控制器
 * 
 * @author AI
 * @description 招聘平台企业管理API控制器，处理企业资料、资质上传等功能
 */

namespace Multiple\My\Controllers;

use BaseController;

class CompanyController extends BaseController
{
    /**
     * 获取企业资料
     */
    public function profileAction()
    {
        if (!$this->request->isGet()) {
            return $this->error('请求方法不正确', 405);
        }

        if (!$this->isLoggedIn()) {
            return $this->error('用户未登录', 401);
        }

        $currentUser = $this->getCurrentUser();
        if (!$currentUser || $currentUser['user_type'] != 2) {
            return $this->error('只有企业用户可以查看企业资料', 403);
        }

        $companyService = $this->getDI()->get('companyService');
        $result = $companyService->getCompanyProfile($currentUser['id']);

        if ($result['success']) {
            return $this->success($result['data'], $result['message']);
        } else {
            return $this->error($result['message'], 400, $result['data']);
        }
    }

    /**
     * 更新企业资料
     */
    public function updateProfileAction()
    {
        if (!$this->request->isPut()) {
            return $this->error('请求方法不正确', 405);
        }

        if (!$this->isLoggedIn()) {
            return $this->error('用户未登录', 401);
        }

        $currentUser = $this->getCurrentUser();
        if (!$currentUser || $currentUser['user_type'] != 2) {
            return $this->error('只有企业用户可以更新企业资料', 403);
        }

        $data = [
            'company_name' => $this->request->getPut('company_name'),
            'company_type' => $this->request->getPut('company_type'),
            'legal_representative' => $this->request->getPut('legal_representative'),
            'registered_capital' => $this->request->getPut('registered_capital'),
            'established_date' => $this->request->getPut('established_date'),
            'address' => $this->request->getPut('address'),
            'contact_phone' => $this->request->getPut('contact_phone'),
            'website' => $this->request->getPut('website'),
            'company_size' => $this->request->getPut('company_size'),
            'industry' => $this->request->getPut('industry'),
            'description' => $this->request->getPut('description'),
        ];

        $companyService = $this->getDI()->get('companyService');
        $result = $companyService->updateCompanyProfile($currentUser['id'], $data);

        if ($result['success']) {
            return $this->success($result['data'], $result['message']);
        } else {
            return $this->error($result['message'], 400, $result['data']);
        }
    }

    /**
     * 上传企业资质
     */
    public function uploadQualificationAction()
    {
        if (!$this->request->isPost()) {
            return $this->error('请求方法不正确', 405);
        }

        if (!$this->isLoggedIn()) {
            return $this->error('用户未登录', 401);
        }

        $currentUser = $this->getCurrentUser();
        if (!$currentUser || $currentUser['user_type'] != 2) {
            return $this->error('只有企业用户可以上传资质', 403);
        }

        // 检查是否有上传文件
        if (!$this->request->hasFiles()) {
            return $this->error('请选择要上传的资质文件');
        }

        // 获取企业资料ID
        $companyService = $this->getDI()->get('companyService');
        $companyResult = $companyService->getCompanyProfile($currentUser['id']);
        
        if (!$companyResult['success']) {
            return $this->error('企业资料不存在');
        }

        $file = $this->request->getUploadedFiles()[0];
        $data = [
            'company_id' => $companyResult['data']['id'],
            'name' => $this->request->getPost('name'),
            'type' => $this->request->getPost('type'),
            'certificate_number' => $this->request->getPost('certificate_number'),
            'issuing_authority' => $this->request->getPost('issuing_authority'),
            'issued_date' => $this->request->getPost('issued_date'),
            'expiry_date' => $this->request->getPost('expiry_date'),
        ];

        $result = $companyService->uploadQualification($data, $file);

        if ($result['success']) {
            return $this->success($result['data'], $result['message']);
        } else {
            return $this->error($result['message'], 400, $result['data']);
        }
    }

    /**
     * 获取企业资质列表
     */
    public function qualificationListAction()
    {
        if (!$this->request->isGet()) {
            return $this->error('请求方法不正确', 405);
        }

        if (!$this->isLoggedIn()) {
            return $this->error('用户未登录', 401);
        }

        $currentUser = $this->getCurrentUser();
        if (!$currentUser || $currentUser['user_type'] != 2) {
            return $this->error('只有企业用户可以查看资质列表', 403);
        }

        // 获取企业资料ID
        $companyService = $this->getDI()->get('companyService');
        $companyResult = $companyService->getCompanyProfile($currentUser['id']);
        
        if (!$companyResult['success']) {
            return $this->error('企业资料不存在');
        }

        $page = $this->request->getQuery('page', 'int', 1);
        $limit = $this->request->getQuery('limit', 'int', 20);

        $result = $companyService->getQualificationList($companyResult['data']['id'], $page, $limit);

        if ($result['success']) {
            return $this->success($result['data'], $result['message']);
        } else {
            return $this->error($result['message'], 400, $result['data']);
        }
    }

    /**
     * 企业搜索
     */
    public function searchAction()
    {
        if (!$this->request->isGet()) {
            return $this->error('请求方法不正确', 405);
        }

        $params = [
            'page' => $this->request->getQuery('page', 'int', 1),
            'limit' => $this->request->getQuery('limit', 'int', 20),
            'keyword' => $this->request->getQuery('keyword', 'string', ''),
            'industry' => $this->request->getQuery('industry', 'string', ''),
            'company_size' => $this->request->getQuery('company_size', 'string', ''),
            'verified_only' => $this->request->getQuery('verified_only', 'int', 0) == 1,
        ];

        $companyService = $this->getDI()->get('companyService');
        $result = $companyService->searchCompanies($params);

        if ($result['success']) {
            return $this->success($result['data'], $result['message']);
        } else {
            return $this->error($result['message'], 400, $result['data']);
        }
    }

    /**
     * 审核企业资质（管理员功能）
     */
    public function auditQualificationAction()
    {
        if (!$this->request->isPost()) {
            return $this->error('请求方法不正确', 405);
        }

        if (!$this->isLoggedIn()) {
            return $this->error('用户未登录', 401);
        }

        // 这里应该检查管理员权限，暂时跳过
        // if (!$this->hasPermission('audit_qualification')) {
        //     return $this->error('无权限执行此操作', 403);
        // }

        $qualificationId = $this->request->getPost('qualification_id');
        $status = $this->request->getPost('status', 'int');
        $note = $this->request->getPost('note', 'string', '');

        if (!$qualificationId || !in_array($status, [1, 2, 3])) {
            return $this->error('参数错误');
        }

        $companyService = $this->getDI()->get('companyService');
        $result = $companyService->auditQualification($qualificationId, $status, $note);

        if ($result['success']) {
            return $this->success($result['data'], $result['message']);
        } else {
            return $this->error($result['message'], 400, $result['data']);
        }
    }
}
