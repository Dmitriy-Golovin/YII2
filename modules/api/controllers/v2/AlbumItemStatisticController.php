<?php

namespace app\modules\api\controllers\v2;

use yii\web\Controller;
use yii\web\Response;
use yii\helpers\BaseVarDumper;
use Yii;
use app\common\helpers\ModelHelper;
use yii\base\ErrorException;
use app\modules\api\models\request\AlbumItemStatisticRequest;
use app\modules\api\models\request\AlbumItemMarkerStatisticRequest;

class AlbumItemStatisticController extends Controller
{
    /**
     * @param $action
     * @return bool
     * @throws \yii\web\BadRequestHttpException
     */
    public function beforeAction($action)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        return parent::beforeAction($action);
    }

    public function afterAction($action, $result)
    {
        Yii::info(sprintf(
            'action: %s; args=%s; resp: %s',
            $action->id,
            Yii::$app->request->queryString,
            BaseVarDumper::dumpAsString($result)
        ), 'api');
        return parent::afterAction($action, $result);
    }

    public function actionSave($id)
    {
        $time = Yii::$app->request->getQueryParam('time');
        $hash = Yii::$app->request->getQueryParam('hash');
        
        if ($time === null || $hash === null) {
            Yii::$app->response->statusCode = 400;
            return [
                'error' => 'Bad request'
            ];
        }

        if (time() - 60 > (int) $time) {
            Yii::$app->response->statusCode = 403;

            return [
                'error' => 'Доступ запрещен',
            ];
        }

        $token = strtr('time={time}:albumId={albumId}:{salt}', [
            '{time}' => $time,
            '{albumId}' => $id,
            '{salt}' => Yii::$app->params['salt'],
        ]);

        if (md5($token) !== $hash) {

            $token = strtr('time={time}:albumId={albumId}:{salt}', [
                '{time}' => $time,
                '{albumId}' => urldecode($id),
                '{salt}' => Yii::$app->params['salt'],
            ]);

            if (md5($token) !== $hash) {
                Yii::$app->response->statusCode = 403;

                return [
                    'error' => 'Доступ запрещен',
                ];
            }
        }

        $model = new AlbumItemStatisticRequest();
        $model->load(\Yii::$app->request->getQueryParams(), '');
        
        if ($model->validate() && $model->save()) {
            return $model->getResponseData();
        } else {
            Yii::$app->response->statusCode = 400;

            return [
                'error' => ModelHelper::getError($model)
            ];
        }
    }

    public function actionMarkerView($id)
    {
        $time = Yii::$app->request->getQueryParam('time');
        $hash = Yii::$app->request->getQueryParam('hash');
        
        if ($time === null || $hash === null) {
            Yii::$app->response->statusCode = 400;
            return [
                'error' => 'Bad request'
            ];
        }

        if (time() - 60 > (int) $time) {
            Yii::$app->response->statusCode = 403;

            return [
                'error' => 'Доступ запрещен',
            ];
        }

        $token = strtr('time={time}:albumId={albumId}:{salt}', [
            '{time}' => $time,
            '{albumId}' => $id,
            '{salt}' => Yii::$app->params['salt'],
        ]);

        if (md5($token) !== $hash) {

            $token = strtr('time={time}:albumId={albumId}:{salt}', [
                '{time}' => $time,
                '{albumId}' => urldecode($id),
                '{salt}' => Yii::$app->params['salt'],
            ]);

            if (md5($token) !== $hash) {
                Yii::$app->response->statusCode = 403;

                return [
                    'error' => 'Доступ запрещен',
                ];
            }
        }

        $model = new AlbumItemMarkerStatisticRequest();
        $model->load(\Yii::$app->request->getQueryParams(), '');
        
        if ($model->validate() && $model->save()) {
            return $model->getResponseData();
        } else {
            Yii::$app->response->statusCode = 400;

            return [
                'error' => ModelHelper::getError($model)
            ];
        }
    }
}