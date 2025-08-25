<?php

/**
 * 简历服务类
 * 
 * @author AI
 * @description 招聘平台个人简历管理服务，支持简历上传、查看、下载等功能
 */

namespace Multiple\My\Services;

use BaseService;
use Resumes;
use Users;

class ResumeService extends BaseService
{
    /**
     * 上传简历
     *
     * @param array $data 简历数据
     * @param \Phalcon\Http\Request\File $file 上传文件
     * @return array
     */
    public function uploadResume($data, $file)
    {
        // 验证数据
        $validation = $this->validate($data, [
            'user_id' => ['required' => true],
            'title' => ['required' => true, 'max_length' => 200],
        ]);

        if ($validation !== true) {
            return $this->error('简历信息验证失败', $validation);
        }

        // 验证用户是否存在且为个人用户
        $user = Users::findFirstActive($data['user_id']);
        if (!$user || !$user->isPersonal()) {
            return $this->error('用户不存在或不是个人用户');
        }

        // 处理文件上传
        $config = $this->getDI()->getConfig();
        $uploadResult = $this->handleFileUpload(
            $file,
            $config->upload->resume_path,
            $config->upload->allowed_types,
            $config->upload->max_file_size
        );

        if (!$uploadResult['success']) {
            return $uploadResult;
        }

        $fileInfo = $uploadResult['data'];

        try {
            // 创建简历记录
            $resume = new Resumes();
            $resume->user_id = $data['user_id'];
            $resume->title = $data['title'];
            $resume->file_path = $fileInfo['filepath'];
            $resume->original_filename = $fileInfo['original_name'];
            $resume->file_size = $fileInfo['size'];
            $resume->file_type = $fileInfo['extension'];

            if (!$resume->save()) {
                // 删除已上传的文件
                if (file_exists($fileInfo['filepath'])) {
                    unlink($fileInfo['filepath']);
                }
                return $this->error('简历保存失败', $resume->getMessages());
            }

            // 如果是用户的第一份简历，设为默认
            $userResumeCount = Resumes::count(['user_id' => $data['user_id']]);
            if ($userResumeCount == 1) {
                $resume->setAsDefault();
            }

            $this->log('简历上传成功', 'info', [
                'user_id' => $data['user_id'],
                'resume_id' => $resume->id,
                'title' => $resume->title
            ]);

            return $this->success($resume->toArray(), '简历上传成功');

        } catch (\Exception $e) {
            // 删除已上传的文件
            if (isset($fileInfo['filepath']) && file_exists($fileInfo['filepath'])) {
                unlink($fileInfo['filepath']);
            }
            
            $this->log('简历上传失败: ' . $e->getMessage(), 'error', $data);
            return $this->error('简历上传失败: ' . $e->getMessage());
        }
    }

    /**
     * 获取用户简历列表
     *
     * @param int $userId 用户ID
     * @param int $page 页码
     * @param int $limit 每页数量
     * @return array
     */
    public function getUserResumes($userId, $page = 1, $limit = 20)
    {
        $resumeRepository = $this->getDI()->get('resumeRepository');
        
        $result = $resumeRepository->paginate($page, $limit, ['user_id' => $userId], ['id' => 'DESC']);
        
        // 格式化数据
        foreach ($result['data'] as &$resume) {
            $resume['file_url'] = '/uploads/resumes/' . basename($resume['file_path']);
            $resume['formatted_size'] = $this->formatFileSize($resume['file_size']);
        }

        return $this->success($result, '获取简历列表成功');
    }

    /**
     * 查看简历详情
     *
     * @param int $resumeId 简历ID
     * @param int $userId 用户ID（可选，用于权限验证）
     * @return array
     */
    public function getResumeDetail($resumeId, $userId = null)
    {
        $resume = Resumes::findFirstActive($resumeId);
        
        if (!$resume) {
            return $this->error('简历不存在');
        }

        // 如果指定了用户ID，验证权限
        if ($userId && $resume->user_id != $userId) {
            return $this->error('无权访问此简历');
        }

        // 增加查看次数
        $resume->incrementViewCount();

        $resumeData = $resume->toArray();
        $resumeData['file_url'] = $resume->getFileUrl();
        $resumeData['formatted_size'] = $resume->getFormattedFileSize();
        $resumeData['file_exists'] = $resume->fileExists();

        return $this->success($resumeData, '获取简历详情成功');
    }

    /**
     * 更新简历信息
     *
     * @param int $resumeId 简历ID
     * @param array $data 更新数据
     * @return array
     */
    public function updateResume($resumeId, $data)
    {
        $resume = Resumes::findFirstActive($resumeId);
        
        if (!$resume) {
            return $this->error('简历不存在');
        }

        // 验证数据
        $validation = $this->validate($data, [
            'title' => ['max_length' => 200],
        ]);

        if ($validation !== true) {
            return $this->error('简历信息验证失败', $validation);
        }

        try {
            // 更新允许的字段
            if (isset($data['title'])) {
                $resume->title = $data['title'];
            }

            if (!$resume->save()) {
                return $this->error('简历更新失败', $resume->getMessages());
            }

            $this->log('简历更新成功', 'info', [
                'resume_id' => $resumeId,
                'user_id' => $resume->user_id
            ]);

            return $this->success($resume->toArray(), '简历更新成功');

        } catch (\Exception $e) {
            $this->log('简历更新失败: ' . $e->getMessage(), 'error', ['resume_id' => $resumeId]);
            return $this->error('简历更新失败: ' . $e->getMessage());
        }
    }

    /**
     * 删除简历
     *
     * @param int $resumeId 简历ID
     * @param int $userId 用户ID
     * @return array
     */
    public function deleteResume($resumeId, $userId)
    {
        $resume = Resumes::findFirstActive([
            'conditions' => 'id = :id: AND user_id = :user_id:',
            'bind' => ['id' => $resumeId, 'user_id' => $userId]
        ]);
        
        if (!$resume) {
            return $this->error('简历不存在或无权删除');
        }

        try {
            $filePath = $resume->file_path;
            
            if (!$resume->softDelete()) {
                return $this->error('简历删除失败', $resume->getMessages());
            }

            // 删除文件
            if (file_exists($filePath)) {
                unlink($filePath);
            }

            $this->log('简历删除成功', 'info', [
                'resume_id' => $resumeId,
                'user_id' => $userId
            ]);

            return $this->success(null, '简历删除成功');

        } catch (\Exception $e) {
            $this->log('简历删除失败: ' . $e->getMessage(), 'error', ['resume_id' => $resumeId]);
            return $this->error('简历删除失败: ' . $e->getMessage());
        }
    }

    /**
     * 设置默认简历
     *
     * @param int $resumeId 简历ID
     * @param int $userId 用户ID
     * @return array
     */
    public function setDefaultResume($resumeId, $userId)
    {
        $resume = Resumes::findFirstActive([
            'conditions' => 'id = :id: AND user_id = :user_id:',
            'bind' => ['id' => $resumeId, 'user_id' => $userId]
        ]);
        
        if (!$resume) {
            return $this->error('简历不存在或无权操作');
        }

        try {
            if (!$resume->setAsDefault()) {
                return $this->error('设置默认简历失败', $resume->getMessages());
            }

            $this->log('设置默认简历成功', 'info', [
                'resume_id' => $resumeId,
                'user_id' => $userId
            ]);

            return $this->success($resume->toArray(), '设置默认简历成功');

        } catch (\Exception $e) {
            $this->log('设置默认简历失败: ' . $e->getMessage(), 'error', ['resume_id' => $resumeId]);
            return $this->error('设置默认简历失败: ' . $e->getMessage());
        }
    }

    /**
     * 格式化文件大小
     *
     * @param int $bytes 字节数
     * @return string
     */
    private function formatFileSize($bytes)
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' B';
        }
    }
}
