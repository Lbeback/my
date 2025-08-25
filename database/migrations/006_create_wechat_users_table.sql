-- 创建微信小程序用户表
-- 招聘平台微信小程序用户绑定表
-- @author AI
-- @description 存储微信小程序用户信息和绑定关系

CREATE TABLE IF NOT EXISTS `rp_wechat_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '记录ID',
  `user_id` int(11) DEFAULT NULL COMMENT '绑定的系统用户ID',
  `openid` varchar(100) NOT NULL COMMENT '微信小程序openid',
  `unionid` varchar(100) DEFAULT NULL COMMENT '微信unionid',
  `session_key` varchar(100) DEFAULT NULL COMMENT '会话密钥',
  `nickname` varchar(100) DEFAULT NULL COMMENT '微信昵称',
  `avatar_url` varchar(500) DEFAULT NULL COMMENT '微信头像',
  `gender` tinyint(1) DEFAULT '0' COMMENT '性别 0:未知 1:男 2:女',
  `country` varchar(50) DEFAULT NULL COMMENT '国家',
  `province` varchar(50) DEFAULT NULL COMMENT '省份',
  `city` varchar(50) DEFAULT NULL COMMENT '城市',
  `language` varchar(20) DEFAULT 'zh_CN' COMMENT '语言',
  `phone` varchar(20) DEFAULT NULL COMMENT '手机号',
  `is_bound` tinyint(1) NOT NULL DEFAULT '0' COMMENT '是否已绑定系统账户 1:已绑定 0:未绑定',
  `last_login_at` datetime DEFAULT NULL COMMENT '最后登录时间',
  `subscribe_messages` text DEFAULT NULL COMMENT '订阅消息设置(JSON)',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  `deleted_at` datetime DEFAULT NULL COMMENT '删除时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_openid` (`openid`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_unionid` (`unionid`),
  KEY `idx_is_bound` (`is_bound`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_deleted_at` (`deleted_at`),
  CONSTRAINT `fk_wechat_users_user_id` FOREIGN KEY (`user_id`) REFERENCES `rp_users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='微信小程序用户表';
