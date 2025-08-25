<?php

/**
 * 招聘平台项目入口文件
 * 
 * @author AI
 * @description 招聘平台Web应用程序入口，支持多模块架构和API接口
 */

use Phalcon\Di\FactoryDefault;
use Phalcon\Mvc\Application;

error_reporting(E_ALL);

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');

try {

    /**
     * 自动加载器
     */
    require APP_PATH . '/config/loader.php';

    /**
     * 依赖注入容器
     */
    $di = new FactoryDefault();

    /**
     * 处理应用服务
     */
    require APP_PATH . '/config/services.php';

    /**
     * 获取配置服务
     */
    $config = $di->getConfig();

    /**
     * 包含应用
     */
    require APP_PATH . '/config/router.php';

    /**
     * 处理请求
     */
    $application = new Application($di);

    /**
     * 注册应用模块
     */
    $application->registerModules([
        'My' => [
            'className' => 'Multiple\My\Module',
            'path'      => APP_PATH . '/modules/My/Module.php'
        ],
        'Id' => [
            'className' => 'Multiple\Id\Module',
            'path'      => APP_PATH . '/modules/Id/Module.php'
        ],
        'Ph' => [
            'className' => 'Multiple\Ph\Module',
            'path'      => APP_PATH . '/modules/Ph/Module.php'
        ],
        'Th' => [
            'className' => 'Multiple\Th\Module',
            'path'      => APP_PATH . '/modules/Th/Module.php'
        ],
        'La' => [
            'className' => 'Multiple\La\Module',
            'path'      => APP_PATH . '/modules/La/Module.php'
        ],
    ]);

    /**
     * 处理请求
     */
    $response = $application->handle(
        $_SERVER["REQUEST_URI"]
    );

    $response->send();

} catch (\Exception $e) {
    echo 'Exception: ', $e->getMessage();
}
