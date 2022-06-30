<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */

/* @var $model app\models\RegisterForm */

use himiklab\yii2\recaptcha\ReCaptcha2;
use himiklab\yii2\recaptcha\ReCaptcha3;
use yii\bootstrap\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = Yii::t('app', 'Register');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-register col-xs-6 col-xs-offset-3">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php $form = ActiveForm::begin([
        'id' => 'register-form',
    ]); ?>

    <?= $form->field($model, 'title')->textInput(['autofocus' => true]) ?>
    <?= $form->field($model, 'email')->textInput() ?>
    <?= $form->field($model->partnerModel, 'companyAddress')->textarea() ?>
    <?= $form->field($model->partnerModel, 'contactPhone')->textInput() ?>
    <?= $form->field($model->partnerModel, 'companyOGRN')->textInput() ?>
    <?= $form->field($model->partnerModel, 'companyCity')->textInput() ?>

    <?= $form->field($model, 'password')->passwordInput() ?>

    <?= $form->field($model, 'reCaptcha')->widget(ReCaptcha3::class, [
        'siteKey' => '6LcyEuMUAAAAAHuj7AJeKfi6L7uKunKKv_-e5mQ6',
    ])->label(false) ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Register'), ['class' => 'btn btn-primary', 'name' => 'register-button']) ?>
        <a href="<?= Url::to('/site/login') ?>" class="btn btn-link"><?= Yii::t('app', 'Login Button') ?></a>
    </div>

    <?php ActiveForm::end(); ?>

</div>
