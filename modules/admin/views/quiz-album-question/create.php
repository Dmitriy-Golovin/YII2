<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\admin\model\form\QuizAlbumQuestionForm */
/* @var $modelQuizAlbum app\models\QuizAlbum */

$this->title = Yii::t('quiz-album', 'Add question');
$this->params['breadcrumbs'][] = ['label' => Yii::t('album', 'Albums'), 'url' => ['albums/index']];
$this->params['breadcrumbs'][] = ['label' => $modelQuizAlbum->album->title, 'url' => ['albums/view', 'id' => $modelQuizAlbum->albumId]];
$this->params['breadcrumbs'][] = ['label' => Yii::t('album', 'Update album') . ' ' . $modelQuizAlbum->album->title, 'url' => ['albums/update', 'id' => $modelQuizAlbum->albumId]];
$this->params['breadcrumbs'][] = $this->title;

?>
<div class="quiz-album-question-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
