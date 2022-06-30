<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */

/* @var $model app\models\LoginForm */

use yii\bootstrap\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Login';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-login col-xs-6 col-xs-offset-3">
    <h1><?= Html::encode(Yii::t('app', 'Login')) ?></h1>

    <?php $form = ActiveForm::begin([
        'id' => 'login-form',
    ]); ?>

    <?= $form->field($model, 'email')->textInput(['autofocus' => true]) ?>

    <?= $form->field($model, 'password')->passwordInput() ?>

    <?= $form->field($model, 'rememberMe')->checkbox([]) ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Login Button'), ['class' => 'btn btn-primary', 'name' => 'login-button']) ?>
        <a href="<?= Url::to('/site/register') ?>" class="btn btn-link"><?= Yii::t('app', 'Register') ?></a>
    </div>

    <?php ActiveForm::end(); ?>

</div>
