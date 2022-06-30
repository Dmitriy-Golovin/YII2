<?php

namespace app\modules\admin\controllers;

use Yii;
use app\modules\admin\models\form\QuizAlbumQuestionForm;
use app\models\QuizAlbum;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * QuizAlbumQuestionController implements the CRUD actions for QuizAlbumQuestion model.
 */
class QuizAlbumQuestionController extends AdminAbstractController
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
     * Creates a new QuizAlbumQuestion model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate($quizAlbumId)
    {
        $model = new QuizAlbumQuestionForm(['quizAlbumId' => $quizAlbumId]);
        $modelQuizAlbum = QuizAlbum::findOne($quizAlbumId);

        if ($model->load(Yii::$app->request->post())) {
            $answerList = json_decode($model->answerList);
            $model->save();
            $model->saveAnswerList($answerList);
            return $this->redirect(['albums/update', 'id' => $modelQuizAlbum->albumId]);
        }

        return $this->render('create', [
            'model' => $model,
            'modelQuizAlbum' => $modelQuizAlbum,
        ]);
    }

    /**
     * Updates an existing QuizAlbumQuestion model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id, $quizAlbumId)
    {
        $model = $this->findModel($id);
        $modelQuizAlbum = QuizAlbum::findOne($quizAlbumId);

        if ($model->load(Yii::$app->request->post())) {
            $answerList = json_decode($model->answerList);
            $model->save();
            $model->saveAnswerList($answerList);
            return $this->redirect(['albums/update', 'id' => $modelQuizAlbum->albumId]);
        }

        return $this->render('update', [
            'model' => $model,
            'modelQuizAlbum' => $modelQuizAlbum,
        ]);
    }

    /**
     * Deletes an existing QuizAlbumQuestion model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(Yii::$app->request->referrer);
    }

    /**
     * Finds the QuizAlbumQuestion model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return QuizAlbumQuestion the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = QuizAlbumQuestionForm::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
