<?php

/**
 * 招聘平台自动加载配置
 * 
 * @author AI
 * @description 配置PSR-4自动加载规范，支持多模块架构
 */

use Phalcon\Loader;

$loader = new Loader();

/**
 * 注册命名空间
 */
$loader->registerNamespaces([
    'Multiple\My'       => APP_PATH . '/modules/My/',
    'Multiple\Id'       => APP_PATH . '/modules/Id/',
    'Multiple\Ph'       => APP_PATH . '/modules/Ph/',
    'Multiple\Th'       => APP_PATH . '/modules/Th/',
    'Multiple\La'       => APP_PATH . '/modules/La/',
    'App\Controllers'   => APP_PATH . '/controllers/',
    'App\Models'        => APP_PATH . '/models/',
    'App\Library'       => APP_PATH . '/library/',
    'App\Services'      => APP_PATH . '/services/',
    'App\Repository'    => APP_PATH . '/repository/',
]);

/**
 * 注册目录
 */
$loader->registerDirs([
    APP_PATH . '/controllers/',
    APP_PATH . '/models/',
    APP_PATH . '/library/',
    APP_PATH . '/services/',
    APP_PATH . '/repository/',
]);

/**
 * 注册类
 */
$loader->registerClasses([
    'BaseController' => APP_PATH . '/controllers/BaseController.php',
    'BaseService'    => APP_PATH . '/library/BaseService.php',
    'BaseRepository' => APP_PATH . '/library/BaseRepository.php',
]);

$loader->register();
