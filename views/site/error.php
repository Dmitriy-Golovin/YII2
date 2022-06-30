<?php

/* @var $this yii\web\View */
/* @var $name string */
/* @var $message string */
/* @var $exception Exception */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = $name;
?>
<div class="site-error text-center">
    <h1><?= Html::encode(Yii::t('app', $this->title)) ?></h1>

    <div class="row">
        <div class="col-xs-12">
            <a class="btn btn-link" href="<?= Url::home(); ?>">Перейти на главную страницу</a>
        </div>
    </div>
</div>
