<?php

/**
 * 招聘平台路由配置
 * 
 * @author AI
 * @description 配置多模块路由规则，支持个人简历和企业资质管理
 */

use Phalcon\Mvc\Router;

$router = new Router();

$router->setDefaultModule('My');
$router->setDefaultController('index');
$router->setDefaultAction('index');

/**
 * 移除尾随斜杠
 */
$router->removeExtraSlashes(true);

/**
 * API路由组
 */
$api = new \Phalcon\Mvc\Router\Group([
    'module' => 'My',
    'namespace' => 'Multiple\My\Controllers',
]);

$api->setPrefix('/api/v1');

// 用户相关API
$api->addPost('/auth/login', [
    'controller' => 'auth',
    'action' => 'login'
]);

$api->addPost('/auth/register', [
    'controller' => 'auth',
    'action' => 'register'
]);

$api->addPost('/auth/logout', [
    'controller' => 'auth',
    'action' => 'logout'
]);

// 个人简历相关API
$api->addGet('/resume/list', [
    'controller' => 'resume',
    'action' => 'list'
]);

$api->addPost('/resume/upload', [
    'controller' => 'resume',
    'action' => 'upload'
]);

$api->addGet('/resume/view/{id:[0-9]+}', [
    'controller' => 'resume',
    'action' => 'view'
]);

$api->addPut('/resume/update/{id:[0-9]+}', [
    'controller' => 'resume',
    'action' => 'update'
]);

$api->addDelete('/resume/delete/{id:[0-9]+}', [
    'controller' => 'resume',
    'action' => 'delete'
]);

// 企业资质相关API
$api->addGet('/company/profile', [
    'controller' => 'company',
    'action' => 'profile'
]);

$api->addPost('/company/qualification/upload', [
    'controller' => 'company',
    'action' => 'uploadQualification'
]);

$api->addGet('/company/qualification/list', [
    'controller' => 'company',
    'action' => 'qualificationList'
]);

$api->addGet('/company/search', [
    'controller' => 'company',
    'action' => 'search'
]);

$router->mount($api);

/**
 * 多国家模块路由
 */
foreach (['My', 'Id', 'Ph', 'Th', 'La'] as $country) {
    $router->add('/' . strtolower($country) . '/:params', [
        'module' => $country,
        'controller' => 'index',
        'action' => 'index',
        'params' => 1
    ]);
    
    $router->add('/' . strtolower($country) . '/:controller/:params', [
        'module' => $country,
        'controller' => 1,
        'action' => 'index',
        'params' => 2
    ]);
    
    $router->add('/' . strtolower($country) . '/:controller/:action/:params', [
        'module' => $country,
        'controller' => 1,
        'action' => 2,
        'params' => 3
    ]);
}

return $router;
