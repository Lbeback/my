-- 创建企业用户资料表
-- 招聘平台企业用户详细资料信息表
-- @author AI
-- @description 企业用户详细信息管理，包括企业认证、资质管理等

CREATE TABLE IF NOT EXISTS `rp_company_profiles` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '资料ID',
  `user_id` int(11) NOT NULL COMMENT '用户ID',
  `company_name` varchar(200) NOT NULL COMMENT '企业名称',
  `company_type` varchar(50) DEFAULT NULL COMMENT '企业类型',
  `credit_code` varchar(50) DEFAULT NULL COMMENT '统一社会信用代码',
  `legal_representative` varchar(50) DEFAULT NULL COMMENT '法定代表人',
  `registered_capital` varchar(50) DEFAULT NULL COMMENT '注册资本',
  `established_date` date DEFAULT NULL COMMENT '成立日期',
  `address` varchar(255) DEFAULT NULL COMMENT '企业地址',
  `contact_phone` varchar(20) DEFAULT NULL COMMENT '联系电话',
  `website` varchar(255) DEFAULT NULL COMMENT '企业网站',
  `company_size` varchar(50) DEFAULT NULL COMMENT '企业规模',
  `industry` varchar(100) DEFAULT NULL COMMENT '所属行业',
  `description` text DEFAULT NULL COMMENT '企业简介',
  `business_license` varchar(255) DEFAULT NULL COMMENT '营业执照图片',
  `verification_status` tinyint(1) NOT NULL DEFAULT '0' COMMENT '认证状态 0:未认证 1:认证中 2:已认证 3:认证失败',
  `verified_at` datetime DEFAULT NULL COMMENT '认证时间',
  `verification_note` text DEFAULT NULL COMMENT '认证备注',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  `deleted_at` datetime DEFAULT NULL COMMENT '删除时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_user_id` (`user_id`),
  KEY `idx_company_name` (`company_name`),
  KEY `idx_verification_status` (`verification_status`),
  KEY `idx_industry` (`industry`),
  KEY `idx_company_size` (`company_size`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_deleted_at` (`deleted_at`),
  CONSTRAINT `fk_company_profiles_user_id` FOREIGN KEY (`user_id`) REFERENCES `rp_users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='企业用户资料表';
