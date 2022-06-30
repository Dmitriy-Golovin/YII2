<?php

namespace app\modules\api\controllers\v2;

use app\components\AlbumViewComponent;
use app\models\Album;
use app\models\AlbumItem;
use Yii;
use yii\helpers\ArrayHelper;
use yii\helpers\BaseVarDumper;
use yii\helpers\Url;
use yii\web\Controller;
use yii\web\Response;
use app\modules\api\models\request\AlbumLinkStatisticRequest;
use app\modules\api\models\request\QuizAnswerSaveRequest;
use app\common\helpers\ModelHelper;

class AlbumController extends Controller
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


    /**
     * @param $contentId int albumItemId
     * @return array|void
     */
    public function actionDownloaded($contentId)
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

        $token = strtr('time={time}:contentId={contentId}:{salt}', [
            '{time}' => $time,
            '{contentId}' => $contentId,
            '{salt}' => Yii::$app->params['salt'],
        ]);

        if (md5($token) !== $hash) {

            $token = strtr('time={time}:albumId={albumId}:{salt}', [
                '{time}' => $time,
                '{albumId}' => urldecode($contentId),
                '{salt}' => Yii::$app->params['salt'],
            ]);

            if (md5($token) !== $hash) {
                Yii::$app->response->statusCode = 403;

                return [
                    'error' => 'Доступ запрещен',
                ];
            }
        }

        $albumItem = AlbumItem::findOne($contentId);
        if (!$albumItem) {
            Yii::$app->response->statusCode = 404;

            return [
                'error' => 'Not found'
            ];
        }

        $album = $albumItem->album;

        if (!$album->isActive()) {
            Yii::$app->response->statusCode = 404;

            return [
                'error' => 'Album not published',
            ];
        }

        $albumViewComponent = new AlbumViewComponent();

        return [
            'success' => $albumViewComponent->setAlbumItemAsDownloaded($contentId)
        ];
    }

    public function actionLinks($id)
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

        $qrQuery = parse_url(urldecode($id), PHP_URL_QUERY);
        $query = [];
        parse_str($qrQuery, $query);

        $album = null;
        if (!empty($query)) {
            $id = ArrayHelper::getValue($query, 'uuid');
            $album = Album::find()->whereQrCode($id)->one();
        } else if (strpos($id, '-') !== false) {
            $album = Album::find()->whereQrCode($id)->one();
        } else {
            $album = Album::findOne($id);
        }

        if (!$album) {
            Yii::$app->response->statusCode = 404;

            return [
                'error' => 'Not found'
            ];
        }

        if ($album->isInactive()) {
            Yii::$app->response->statusCode = 404;

            return [
                'error' => 'Album not published',
            ];
        }

        return [
            'site' => $album->site,
            'phone' => $album->phone,
            'ig' => $album->ig,
            'vk' => $album->vk,
            'tg' => $album->tg,
            'fb' => $album->fb,
            'whats_app' => $album->whats_app,
        ];
    }

    public function actionIndex($id)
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

        $qrQuery = parse_url(urldecode($id), PHP_URL_QUERY);
        $query = [];
        parse_str($qrQuery, $query);

        $album = null;
        if (!empty($query)) {
            $id = ArrayHelper::getValue($query, 'uuid');
            $album = Album::find()->whereQrCode($id)->one();
        } else if (strpos($id, '-') !== false) {
            $album = Album::find()->whereQrCode($id)->one();
        } else {
            $album = Album::findOne($id);
        }

        if (!$album) {
            Yii::$app->response->statusCode = 404;

            return [
                'error' => 'Not found'
            ];
        }

        if ($album->isInactive()) {
            Yii::$app->response->statusCode = 404;

            return [
                'error' => 'Album not published',
            ];
        }

        $albumViewComponent = new AlbumViewComponent();
        $albumViewCount = $albumViewComponent->getAlbumViewsCount($album->id);

        if ($albumViewCount > $album->views_count_limit && $album->isActiveViewsLimit === Album::ACTIVE_VIEWS_LIMIT) {
            Yii::$app->response->statusCode = 403;

            return [
                'error' => 'Превышен лимит скачиваний',
            ];
        }

        // $albumViewComponent->setAlbumItemAsDownloaded($album->id);

        $result = [];
        $result['contentList'] = array_map(function(AlbumItem $model) {
            $result = [];
            $result['contentId'] = $model->id;
            $result['cover'] = !empty($model->picture_file_id) ? Url::to($model->pictureFile->getUrl(), true) : '';
            $result['type'] = !empty($model->type) ? $model->type : '';
            $result['video_info'] = null;
            $result['model_info'] = null;

            if ($model->type === AlbumItem::TYPE_VIDEO) {
                $videoInfo['url'] = !empty($model->videoFile) ? Url::to($model->videoFile->getUrl(), true) : '';
                $videoInfo['mask_url'] = !empty($model->maskFile) ? Url::to($model->maskFile->getUrl(), true) : '';
                $videoInfo['hasAlphaChannel'] = (boolean) $model->has_alpha;

                $result['video_info'] = $videoInfo;
            }

            if ($model->type === AlbumItem::TYPE_3D_MODEL) {
                $modelInfo['url'] = !empty($model->file3d) ? Url::to($model->file3d->getUrl(), true) : '';
                $modelInfo['original_name'] = !empty($model->file3d->originalName) ? $model->file3d->originalName : '';
                $modelInfo['format'] = !empty($model->file3d) ? $model->getFormat3dModel() : '';
                $modelInfo['animated'] = (boolean) $model->animated;
                $modelInfo['files'] = $model->getSupportingFileList();
                $modelInfo['rotation'] = $model->getRotation();
                $modelInfo['scale'] = !empty($model->scale) ? $model->scale : 1;
                $modelInfo['audio'] = !empty($model->audioFile) ? Url::to($model->audioFile->getUrl(), true) : '';

                $result['model_info'] = $modelInfo;
            }

            return $result;
        }, $album->albumItems);

        $result['quizAvailable'] = $album->isQuizAvailable();

        return $result;
    }

    public function actionClickByLink($albumId)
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
            '{albumId}' => $albumId,
            '{salt}' => Yii::$app->params['salt'],
        ]);

        if (md5($token) !== $hash) {
            $token = strtr('time={time}:albumId={albumId}:{salt}', [
                '{time}' => $time,
                '{albumId}' => urldecode($albumId),
                '{salt}' => Yii::$app->params['salt'],
            ]);

            if (md5($token) !== $hash) {
                Yii::$app->response->statusCode = 403;

                return [
                    'error' => 'Доступ запрещен',
                ];
            }
        }

        $model = new AlbumLinkStatisticRequest();
        $model->load(\Yii::$app->request->getQueryParams(), '');

        if ($model->validate() && $model->save()) {
            return $model->getResponseData();
        } else {
            Yii::$app->response->statusCode = 404;

            return [
                'error' => ModelHelper::getError($model)
            ];
        }
    }

    public function actionGetQuiz($albumId)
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
            '{albumId}' => $albumId,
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

        $qrQuery = parse_url(urldecode($albumId), PHP_URL_QUERY);
        $query = [];
        parse_str($qrQuery, $query);

        $album = null;
        if (!empty($query)) {
            $albumId = ArrayHelper::getValue($query, 'uuid');
            $album = Album::find()->whereQrCode($albumId)->one();
        } else if (strpos($albumId, '-') !== false) {
            $album = Album::find()->whereQrCode($albumId)->one();
        } else {
            $album = Album::findOne($albumId);
        }

        if (!$album) {
            Yii::$app->response->statusCode = 404;

            return [
                'error' => 'Not found'
            ];
        }

        if ($album->isInactive()) {
            Yii::$app->response->statusCode = 404;

            return [
                'error' => 'Album not published',
            ];
        }

        if (!$album->isQuizAvailable()) {
            return [
                'error' => 'Quiz not found',
            ];
        }

        $quizAlbum = $album->getQuizAlbums()->one();

        return $quizAlbum->getContent();
    }

    public function actionQuizAnswerSave($albumId)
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
            '{albumId}' => $albumId,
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

        $model = new QuizAnswerSaveRequest();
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
