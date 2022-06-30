<?php

namespace app\controllers;

use app\components\AppStoreRedirectComponent;
use Yii;
use yii\web\Controller;

class AppController extends Controller
{
    public function actionIndex()
    {
        $uuid = Yii::$app->request->getQueryParam('uuid');

        $component = new AppStoreRedirectComponent($uuid);
        return $this->redirect($component->getUrl());
    }
}
