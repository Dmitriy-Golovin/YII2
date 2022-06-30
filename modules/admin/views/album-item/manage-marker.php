<?php

use app\modules\admin\models\form\AlbumItemForm;
use app\widgets\PopoverModalOpenerWidget;
use kartik\form\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\View;

/* @var $this yii\web\View */
/* @var $model app\models\AlbumItem */
/* @var $this yii\web\View */
/* @var $model AlbumItemForm */
/* @var $form \yii\widgets\ActiveForm */


$this->title = Yii::t('album', 'Step 2: Edit Marker');
$this->params['breadcrumbs'][] = [
    'label' => $model->album->title,
    'url' => ['albums/update', 'id' => $model->albumId]
];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="album-item-update">

    <h1><a href="<?= Url::to([
            'album-item/manage-video',
            'itemId' => $model->model->id,
            'albumId' => $model->albumId
        ]) ?>"><?= Html::encode(Yii::t('album', 'Step 1: Edit Video')) ?></a></h1>

    <h1><?= Html::encode($this->title) ?></h1>

    <?php

    $js = <<<JS
$(function() {
  var videoElement = $('#video')
  , videoMarkerPositionInputElement = $('#albumitemform-videomarkerposition')
  , canvas = document.createElement('canvas')
  , canvasContext = canvas.getContext('2d')
  , currentMarkerPosition = parseFloat('{$model->model->videoMarkerPosition}')
  ;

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
  var uploadMarkerElement = document.querySelector('#albumitemform-marker')
    , uploadMarkerPreviewElement = document.querySelector('#upload-marker-preview')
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


JS;

    $this->registerJs($uploadMarkerHandler, View::POS_READY);
    ?>

    <div class="album-item-form">

        <?php $form = ActiveForm::begin([
            'id' => 'album-item-form',
            'options' => ['enctype' => 'multipart/form-data']
        ]); ?>
        <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

        <?php
        $isVideo = $model->model->videoFile->isVideo();
        ?>

        <div class="form-group">
            <label class="control-label"><?= PopoverModalOpenerWidget::widget(['modalId' => 'album_marker_modal'])?><?= Yii::t('album', 'Marker For Print') ?></label>

            <ul class="nav nav-tabs" role="tablist">
                <?php if ($isVideo): ?>
                <li role="presentation" class="<?= !$model->model->is_marker_uploaded ? 'active' : '' ?>">
                    <a href="#marker-choose-from-video" aria-controls="marker-choose-from-video" role="tab"
                       data-toggle="tab"><?= Yii::t('album', 'Marker From Video') ?></a>
                </li>
                <?php endif ?>
                <li role="presentation" class="<?= $model->model->is_marker_uploaded || !$isVideo ? 'active' : '' ?>">
                    <a href="#marker-upload" aria-controls="marker-upload" role="tab"
                       data-toggle="tab"><?= Yii::t('album',
                            'Upload Marker') ?></a>
                </li>
            </ul>

            <div class="tab-content">
                <?php if ($isVideo): ?>
                <div role="tabpanel" class="tab-pane <?= !$model->model->is_marker_uploaded ? 'active' : '' ?>"
                     id="marker-choose-from-video">
                    <video id="video" controls style="width: 100%"
                           src="<?= $model->model->videoFile->getUrl() ?>"></video>
                </div>
                <?php endif ?>
                <div role="tabpanel" class="tab-pane <?= $model->model->is_marker_uploaded || !$isVideo ? 'active' : '' ?>"
                     id="marker-upload">
                    <img id="upload-marker-preview" class="img-responsive"
                         src="<?= $model->model->picture_file_id && $model->model->is_marker_uploaded ? $model->model->pictureFile->getUrl() : '' ?>">
                    <?= $form->field($model, 'marker')->fileInput()->label(false) ?>
                </div>
            </div>

            <?php if ($model->model->picture_file_id): ?>
                <div class="row">
                    <div class="col-xs-12 text-center">
                        <a href="<?= Url::to(['image-downloader/album-item', 'id' => $model->id]) ?>" target="_blank"
                           class="btn btn-default btn-sm"><?= Yii::t('common', 'Download marker') ?></a>
                    </div>
                </div>
            <?php endif ?>
        </div>

        <?= $form->field($model, 'videoMarker')->hiddenInput()->label(false) ?>
        <?= $form->field($model, 'videoMarkerPosition')->hiddenInput()->label(false) ?>

        <div class="panel panel-default">
            <div class="panel-heading"><?= Yii::t('album', 'Mask') ?></div>
            <div class="panel-body">
                <?php if ($model->model->mask_file_id): ?>
                    <div class="col-xs-12">
                        <img id="upload-mask-preview" class="img-responsive"
                             src="<?= $model->model->mask_file_id ? $model->model->maskFile->getUrl() : '' ?>">
                    </div>
                <?php endif ?>

                <?= $form->field($model, 'mask')->fileInput() ?>
            </div>
        </div>

        <div class="form-group">
            <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>

</div>


<?= $this->render('/popover/_modal', [
    'code' => 'album_marker',
    'modalId' => 'album_marker_modal'
])?>
