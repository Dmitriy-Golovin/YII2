<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\QuizAlbum */
/* @var $modelAlbum app\models\Album */

$this->title = Yii::t('quiz-album', 'Update quiz') . ' ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('album', 'Albums'), 'url' => ['albums/index']];
$this->params['breadcrumbs'][] = ['label' => $modelAlbum->title, 'url' => ['albums/view', 'id' => $modelAlbum->id]];
$this->params['breadcrumbs'][] = ['label' => Yii::t('album', 'Update album') . ' ' . $modelAlbum->title, 'url' => ['albums/update', 'id' => $modelAlbum->id]];
$this->params['breadcrumbs'][] = $this->title;

?>

<div class="quiz-album-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
