<?php

/**
 * 招聘平台系统配置文件
 * 
 * @author AI
 * @description 招聘平台核心配置，支持个人简历上传和企业资质管理功能
 */

use Phalcon\Config;

$config = new Config([
    'database' => [
        'adapter'     => 'Mysql',
        'host'        => 'localhost',
        'username'    => 'root',
        'password'    => '',
        'dbname'      => 'recruitment_platform',
        'charset'     => 'utf8mb4',
    ],
    
    'application' => [
        'appDir'         => APP_PATH . '/',
        'controllersDir' => APP_PATH . '/controllers/',
        'modelsDir'      => APP_PATH . '/models/',
        'migrationsDir'  => APP_PATH . '/migrations/',
        'viewsDir'       => APP_PATH . '/views/',
        'pluginsDir'     => APP_PATH . '/plugins/',
        'libraryDir'     => APP_PATH . '/library/',
        'cacheDir'       => BASE_PATH . '/cache/',
        'baseUri'        => '/',
    ],
    
    'modules' => [
        'My' => [
            'className' => 'Multiple\\My\\Module',
            'path'      => APP_PATH . '/modules/My/Module.php'
        ],
        'Id' => [
            'className' => 'Multiple\\Id\\Module',
            'path'      => APP_PATH . '/modules/Id/Module.php'
        ],
        'Ph' => [
            'className' => 'Multiple\\Ph\\Module',
            'path'      => APP_PATH . '/modules/Ph/Module.php'
        ],
        'Th' => [
            'className' => 'Multiple\\Th\\Module',
            'path'      => APP_PATH . '/modules/Th/Module.php'
        ],
        'La' => [
            'className' => 'Multiple\\La\\Module',
            'path'      => APP_PATH . '/modules/La/Module.php'
        ],
    ],
    
    'upload' => [
        'resume_path' => BASE_PATH . '/public/uploads/resumes/',
        'company_docs_path' => BASE_PATH . '/public/uploads/company_docs/',
        'max_file_size' => 10485760, // 10MB
        'allowed_types' => ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'],
    ],
    
    'session' => [
        'adapter' => 'Files',
        'options' => [
            'uniqueId' => 'recruitment_platform',
        ],
    ],
    
    'logger' => [
        'path' => BASE_PATH . '/logs/',
        'format' => '%date% [%type%] %message%',
        'date' => 'D j H:i:s',
        'logLevel' => \Phalcon\Logger::DEBUG,
        'filename' => 'application.log',
    ],
    
    'cache' => [
        'lifetime' => 86400,
        'adapter'  => 'File',
        'cacheDir' => BASE_PATH . '/cache/',
    ],
]);

return $config;
