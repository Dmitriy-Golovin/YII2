<?php

namespace app\modules\admin\controllers;

use app\components\StorageComponent;
use app\models\AlbumItem;
use app\models\Album;
use app\models\File;
use app\models\search\AlbumItem as AlbumItemSearch;
use app\modules\admin\models\form\AlbumItemForm;
use Yii;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;

/**
 * AlbumItemController implements the CRUD actions for AlbumItem model.
 */
class AlbumItemController extends AdminAbstractController
{

    protected $manageActions = ['create', 'update', 'delete', 'download', 'delete-mask', 'model-audio-download', 'model-support-file-download'];

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return array_merge(parent::behaviors(), [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                    'delete-mask' => ['GET'],
                ],
            ],
        ]);
    }

    /**
     * Lists all AlbumItem models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new AlbumItemSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single AlbumItem model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Deletes an existing AlbumItem model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     * @throws \Throwable
     * @throws \yii\db\StaleObjectException
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $albumId = $model->album->id;

        $model->delete();

        return $this->redirect(['albums/update', 'id' => $albumId]);
    }

    public function actionCreate($albumId)
    {
        $model = new AlbumItemForm();
        $model->scenario = AlbumItemForm::SCENARIO_CREATE;
        $modelAlbum = Album::findOne($albumId);

        return $this->saveModel($model, $modelAlbum, 'create');
    }

    public function actionUpdate($id)
    {
        $model = AlbumItemForm::findOne($id);
        $model->scenario = AlbumItemForm::SCENARIO_UPDATE;
        $modelAlbum = $model->album;

        return $this->saveModel($model, $modelAlbum, 'update');
    }

    protected function saveModel($model, $modelAlbum, string $view)
    {
        $model->album_id = $modelAlbum->id;

        if (\Yii::$app->request->isGet) {
            return $this->render($view, [
                'model' => $model,
                'modelAlbum' => $modelAlbum,
            ]);
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $model->saveItem();

            return $this->redirect(['albums/update', 'id' => $modelAlbum->id]);
        }
    }

    /**
     * Finds the AlbumItem model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return AlbumItem the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = AlbumItem::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('album-item', 'The requested page does not exist.'));
    }

    /**
     * @param $id
     * @return \yii\console\Response|\yii\web\Response
     * @throws NotFoundHttpException
     * @throws \yii\web\RangeNotSatisfiableHttpException
     */
    public function actionDownload($id)
    {
        $albumItem = AlbumItem::findOne($id);

        if (empty($albumItem)) {
            throw new NotFoundHttpException();
        }

        if ($albumItem->type === AlbumItem::TYPE_VIDEO) {
            $file = $albumItem->videoFile;
        }

        if ($albumItem->type === AlbumItem::TYPE_3D_MODEL) {
            $file = $albumItem->file3d;
        }

        if (empty($file)) {
            throw new NotFoundHttpException();
        }

        list(, $ext) = explode('.', $file->path, 2);

        return Yii::$app
            ->response
            ->sendStreamAsFile($file->getReadableStream(), "album-item-{$id}-file.${ext}", [
                'mimeType' => FileHelper::getMimeTypeByExtension($file->path)
            ]);
    }

    /**
     * Deletes an existing AlbumItem mask file.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     * @throws \Throwable
     * @throws \yii\db\StaleObjectException
     */
    public function actionDeleteMask($id)
    {
        $albumItem = AlbumItem::findOne($id);

        if (empty($albumItem) || empty($albumItem->maskFile)) {
            throw new NotFoundHttpException();
        }

        $albumItem->maskFile->delete();

        return $this->redirect(['albums/update', 'id' => $albumItem->album->id]);
    }

    protected function isAlbumItemAccessAllowed(AlbumItem $albumItem = null)
    {
        if (!$albumItem) {
            return false;
        }

        if (!$albumItem->picture_file_id) {
            return false;
        }

        return true;
    }

    /**
     * @param $id
     * @return \yii\console\Response|\yii\web\Response
     * @throws NotFoundHttpException
     * @throws \yii\web\RangeNotSatisfiableHttpException
     */
    public function actionModelAudioDownload($id)
    {
        $albumItem = AlbumItem::findOne($id);

        if (!$this->isAlbumItemAccessAllowed($albumItem)) {
            throw new NotFoundHttpException();
        }

        $file = $albumItem->audioFile;

        list(, $ext) = explode('.', $file->path, 2);

        return Yii::$app
            ->response
            ->sendStreamAsFile($albumItem->audioFile->getReadableStream(), "album-item-{$id}-audio.${ext}", [
                'mimeType' => FileHelper::getMimeTypeByExtension($file->path)
            ]);
    }

    public function actionModelSupportFileDownload($fileId)
    {
        $file = File::findOne($fileId);

        list(, $ext) = explode('.', $file->path, 2);

        return Yii::$app
            ->response
            ->sendStreamAsFile($file->getReadableStream(), "support-file-{$fileId}.${ext}", [
                'mimeType' => FileHelper::getMimeTypeByExtension($file->path)
            ]);
    }
}
