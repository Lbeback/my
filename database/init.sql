-- 招聘平台数据库初始化脚本
-- @author AI
-- @description 创建招聘平台所需的数据库和表结构

-- 创建数据库
CREATE DATABASE IF NOT EXISTS `recruitment_platform` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `recruitment_platform`;

-- 执行表结构创建脚本
SOURCE ./migrations/001_create_users_table.sql;
SOURCE ./migrations/002_create_user_profiles_table.sql;
SOURCE ./migrations/003_create_company_profiles_table.sql;
SOURCE ./migrations/004_create_resumes_table.sql;
SOURCE ./migrations/005_create_company_qualifications_table.sql;

-- 插入测试数据
INSERT INTO `rp_users` (`username`, `email`, `password`, `salt`, `user_type`, `status`, `created_at`, `updated_at`) VALUES
('admin', 'admin@recruitment.com', 'e3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855', 'admin_salt', 1, 1, NOW(), NOW()),
('company_demo', 'company@demo.com', 'e3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855', 'company_salt', 2, 1, NOW(), NOW()),
('user_demo', 'user@demo.com', 'e3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855', 'user_salt', 1, 1, NOW(), NOW());

-- 插入个人用户资料
INSERT INTO `rp_user_profiles` (`user_id`, `real_name`, `gender`, `education`, `work_experience`, `expected_position`, `expected_salary`, `bio`, `created_at`, `updated_at`) VALUES
(1, '系统管理员', 1, '本科', 5, '系统管理员', '面议', '系统管理员账户', NOW(), NOW()),
(3, '张三', 1, '本科', 3, 'PHP开发工程师', '10000-15000', '有3年PHP开发经验，熟悉Phalcon框架', NOW(), NOW());

-- 插入企业用户资料
INSERT INTO `rp_company_profiles` (`user_id`, `company_name`, `company_type`, `industry`, `company_size`, `address`, `contact_phone`, `description`, `verification_status`, `created_at`, `updated_at`) VALUES
(2, '示例科技有限公司', '有限责任公司', 'IT互联网', '50-200人', '北京市朝阳区示例大厦', '010-12345678', '专业的软件开发公司，致力于为客户提供优质的技术解决方案', 0, NOW(), NOW());

-- 创建上传目录（需要在文件系统中手动创建）
-- mkdir -p public/uploads/resumes
-- mkdir -p public/uploads/company_docs
-- chmod 755 public/uploads/resumes
-- chmod 755 public/uploads/company_docs

SELECT 'Database initialization completed successfully!' as message;
