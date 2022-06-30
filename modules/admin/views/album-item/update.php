<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\admin\models\form\AlbumItemForm */
/* @var $modelAlbum app\models\Album */

$this->title = Yii::t('album', 'Update Album Item') . ' ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('album', 'Albums'), 'url' => ['/admin/albums/index']];
$this->params['breadcrumbs'][] = ['label' => $modelAlbum->title, 'url' => ['/admin/albums/view', 'id' => $modelAlbum->id]];
$this->params['breadcrumbs'][] = ['label' => Yii::t('album', 'Update album') . ' ' . $modelAlbum->title, 'url' => ['/admin/albums/update', 'id' => $modelAlbum->id]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="album-item-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
