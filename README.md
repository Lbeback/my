# 招聘平台系统

## 项目简介

招聘平台是一个基于PHP 7.2.34 + Phalcon 3.4 + MySQL 5.6.16开发的多功能招聘管理系统。系统支持个人用户上传简历和企业用户上传资质，采用多模块架构设计，支持多国家业务扩展。

## 核心功能

### 个人用户功能
- ✅ 用户注册/登录
- ✅ 个人资料管理
- ✅ 简历上传管理
- ✅ 简历查看/下载
- ✅ 设置默认简历

### 企业用户功能
- ✅ 企业注册/登录
- ✅ 企业资料管理
- ✅ 企业资质上传
- ✅ 资质审核管理
- ✅ 企业认证

### 系统功能
- ✅ 多模块架构（支持马来西亚、印尼、菲律宾、泰国、老挝）
- ✅ RESTful API接口
- ✅ 文件上传管理
- ✅ 数据库软删除
- ✅ 日志记录
- ✅ 缓存支持

## 技术栈

- **后端框架**: PHP 7.2.34 + Phalcon 3.4
- **数据库**: MySQL 5.6.16
- **架构模式**: MVC + Repository + Services
- **设计模式**: 依赖注入、工厂模式、仓储模式

## 项目结构

```
├── app/                          # 应用核心目录
│   ├── config/                   # 配置文件
│   │   ├── config.php           # 主配置文件
│   │   ├── loader.php           # 自动加载配置
│   │   ├── router.php           # 路由配置
│   │   └── services.php         # 服务配置
│   ├── controllers/             # 控制器层
│   │   └── BaseController.php   # 基础控制器
│   ├── library/                 # 核心类库
│   │   ├── BaseService.php      # 基础服务类
│   │   └── BaseRepository.php   # 基础仓储类
│   ├── models/                  # 数据模型层
│   │   ├── Base.php            # 基础模型
│   │   ├── Users.php           # 用户模型
│   │   ├── UserProfiles.php    # 个人资料模型
│   │   ├── CompanyProfiles.php # 企业资料模型
│   │   ├── Resumes.php         # 简历模型
│   │   └── CompanyQualifications.php # 企业资质模型
│   └── modules/                 # 多模块目录
│       └── My/                  # 马来西亚模块
│           ├── Module.php       # 模块配置
│           ├── controllers/     # 控制器
│           └── services/        # 业务服务
├── database/                    # 数据库相关
│   ├── migrations/             # 数据库迁移文件
│   └── init.sql               # 初始化脚本
├── public/                     # Web根目录
│   ├── index.php              # 入口文件
│   └── uploads/               # 上传文件目录
└── README.md                  # 项目说明
```

## 安装部署

### 环境要求

- PHP >= 7.2.34
- Phalcon >= 3.4
- MySQL >= 5.6.16
- Web服务器（Apache/Nginx）

### 安装步骤

1. **克隆项目**
   ```bash
   git clone <repository-url>
   cd recruitment-platform
   ```

2. **配置数据库**
   ```bash
   # 创建数据库
   mysql -u root -p < database/init.sql
   ```

3. **配置文件**
   ```bash
   # 修改数据库配置
   vim app/config/config.php
   ```

4. **创建上传目录**
   ```bash
   mkdir -p public/uploads/resumes
   mkdir -p public/uploads/company_docs
   chmod 755 public/uploads/resumes
   chmod 755 public/uploads/company_docs
   ```

5. **配置Web服务器**
   
   **Apache配置示例**:
   ```apache
   <VirtualHost *:80>
       DocumentRoot /path/to/project/public
       ServerName recruitment.local
       
       <Directory /path/to/project/public>
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```

   **Nginx配置示例**:
   ```nginx
   server {
       listen 80;
       server_name recruitment.local;
       root /path/to/project/public;
       index index.php;

       location / {
           try_files $uri $uri/ /index.php?_url=$uri&$args;
       }

       location ~ \.php$ {
           fastcgi_pass 127.0.0.1:9000;
           fastcgi_index index.php;
           fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
           include fastcgi_params;
       }
   }
   ```

## API接口文档

### 认证接口

#### 用户注册
```
POST /api/v1/auth/register
Content-Type: application/json

{
    "username": "testuser",
    "email": "test@example.com",
    "password": "password123",
    "user_type": 1,
    "real_name": "张三"
}
```

#### 用户登录
```
POST /api/v1/auth/login
Content-Type: application/json

{
    "username": "testuser",
    "password": "password123"
}
```

### 简历接口

#### 上传简历
```
POST /api/v1/resume/upload
Content-Type: multipart/form-data

title: 我的简历
file: [简历文件]
```

#### 获取简历列表
```
GET /api/v1/resume/list?page=1&limit=20
```

### 企业接口

#### 上传企业资质
```
POST /api/v1/company/qualification/upload
Content-Type: multipart/form-data

name: 营业执照
type: 营业执照
file: [资质文件]
```

#### 企业搜索
```
GET /api/v1/company/search?keyword=科技&industry=IT互联网
```

## 数据库设计

### 核心表结构

- `rp_users` - 用户表
- `rp_user_profiles` - 个人用户资料表
- `rp_company_profiles` - 企业用户资料表
- `rp_resumes` - 简历表
- `rp_company_qualifications` - 企业资质表

### 关系设计

- 用户与个人资料：一对一关系
- 用户与企业资料：一对一关系
- 用户与简历：一对多关系
- 企业与资质：一对多关系

## 开发规范

### 代码规范
- 遵循PSR-4自动加载规范
- 遵循PSR-12编码规范
- 所有类和方法必须添加注释
- 使用中文注释和错误信息

### 性能优化
- 严禁在循环内查询数据库
- 优先使用批量查询+内存索引
- 相同功能代码必须复用
- 使用软删除替代物理删除

### 安全规范
- 所有用户输入必须验证
- 密码使用盐值加密
- 文件上传类型和大小限制
- SQL注入防护

## 测试账户

### 个人用户
- 用户名: user_demo
- 密码: (空密码，仅用于演示)

### 企业用户
- 用户名: company_demo
- 密码: (空密码，仅用于演示)

### 管理员
- 用户名: admin
- 密码: (空密码，仅用于演示)

## 常见问题

### Q: 文件上传失败？
A: 检查上传目录权限，确保Web服务器有写入权限。

### Q: 数据库连接失败？
A: 检查config.php中的数据库配置信息。

### Q: API接口返回404？
A: 检查Web服务器URL重写配置。

## 后续开发计划

- [ ] 添加多语言支持
- [ ] 实现邮件通知功能
- [ ] 添加职位发布功能
- [ ] 实现简历匹配算法
- [ ] 添加在线聊天功能

## 技术支持

如有问题，请联系开发团队或查看项目文档。

---

**开发团队**: AI开发助手  
**最后更新**: 2025-08-25  
**版本**: v1.0.0
