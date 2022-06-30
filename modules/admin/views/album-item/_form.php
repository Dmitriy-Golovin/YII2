<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\AlbumItem;
use app\widgets\PopoverModalOpenerWidget;
use app\widgets\UploadFile3dViewerWidget;
use kartik\file\FileInput;
use yii\helpers\Url;
use yii\web\View;

/* @var $this yii\web\View */
/* @var $model app\modules\admin\models\form\AlbumItemForm */
/* @var $form yii\widgets\ActiveForm */

$js = <<<JS

$(function() {
    let videoElement = $('#video'),
        videoMarkerPositionInputElement = $('#albumitemform-videomarkerposition'),
        canvas = document.createElement('canvas'),
        canvasContext = canvas.getContext('2d'),
        currentMarkerPosition = parseFloat('{$model->videoMarkerPosition}');

    function updateCanvas(e) {
        canvasContext.drawImage(e.target, 0, 0);
        $('#albumitemform-videomarker').val(canvas.toDataURL('image/png', 100));
        videoMarkerPositionInputElement.val(e.target.currentTime);
    }

    videoElement[0].addEventListener('loadeddata', function(e) {
        canvas.width = e.target.videoWidth;
        canvas.height = e.target.videoHeight;

        videoElement[0].currentTime = currentMarkerPosition > 0 ? currentMarkerPosition : 0 ;

        updateCanvas(e);
    });

    videoElement[0].addEventListener('seeked', updateCanvas);
    videoElement[0].addEventListener('pause', updateCanvas);
})
JS;

$this->registerJs($js, View::POS_READY);

$uploadMarkerHandler = <<<JS

$(function() {
  var uploadMarkerElement = document.querySelector('#albumitemform-markerofvideo')
    , uploadMarkerPreviewElement = document.querySelector('#upload-marker-video-preview')
    , videoContainerElement = document.querySelector('video')
    , videoHeight = videoContainerElement.videoHeight
    , videoWidth = videoContainerElement.videoWidth
    , videoAspectRatio = videoHeight / videoWidth
  ;

  uploadMarkerElement.addEventListener('change', function(e) {
    var file = e.target.files[0];
    var imageType = /image.*/;

    if (file.type.match(imageType)) {
      var reader = new FileReader();

      reader.onload = function(e) {
        uploadMarkerPreviewElement.src = reader.result;
      }

      reader.readAsDataURL(file);
    } else {
      alert('not implemented');
      // fileDisplayArea.innerHTML = "File not supported!"
    }
  });
});

$(function() {
  var uploadMarkerElement = document.querySelector('#albumitemform-markerofmodel3d')
    , uploadMarkerPreviewElement = document.querySelector('#upload-marker-model3d-preview')
    , videoContainerElement = document.querySelector('video');

  uploadMarkerElement.addEventListener('change', function(e) {
    var file = e.target.files[0];
    var imageType = /image.*/;

    if (file.type.match(imageType)) {
      var reader = new FileReader();

      reader.onload = function(e) {
        uploadMarkerPreviewElement.src = reader.result;
      }

      reader.readAsDataURL(file);
    } else {
      alert('not implemented');
      // fileDisplayArea.innerHTML = "File not supported!"
    }
  });
});

JS;

$this->registerJs($uploadMarkerHandler, View::POS_READY);

?>

<div class="album-item-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'type')->dropDownList(AlbumItem::typelabels(), ['id' => 'album-item-type'])->label(Yii::t('album', 'Type')) ?>

    <div id="video-fields">

        <label><?= PopoverModalOpenerWidget::widget(['modalId' => 'album_video_modal']) . Yii::t('album', 'Video') ?></label>
        <?= $form->field($model, 'video')->widget(FileInput::classname(), [
            'options' => ['accept' => '*', 'id' => 'video-field'],
            'pluginOptions' => [
                // 'allowedFileExtensions' => ['mp4'],
                'showPreview' => false,
                'showCaption' => true,
                'showRemove' => true,
                'showUpload' => false,
            ],
        ])->label(false); ?>

        <div class="form-group <?= (empty($model->videoFile)) ? 'not-active' : '' ?>" id="video-marker-container">
            <label class="control-label"><?= PopoverModalOpenerWidget::widget(['modalId' => 'album_marker_modal'])?><?= Yii::t('album', 'Marker For Print') ?></label>
            
            <ul class="nav nav-tabs" role="tablist">
                <li role="presentation" class="active">
                    <a href="#marker-choose-from-video" aria-controls="marker-choose-from-video" role="tab"
                       data-toggle="tab"><?= Yii::t('album', 'Marker From Video') ?></a>
                </li>
                <li role="presentation" class="">
                    <a href="#marker-upload" aria-controls="marker-upload" role="tab"
                       data-toggle="tab"><?= Yii::t('album',
                            'Upload Marker') ?></a>
                </li>
            </ul>

            <div class="tab-content">
                <div role="tabpanel" class="tab-pane active" id="marker-choose-from-video">
                    <video id="video" controls style="width: 100%" src="<?= $model->videoFile ? $model->videoFile->getUrl() : '' ?>"></video>
                </div>

                <div role="tabpanel" class="tab-pane" id="marker-upload">
                    <img id="upload-marker-video-preview" class="img-responsive" src="">
                    <?= $form->field($model, 'markerOfVideo')->fileInput()->label(false) ?>
                </div>
            </div>

            <div class="row <?= $model->isNewRecord ? 'not-active' : '' ?>">
                <div class="col-xs-12 text-center">
                    <a href="<?= Url::to(['image-downloader/album-item', 'id' => $model->id]) ?>" target="_blank"
                       class="btn btn-default btn-sm"><?= Yii::t('common', 'Download marker') ?></a>
                </div>
            </div>

            <?= $form->field($model, 'videoMarker')->hiddenInput()->label(false) ?>
            <?= $form->field($model, 'videoMarkerPosition')->hiddenInput()->label(false) ?>

        </div>

        <?= $form->field($model, 'has_alpha')->checkbox() ?>

        <?= $form->field($model, 'mask')->widget(FileInput::classname(), [
            'options' => ['accept' => 'image/*'],
            'pluginOptions' => [
                'allowedFileExtensions' => ['png', 'jpg', 'jpeg'],
                'showPreview' => false,
                'showCaption' => true,
                'showRemove' => true,
                'showUpload' => false,
            ],
        ]); ?>

    </div>

    <div id="model3d-fields">

        <label><?= PopoverModalOpenerWidget::widget(['modalId' => 'album_model3d_modal']) . Yii::t('album', 'Model 3D') ?></label>
        <?= $form->field($model, 'model3d')->widget(FileInput::classname(), [
            'options' => ['accept' => '*', 'id' => 'model3d-field'],
            'pluginOptions' => [
                'allowedFileExtensions' => ['obj', 'dae'],
                'showPreview' => false,
                'showCaption' => true,
                'showRemove' => true,
                'showUpload' => false,
            ],
        ])->label(false); ?>

        <label class="control-label"><?= PopoverModalOpenerWidget::widget(['modalId' => 'album_marker_modal'])?><?= Yii::t('album', 'Marker For Print') ?></label>

        <?= $form->field($model, 'markerOfModel3d')->widget(FileInput::classname(), [
            'options' => ['id' => 'albumitemform-markerofmodel3d'],
            'pluginOptions' => [
                // 'allowedFileExtensions' => ['png', 'jpg', 'jpeg'],
                'showPreview' => false,
                'showCaption' => true,
                'showRemove' => true,
                'showUpload' => false,
            ],
        ])->label(false); ?>

        <img id="upload-marker-model3d-preview" class="img-responsive" src="<?= empty($model->pictureFile) ? '' : $model->pictureFile->getUrl() ?>">

        <div class="row <?= empty($model->pictureFile) ? 'not-active' : '' ?>" style="margin-bottom: 15px;">
            <div class="col-xs-12 text-center">
                <a href="<?= Url::to(['image-downloader/album-item', 'id' => $model->id]) ?>" target="_blank"
                   class="btn btn-default btn-sm"><?= Yii::t('common', 'Download marker') ?></a>
            </div>
        </div>

        <?= $form->field($model, 'animated')->checkbox() ?>

        <?= $form->field($model, 'rotationX')->textinput() ?>

        <?= $form->field($model, 'rotationY')->textinput() ?>

        <?= $form->field($model, 'rotationZ')->textinput() ?>

        <?= $form->field($model, 'scale')->textinput() ?>
        
        <!-- <?= $form->field($model, 'format')->dropDownList(['data' => AlbumItem::formatLabels()]) ?> -->

        <?= $form->field($model, 'audio')->widget(FileInput::classname(), [
            'options' => ['id' => 'audio-field'],
            'pluginOptions' => [
                // 'allowedFileExtensions' => ['png', 'jpg', 'jpeg'],
                'showPreview' => false,
                'showCaption' => true,
                'showRemove' => true,
                'showUpload' => false,
            ],
        ]); ?>

        <?= $form->field($model, 'supportingFiles[]')->widget(FileInput::classname(), [
            'options' => [
                'accept' => '*',
                // 'allowedFileExtensions' => ['png', 'jpg', 'jpeg', 'mtl'],
                'id' => 'supporting-files-field',
                'multiple' => true,
            ],
            'pluginOptions' => [
                'showPreview' => false,
                'showCaption' => true,
                'showRemove' => true,
                'showUpload' => false,
            ],
        ]); ?>

    </div>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<?= $this->render('/popover/_modal', [
    'code' => 'album_video',
    'modalId' => 'album_video_modal'
])?>

<?= $this->render('/popover/_modal', [
    'code' => 'album_model3d',
    'modalId' => 'album_model3d_modal'
])?>

<?= $this->render('/popover/_modal', [
    'code' => 'album_marker',
    'modalId' => 'album_marker_modal'
])?>

<?php

$js = <<<JS
    let typeField = $('#album-item-type'),
        videoInput = $('#video-field'),
        model3dInput = $('#model3d-field'),
        videoMarkerContainer = $('#video-marker-container'),
        model3dMarkerContainer = $('#model3d-marker-container'),
        videoEl = $('#video'),
        form = $('#w0');

    showContentByType();

    videoInput.on('change', function() {
        let file = videoInput[0].files[0];

        if (file) {
            videoMarkerContainer.removeClass('not-active');
            videoEl.attr('src', URL.createObjectURL(file))
        }
    })

    /*model3dInput.on('change', function() {
        let file = model3dInput[0].files[0];

        if (file) {
            model3dMarkerContainer.removeClass('not-active');
            videoEl.attr('src', URL.createObjectURL(file))
        }
    })*/

    typeField.on('change', function() {
        showContentByType();
    })

    videoInput.on('click', function() {
        videoInput.closest('.form-group').find('.help-block').html('');
        videoInput.closest('.form-group').removeClass('has-error')
    })

    model3dInput.on('click', function() {
        model3dInput.closest('.form-group').find('.help-block').html('');
        model3dInput.closest('.form-group').removeClass('has-error')
    })

    function showContentByType() {
        if (typeField.val() === 'video') {
            $('#video-fields').show();
            $('#model3d-fields').hide();
        }

        if (typeField.val() === 'model3d') {
            $('#video-fields').hide();
            $('#model3d-fields').show();
        }
    }
JS;

$this->registerJs($js, \yii\web\View::POS_READY);

?>