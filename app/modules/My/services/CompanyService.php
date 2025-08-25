<?php

/**
 * 企业服务类
 * 
 * @author AI
 * @description 招聘平台企业管理服务，支持企业资质上传、认证、搜索等功能
 */

namespace Multiple\My\Services;

use BaseService;
use CompanyProfiles;
use CompanyQualifications;
use Users;

class CompanyService extends BaseService
{
    /**
     * 获取企业资料
     *
     * @param int $userId 用户ID
     * @return array
     */
    public function getCompanyProfile($userId)
    {
        $user = Users::findFirstActive($userId);
        if (!$user || !$user->isCompany()) {
            return $this->error('用户不存在或不是企业用户');
        }

        $company = $user->company;
        if (!$company) {
            return $this->error('企业资料不存在');
        }

        $companyData = $company->toArray();
        $companyData['verification_status_text'] = $company->getVerificationStatusText();

        return $this->success($companyData, '获取企业资料成功');
    }

    /**
     * 更新企业资料
     *
     * @param int $userId 用户ID
     * @param array $data 更新数据
     * @return array
     */
    public function updateCompanyProfile($userId, $data)
    {
        $user = Users::findFirstActive($userId);
        if (!$user || !$user->isCompany()) {
            return $this->error('用户不存在或不是企业用户');
        }

        $company = $user->company;
        if (!$company) {
            return $this->error('企业资料不存在');
        }

        // 验证数据
        $validation = $this->validate($data, [
            'company_name' => ['max_length' => 200],
            'contact_phone' => ['max_length' => 20],
            'website' => ['max_length' => 255],
        ]);

        if ($validation !== true) {
            return $this->error('企业资料验证失败', $validation);
        }

        try {
            // 更新允许的字段
            $allowedFields = [
                'company_name', 'company_type', 'legal_representative',
                'registered_capital', 'established_date', 'address',
                'contact_phone', 'website', 'company_size', 'industry', 'description'
            ];

            foreach ($allowedFields as $field) {
                if (isset($data[$field])) {
                    $company->$field = $data[$field];
                }
            }

            if (!$company->save()) {
                return $this->error('企业资料更新失败', $company->getMessages());
            }

            $this->log('企业资料更新成功', 'info', [
                'user_id' => $userId,
                'company_id' => $company->id
            ]);

            return $this->success($company->toArray(), '企业资料更新成功');

        } catch (\Exception $e) {
            $this->log('企业资料更新失败: ' . $e->getMessage(), 'error', ['user_id' => $userId]);
            return $this->error('企业资料更新失败: ' . $e->getMessage());
        }
    }

    /**
     * 上传企业资质
     *
     * @param array $data 资质数据
     * @param \Phalcon\Http\Request\File $file 上传文件
     * @return array
     */
    public function uploadQualification($data, $file)
    {
        // 验证数据
        $validation = $this->validate($data, [
            'company_id' => ['required' => true],
            'name' => ['required' => true, 'max_length' => 200],
        ]);

        if ($validation !== true) {
            return $this->error('资质信息验证失败', $validation);
        }

        // 验证企业是否存在
        $company = CompanyProfiles::findFirstActive($data['company_id']);
        if (!$company) {
            return $this->error('企业不存在');
        }

        // 处理文件上传
        $config = $this->getDI()->getConfig();
        $uploadResult = $this->handleFileUpload(
            $file,
            $config->upload->company_docs_path,
            $config->upload->allowed_types,
            $config->upload->max_file_size
        );

        if (!$uploadResult['success']) {
            return $uploadResult;
        }

        $fileInfo = $uploadResult['data'];

        try {
            // 创建资质记录
            $qualification = new CompanyQualifications();
            $qualification->company_id = $data['company_id'];
            $qualification->name = $data['name'];
            $qualification->type = $data['type'] ?? '';
            $qualification->certificate_number = $data['certificate_number'] ?? '';
            $qualification->issuing_authority = $data['issuing_authority'] ?? '';
            $qualification->issued_date = $data['issued_date'] ?? null;
            $qualification->expiry_date = $data['expiry_date'] ?? null;
            $qualification->file_path = $fileInfo['filepath'];
            $qualification->original_filename = $fileInfo['original_name'];
            $qualification->file_size = $fileInfo['size'];
            $qualification->file_type = $fileInfo['extension'];

            if (!$qualification->save()) {
                // 删除已上传的文件
                if (file_exists($fileInfo['filepath'])) {
                    unlink($fileInfo['filepath']);
                }
                return $this->error('资质保存失败', $qualification->getMessages());
            }

            $this->log('企业资质上传成功', 'info', [
                'company_id' => $data['company_id'],
                'qualification_id' => $qualification->id,
                'name' => $qualification->name
            ]);

            return $this->success($qualification->toArray(), '资质上传成功');

        } catch (\Exception $e) {
            // 删除已上传的文件
            if (isset($fileInfo['filepath']) && file_exists($fileInfo['filepath'])) {
                unlink($fileInfo['filepath']);
            }
            
            $this->log('企业资质上传失败: ' . $e->getMessage(), 'error', $data);
            return $this->error('资质上传失败: ' . $e->getMessage());
        }
    }

    /**
     * 获取企业资质列表
     *
     * @param int $companyId 企业ID
     * @param int $page 页码
     * @param int $limit 每页数量
     * @return array
     */
    public function getQualificationList($companyId, $page = 1, $limit = 20)
    {
        $builder = new \Phalcon\Mvc\Model\Query\Builder();
        $builder->from('CompanyQualifications')
                ->where('company_id = :company_id: AND deleted_at IS NULL')
                ->orderBy('id DESC');

        $result = $this->paginate($builder, $page, $limit);
        $result['data'] = array_map(function($item) {
            $qualification = new CompanyQualifications();
            $qualification->assign($item);
            
            $item['file_url'] = $qualification->getFileUrl();
            $item['formatted_size'] = $qualification->getFormattedFileSize();
            $item['audit_status_text'] = $qualification->getAuditStatusText();
            $item['is_expired'] = $qualification->isExpired();
            
            return $item;
        }, $result['data']);

        return $this->success($result, '获取资质列表成功');
    }

    /**
     * 企业搜索
     *
     * @param array $params 搜索参数
     * @return array
     */
    public function searchCompanies($params)
    {
        $page = $params['page'] ?? 1;
        $limit = $params['limit'] ?? 20;
        $keyword = $params['keyword'] ?? '';
        $industry = $params['industry'] ?? '';
        $companySize = $params['company_size'] ?? '';
        $verifiedOnly = $params['verified_only'] ?? false;

        $builder = new \Phalcon\Mvc\Model\Query\Builder();
        $builder->from('CompanyProfiles')
                ->where('deleted_at IS NULL');

        // 关键词搜索
        if (!empty($keyword)) {
            $builder->andWhere('(company_name LIKE :keyword: OR description LIKE :keyword:)')
                    ->bind(['keyword' => '%' . $keyword . '%']);
        }

        // 行业筛选
        if (!empty($industry)) {
            $builder->andWhere('industry = :industry:')
                    ->bind(['industry' => $industry]);
        }

        // 企业规模筛选
        if (!empty($companySize)) {
            $builder->andWhere('company_size = :company_size:')
                    ->bind(['company_size' => $companySize]);
        }

        // 只显示已认证企业
        if ($verifiedOnly) {
            $builder->andWhere('verification_status = 2');
        }

        $result = $this->paginate($builder, $page, $limit);
        
        // 格式化数据
        foreach ($result['data'] as &$company) {
            $companyObj = new CompanyProfiles();
            $companyObj->assign($company);
            $company['verification_status_text'] = $companyObj->getVerificationStatusText();
        }

        return $this->success($result, '企业搜索成功');
    }

    /**
     * 审核企业资质
     *
     * @param int $qualificationId 资质ID
     * @param int $status 审核状态
     * @param string $note 审核备注
     * @return array
     */
    public function auditQualification($qualificationId, $status, $note = '')
    {
        $qualification = CompanyQualifications::findFirstActive($qualificationId);
        
        if (!$qualification) {
            return $this->error('资质不存在');
        }

        if (!in_array($status, [1, 2, 3])) {
            return $this->error('无效的审核状态');
        }

        try {
            if (!$qualification->setAuditStatus($status, $note)) {
                return $this->error('审核失败', $qualification->getMessages());
            }

            $this->log('企业资质审核', 'info', [
                'qualification_id' => $qualificationId,
                'status' => $status,
                'note' => $note
            ]);

            return $this->success($qualification->toArray(), '审核成功');

        } catch (\Exception $e) {
            $this->log('企业资质审核失败: ' . $e->getMessage(), 'error', ['qualification_id' => $qualificationId]);
            return $this->error('审核失败: ' . $e->getMessage());
        }
    }
}
