-- 创建简历表
-- 招聘平台个人简历管理表
-- @author AI
-- @description 个人用户简历文件管理，支持多简历上传和管理

CREATE TABLE IF NOT EXISTS `rp_resumes` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '简历ID',
  `user_id` int(11) NOT NULL COMMENT '用户ID',
  `title` varchar(200) NOT NULL COMMENT '简历标题',
  `file_path` varchar(500) NOT NULL COMMENT '简历文件路径',
  `original_filename` varchar(255) NOT NULL COMMENT '原始文件名',
  `file_size` int(11) NOT NULL DEFAULT '0' COMMENT '文件大小（字节）',
  `file_type` varchar(20) NOT NULL COMMENT '文件类型',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '简历状态 1:启用 0:禁用',
  `is_default` tinyint(1) NOT NULL DEFAULT '0' COMMENT '是否为默认简历 1:是 0:否',
  `download_count` int(11) NOT NULL DEFAULT '0' COMMENT '下载次数',
  `view_count` int(11) NOT NULL DEFAULT '0' COMMENT '查看次数',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  `deleted_at` datetime DEFAULT NULL COMMENT '删除时间',
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_status` (`status`),
  KEY `idx_is_default` (`is_default`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_deleted_at` (`deleted_at`),
  CONSTRAINT `fk_resumes_user_id` FOREIGN KEY (`user_id`) REFERENCES `rp_users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='简历表';
