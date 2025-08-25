<?php

/**
 * 马来西亚模块配置
 * 
 * @author AI
 * @description 招聘平台马来西亚业务模块配置，支持多语言和本地化功能
 */

namespace Multiple\My;

use Phalcon\Loader;
use Phalcon\Mvc\View;
use Phalcon\Mvc\ModuleDefinitionInterface;

class Module implements ModuleDefinitionInterface
{
    /**
     * 注册自动加载器
     */
    public function registerAutoloaders()
    {
        $loader = new Loader();

        $loader->registerNamespaces([
            'Multiple\My\Controllers' => __DIR__ . '/controllers/',
            'Multiple\My\Services'    => __DIR__ . '/services/',
            'Multiple\My\Library'     => __DIR__ . '/library/',
        ]);

        $loader->register();
    }

    /**
     * 注册服务
     */
    public function registerServices($di)
    {
        // 设置视图组件
        $di->set('view', function () {
            $view = new View();
            $view->setViewsDir(__DIR__ . '/views/');
            return $view;
        });

        // 注册模块特定的服务
        $di->setShared('authService', function () {
            return new \Multiple\My\Services\AuthService();
        });

        $di->setShared('resumeService', function () {
            return new \Multiple\My\Services\ResumeService();
        });

        $di->setShared('companyService', function () {
            return new \Multiple\My\Services\CompanyService();
        });

        // 注册仓储服务
        $di->setShared('userRepository', function () {
            return new \BaseRepository('Users');
        });

        $di->setShared('resumeRepository', function () {
            return new \BaseRepository('Resumes');
        });

        $di->setShared('companyRepository', function () {
            return new \BaseRepository('CompanyProfiles');
        });
    }
}
