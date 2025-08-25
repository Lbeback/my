-- 创建个人用户资料表
-- 招聘平台个人用户详细资料信息表
-- @author AI
-- @description 个人用户详细信息管理，包括教育背景、工作经验等

CREATE TABLE IF NOT EXISTS `rp_user_profiles` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '资料ID',
  `user_id` int(11) NOT NULL COMMENT '用户ID',
  `real_name` varchar(50) DEFAULT NULL COMMENT '真实姓名',
  `gender` tinyint(1) NOT NULL DEFAULT '0' COMMENT '性别 1:男 2:女 0:未知',
  `birthday` date DEFAULT NULL COMMENT '生日',
  `id_card` varchar(18) DEFAULT NULL COMMENT '身份证号',
  `address` varchar(255) DEFAULT NULL COMMENT '地址',
  `education` varchar(50) DEFAULT NULL COMMENT '教育程度',
  `work_experience` int(11) NOT NULL DEFAULT '0' COMMENT '工作经验（年）',
  `expected_position` varchar(100) DEFAULT NULL COMMENT '期望职位',
  `expected_salary` varchar(50) DEFAULT NULL COMMENT '期望薪资',
  `skills` text DEFAULT NULL COMMENT '技能标签（JSON格式）',
  `bio` text DEFAULT NULL COMMENT '个人简介',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  `deleted_at` datetime DEFAULT NULL COMMENT '删除时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_user_id` (`user_id`),
  KEY `idx_gender` (`gender`),
  KEY `idx_work_experience` (`work_experience`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_deleted_at` (`deleted_at`),
  CONSTRAINT `fk_user_profiles_user_id` FOREIGN KEY (`user_id`) REFERENCES `rp_users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='个人用户资料表';
