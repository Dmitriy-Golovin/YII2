<?php

namespace app\modules\admin\controllers;

use Yii;
use app\models\QuizAlbum;
use app\models\Album;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * QuizAlbumController implements the CRUD actions for QuizAlbum model.
 */
class QuizAlbumController extends AdminAbstractController
{
    protected $manageActions = ['delete', 'create', 'update'];

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Creates a new QuizAlbum model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate($albumId)
    {
        $model = new QuizAlbum(['albumId' => $albumId]);
        $modelAlbum = Album::findOne($albumId);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['albums/update', 'id' => $albumId]);
        }

        return $this->render('create', [
            'model' => $model,
            'modelAlbum' => $modelAlbum,
        ]);
    }

    /**
     * Updates an existing QuizAlbum model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id, $albumId)
    {
        $model = $this->findModel($id);
        $modelAlbum = Album::findOne($albumId);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['albums/update', 'id' => $albumId]);
        }

        return $this->render('update', [
            'model' => $model,
            'modelAlbum' => $modelAlbum,
        ]);
    }

    /**
     * Deletes an existing QuizAlbum model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the QuizAlbum model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return QuizAlbum the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = QuizAlbum::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
