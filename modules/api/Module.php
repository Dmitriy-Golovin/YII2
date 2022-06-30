<?php

namespace app\modules\api;

use yii\base\BootstrapInterface;

class Module extends \yii\base\Module implements BootstrapInterface
{
    public $controllerNamespace = 'app\modules\api\controllers';

    public function bootstrap($app)
    {
        $app
            ->getUrlManager()
            ->addRules([
                'GET api/admin/v1/album-group' => 'api/admin/v1/album-group/index',
                'POST api/admin/v1/album-group' => 'api/admin/v1/album-group/create',
                'PUT,PATCH api/admin/v1/album-group/<albumGroupId:\d+>' => 'api/admin/v1/album-group/update',
                'DELETE api/admin/v1/album-group/<albumGroupId:\d+>' => 'api/admin/v1/album-group/delete',

                'GET api/admin/v1/album' => 'api/admin/v1/album/index',
                'POST api/admin/v1/album' => 'api/admin/v1/album/create',
                'PUT,PATCH api/admin/v1/album/<id:\d+>' => 'api/admin/v1/album/update',
                'DELETE api/admin/v1/album/<id:\d+>' => 'api/admin/v1/album/delete',


                'GET api/admin/v1/album/<albumId:\d+>/photo' => 'api/admin/v1/album/photo-index',
                'POST api/admin/v1/album/<albumId:\d+>/photo' => 'api/admin/v1/album/photo-create',
                'PUT,PATCH api/admin/v1/album/<albumId:\d+>/photo/<photoId:\d+>' => 'api/admin/v1/album/photo-update',
                'DELETE api/admin/v1/album/<albumId:\d+>/photo/<photoId:\d+>' => 'api/admin/v1/album/photo-delete',
                'POST api/admin/v1/album/<albumId:\d+>/photo/<photoId:\d+>/marker' => 'api/admin/v1/album/photo-update-marker',
                'POST api/admin/v1/album/<albumId:\d+>/photo/<photoId:\d+>/video' => 'api/admin/v1/album/photo-update-video',
            ])
        ;
    }


    public function init()
    {
        parent::init();
    }
}
