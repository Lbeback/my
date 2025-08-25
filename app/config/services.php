<?php

/**
 * 招聘平台服务配置
 * 
 * @author AI
 * @description 配置依赖注入容器，注册核心服务组件
 */

use Phalcon\Mvc\View;
use Phalcon\Mvc\View\Engine\Php as PhpEngine;
use Phalcon\Mvc\Url as UrlResolver;
use Phalcon\Mvc\View\Engine\Volt as VoltEngine;
use Phalcon\Mvc\Model\Metadata\Memory as MetaDataAdapter;
use Phalcon\Session\Adapter\Files as SessionAdapter;
use Phalcon\Flash\Direct as Flash;
use Phalcon\Db\Adapter\Pdo\Mysql as DbAdapter;
use Phalcon\Logger\Adapter\File as FileAdapter;
use Phalcon\Logger\Formatter\Line as FormatterLine;

/**
 * 数据库连接
 */
$di->setShared('db', function () {
    $config = $this->getConfig();

    $class = 'Phalcon\Db\Adapter\Pdo\\' . $config->database->adapter;
    $params = [
        'host'     => $config->database->host,
        'username' => $config->database->username,
        'password' => $config->database->password,
        'dbname'   => $config->database->dbname,
        'charset'  => $config->database->charset
    ];

    if ($config->database->adapter == 'Postgresql') {
        unset($params['charset']);
    }

    $connection = new $class($params);

    return $connection;
});

/**
 * 视图组件
 */
$di->setShared('view', function () {
    $config = $this->getConfig();

    $view = new View();
    $view->setDI($this);
    $view->setViewsDir($config->application->viewsDir);

    $view->registerEngines([
        '.volt' => function ($view) {
            $config = $this->getConfig();

            $volt = new VoltEngine($view, $this);

            $volt->setOptions([
                'compiledPath' => $config->application->cacheDir,
                'compiledSeparator' => '_'
            ]);

            return $volt;
        },
        '.phtml' => PhpEngine::class

    ]);

    return $view;
});

/**
 * URL组件
 */
$di->setShared('url', function () {
    $config = $this->getConfig();
    $url = new UrlResolver();
    $url->setBaseUri($config->application->baseUri);

    return $url;
});

/**
 * 会话组件
 */
$di->setShared('session', function () {
    $session = new SessionAdapter();
    $session->start();

    return $session;
});

/**
 * Flash消息组件
 */
$di->setShared('flash', function () {
    return new Flash([
        'error'   => 'alert alert-danger',
        'success' => 'alert alert-success',
        'notice'  => 'alert alert-info',
        'warning' => 'alert alert-warning'
    ]);
});

/**
 * 元数据适配器
 */
$di->setShared('modelsMetadata', function () {
    return new MetaDataAdapter();
});

/**
 * 日志组件
 */
$di->setShared('logger', function () {
    $config = $this->getConfig();
    
    $formatter = new FormatterLine($config->logger->format, $config->logger->date);
    $logger = new FileAdapter($config->logger->path . $config->logger->filename);
    $logger->setFormatter($formatter);
    $logger->setLogLevel($config->logger->logLevel);

    return $logger;
});

/**
 * 缓存组件
 */
$di->setShared('cache', function () {
    $config = $this->getConfig();
    
    $frontCache = new \Phalcon\Cache\Frontend\Data([
        'lifetime' => $config->cache->lifetime
    ]);

    $cache = new \Phalcon\Cache\Backend\File($frontCache, [
        'cacheDir' => $config->cache->cacheDir
    ]);

    return $cache;
});
