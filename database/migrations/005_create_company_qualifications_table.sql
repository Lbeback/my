-- 创建企业资质表
-- 招聘平台企业资质管理表
-- @author AI
-- @description 企业资质文件管理，支持多种资质类型的上传和审核

CREATE TABLE IF NOT EXISTS `rp_company_qualifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '资质ID',
  `company_id` int(11) NOT NULL COMMENT '企业资料ID',
  `name` varchar(200) NOT NULL COMMENT '资质名称',
  `type` varchar(100) DEFAULT NULL COMMENT '资质类型',
  `certificate_number` varchar(100) DEFAULT NULL COMMENT '资质编号',
  `issuing_authority` varchar(200) DEFAULT NULL COMMENT '颁发机构',
  `issued_date` date DEFAULT NULL COMMENT '颁发日期',
  `expiry_date` date DEFAULT NULL COMMENT '有效期至',
  `file_path` varchar(500) NOT NULL COMMENT '资质文件路径',
  `original_filename` varchar(255) NOT NULL COMMENT '原始文件名',
  `file_size` int(11) NOT NULL DEFAULT '0' COMMENT '文件大小（字节）',
  `file_type` varchar(20) NOT NULL COMMENT '文件类型',
  `audit_status` tinyint(1) NOT NULL DEFAULT '0' COMMENT '审核状态 0:待审核 1:审核中 2:审核通过 3:审核拒绝',
  `audited_at` datetime DEFAULT NULL COMMENT '审核时间',
  `audit_note` text DEFAULT NULL COMMENT '审核备注',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '状态 1:启用 0:禁用',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  `deleted_at` datetime DEFAULT NULL COMMENT '删除时间',
  PRIMARY KEY (`id`),
  KEY `idx_company_id` (`company_id`),
  KEY `idx_type` (`type`),
  KEY `idx_audit_status` (`audit_status`),
  KEY `idx_status` (`status`),
  KEY `idx_expiry_date` (`expiry_date`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_deleted_at` (`deleted_at`),
  CONSTRAINT `fk_company_qualifications_company_id` FOREIGN KEY (`company_id`) REFERENCES `rp_company_profiles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='企业资质表';
