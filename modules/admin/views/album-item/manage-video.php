<?php

use app\modules\admin\models\form\AlbumItemForm;
use app\widgets\PopoverModalOpenerWidget;
use dosamigos\fileupload\FileUpload;
use kartik\form\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model AlbumItemForm */


$this->title = Yii::t('album', 'Step 1: ' . ($model->model->isNewRecord ? 'Create' : 'Edit') . ' Video');
$this->params['breadcrumbs'][] = ['label' => $model->album->title, 'url' => ['albums/update', 'id' => $model->albumId]];
$this->params['breadcrumbs'][] = $this->title;

$fileUploadProgressEventHandler = "
function (e, data) {
    var progress = parseInt(data.loaded / data.total * 100, 10);
    $('#uploader__state-uploaded').addClass('hidden');
    $('#uploader__state-error').addClass('hidden');

    $('#uploader__state-uploading').removeClass('hidden');
    $('#file-upload-progress .progress-bar').text(progress + ' %');

}
";

$fileUploadDoneEventHandler = "
function(e, data) {
    $('#file-upload-progress').addClass('hidden');
    $('#uploader__state-uploading').addClass('hidden');
    $('#uploader__state-uploaded').removeClass('hidden');

    $('#albumitemform-uploadedfile').val(JSON.stringify(data.result));
    $('#submit-button').removeAttr('disabled');
}
";

$fileUploadFailEventHandler = "
function(e, data) {
    $('#submit-button').attr('disabled', 'disabled');
    $('#file-upload-progress .progress-bar').addClass('hidden');
    $('#uploader__state-uploading').addClass('hidden');
    $('#uploader__state-error').removeClass('hidden');
}
";

$fileUploadAddEventHandler = "
function(e, data) {

    var acceptFileTypes = /(\.|\/)(mp4|fbx|gltf)$/i;

    for (var i in data.files) {
        var file = data.files[i];
        if (!acceptFileTypes.test(file.name)) {
            e.stopPropagation();
            e.preventDefault();

            $('#file-info-container').removeClass('hidden');
            $('#uploader__state-error').removeClass('hidden');
            $('#file-upload-progress').addClass('hidden');
            $('#uploader__state-uploaded').addClass('hidden');
            return ;
        }
    }

    $('#submit-button').attr('disabled', 'disabled');
    $('#file-info-container').removeClass('hidden');
    $('#file-upload-progress').removeClass('hidden');
    $('#uploader__filename').text(data.files[0].name);
}
";

$js = <<<JS
$.widget('blueimp.fileupload', $.blueimp.fileupload, {

    options: {
        acceptFileTypes: /(\.|\/)(mp4|fbx|gltf)$/i,
        processQueue: {
            action: 'validate',
            acceptFileTypes: '@',
            disabled: '@disableValidation'
        }
    },

    processActions: {

        validate: function (data, options) {
            debugger;
            if (options.disabled) {
                return data;
            }
            var dfd = $.Deferred(),
                file = data.files[data.index];
            if (!options.acceptFileTypes.test(file.type)) {
                file.error = 'Invalid file type.';
                dfd.rejectWith(this, [data]);
            } else {
                dfd.resolveWith(this, [data]);
            }
            return dfd.promise();
        }

    }

});
JS;

$this->registerJs($js, \yii\web\View::POS_END)


?>
<div class="album-item-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="album-item-form">

        <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>
        <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
        <?= $form->field($model, 'hasAlpha')->checkbox() ?>
        <?= $form->field($model, 'uploadedFile')->hiddenInput()->label(false) ?>

        <div class="form-group required">
            <label class="control-label has-star"><?= PopoverModalOpenerWidget::widget(['modalId' => 'album_video_modal'])?><?= Yii::t('album', 'Video') ?></label><br>
            <?= FileUpload::widget([
                'model' => $model,
                'attribute' => 'video',
                'url' => ['upload', 'albumId' => $model->albumId], // your url, this is just for demo purposes,
                'options' => ['accept' => '*'],
                'clientOptions' => [
                    'acceptFileTypes' => '/(\.|\/)(mp4|fbx|gltf)$/i',
                ],
                'clientEvents' => [
                    'fileuploadadd' => $fileUploadAddEventHandler,
                    'fileuploadfail' => $fileUploadFailEventHandler,
                    'fileuploadprogressall' => $fileUploadProgressEventHandler,
                    'fileuploaddone' => $fileUploadDoneEventHandler
                ],
            ]); ?>
        </div>
        <div id="file-info-container" class="hidden">
            <div class="row">
                <div class="col-xs-6">
                    <div class="alert alert-info hidden" id="uploader__state-uploading">
                        <?= Yii::t('album', 'Uploading File') ?>
                    </div>

                    <div class="alert alert-success hidden" id="uploader__state-uploaded">
                        <?= Yii::t('album', 'File Uploaded') ?>
                    </div>

                    <div class="alert alert-danger hidden" id="uploader__state-error">
                        <?= Yii::t('album', 'Can not upload file') ?>
                    </div>

                    <?= Yii::t('album', 'File') ?>: <strong id="uploader__filename">filename.mp4</strong>

                    <div id="file-upload-progress" class="progress" style="margin-top: 5px;">
                        <div class="progress-bar active progress-bar-striped" role="progressbar" aria-valuenow="0"
                             aria-valuemin="0"
                             aria-valuemax="100"
                             style="width: 100%;">
                            0%
                        </div>
                    </div>


                </div>
            </div>
        </div>

        <div class="form-group submit">
            <?= Html::submitButton(Yii::t('album', 'Go to edit marker'), [
                'class' => 'btn btn-success',
                'id' => 'submit-button',
                'disabled' => 'disabled',
            ]) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>

    <?php if (!$model->model->isNewRecord): ?>
        <h1><a href="<?= Url::to([
                'album-item/manage-marker',
                'itemId' => $model->model->id
            ]) ?>"><?= Html::encode(Yii::t('album', 'Step 2: Edit Marker')) ?></a></h1>
    <?php endif; ?>

</div>

<?= $this->render('/popover/_modal', [
    'code' => 'album_video',
    'modalId' => 'album_video_modal'
])?>

