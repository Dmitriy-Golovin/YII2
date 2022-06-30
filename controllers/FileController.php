<?php

namespace app\controllers;

use app\models\File;
use dosamigos\flysystem\AbstractFsComponent;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class FileController extends Controller
{
    /** @var AbstractFsComponent */
    protected $fs;

    public function init()
    {
        parent::init();

        $this->fs = Yii::$app->fs;
    }

    /**
     * @param $id
     * @return false|string
     * @throws NotFoundHttpException
     * @throws \yii\web\RangeNotSatisfiableHttpException
     */
    public function actionIndex($id)
    {
        $file = File::findOne($id);
        if ($file === null) throw new NotFoundHttpException();

        $mime = $this->fs->getMimetype($file->path);

        Yii::$app->response->sendStreamAsFile($this->fs->readStream($file->path), basename($file->path), [
            'mimeType' => $mime,
        ]);
    }
}
