<?php

namespace app\modules\admin\models\form;

use app\components\StorageComponent;
use app\models\Album;
use app\models\AlbumItem;
use Yii;
use yii\base\InvalidArgumentException;
use yii\base\Model;
use yii\helpers\Json;
use yii\web\UploadedFile;
use app\models\File;

class AlbumItemForm extends AlbumItem
{
    const SCENARIO_CREATE = 'create';
    const SCENARIO_UPDATE = 'update';

	public $video;
    public $model3d;
    public $markerOfVideo;
    public $markerOfModel3d;
    public $videoMarker;
    public $model3dMarker;
    public $mask;
    public $audio;
    public $supportingFiles;
    public $rotationX;
    public $rotationY;
    public $rotationZ;

    public function scenarios()
    {
        return [
            self::SCENARIO_CREATE => ['albumId','title', 'type', 'video', 'model3d', 'hasAlpha', 'markerOfVideo', 'markerOfModel3d', 'videoMarker', 'model3dMarker', 'videoMarkerPosition', 'mask', 'supportingFiles', 'audio', 'animated', 'format', 'rotationX', 'rotationY', 'rotationZ', 'scale'],
            self::SCENARIO_UPDATE => ['albumId','title', 'type', 'video', 'model3d', 'hasAlpha', 'markerOfVideo', 'markerOfModel3d', 'videoMarker', 'model3dMarker', 'videoMarkerPosition', 'mask', 'supportingFiles', 'audio', 'animated', 'format', 'rotationX', 'rotationY', 'rotationZ', 'scale']
        ];
    }

    public function rules()
    {
        return [
            [['title', 'type'], 'required'],
            [['title', 'videoMarkerPosition', 'type', 'format'], 'string', 'max' => 255],
            [
                ['video'],
                'file',
                'extensions' => 'mp4',
                'skipOnEmpty' => true,
                'checkExtensionByMimeType' => false,
                'mimeTypes' => ['video/mp4'],
                'maxSize' => $this->getAllowedFileSize() - 2 * 1024 * 1024,
                'maxFiles' => 1,
            ],
            [
                ['model3d'],
                'file',
                'extensions' => 'obj, dae',
                'skipOnEmpty' => true,
                'checkExtensionByMimeType' => false,
                // 'mimeTypes' => ['application/x-tgif', ' application/collada+xmlm'],
                'maxSize' => $this->getAllowedFileSize() - 2 * 1024 * 1024,
                'maxFiles' => 1,
            ],
            [
                ['audio'],
                'file',
                'skipOnEmpty' => true,
                'checkExtensionByMimeType' => false,
                'maxSize' => $this->getAllowedFileSize() - 2 * 1024 * 1024,
                'maxFiles' => 1,
            ],
            [
                ['markerOfVideo', 'markerOfModel3d', 'mask'],
                'file',
                'skipOnEmpty' => true,
                'extensions' => 'jpeg,png,jpg',
                'checkExtensionByMimeType' => false,
                'mimeTypes' => ['image/jpeg', 'image/pjpeg', 'image/png'],
                'maxSize' => 2 * 1024 * 1024,
            ],
            [
                ['supportingFiles'],
                'file',
                'skipOnEmpty' => true,
                'extensions' => 'jpeg, png, jpg, mtl',
                'checkExtensionByMimeType' => false,
                'maxFiles' => 5
            ],
            [['videoMarker', 'model3dMarker'], 'safe'],
            [['has_alpha', 'animated'], 'boolean'],
            [['rotationX', 'rotationY', 'rotationZ'], 'integer'],
            [['scale'], 'number'],
            [
                'video', 'required', 'when' => function($model) {
                    return $model->type == AlbumItem::TYPE_VIDEO;
                },
                'whenClient' => "function (attribute, value) {
                    return $('#album-item-type').val() == 'video';
                }",
                'on' => static::SCENARIO_CREATE
            ],
            [
                'model3d', 'required', 'when' => function($model) {
                    return $model->type == AlbumItem::TYPE_3D_MODEL;
                },
                'whenClient' => "function (attribute, value) {
                    return $('#album-item-type').val() == 'model3d';
                }",
                'on' => static::SCENARIO_CREATE
            ],
        ];
    }

    public function afterFind()
    {
        parent::afterFind();
        
        if (!$this->isNewRecord) {
            $rotationData = json_decode($this->rotation);
            $this->rotationX = !empty($rotationData) ? $rotationData->x : '';
            $this->rotationY = !empty($rotationData) ? $rotationData->y : '';
            $this->rotationZ = !empty($rotationData) ? $rotationData->z : '';
        }
    }

    /**
     * @inheritDoc
     */
    public function load($data, $formName = null)
    {
        $result = parent::load($data, $formName);

        $result && $this->video = UploadedFile::getInstance($this, 'video');
        $result && $this->model3d = UploadedFile::getInstance($this, 'model3d');
        $result && $this->markerOfVideo = UploadedFile::getInstance($this, 'markerOfVideo');
        $result && $this->markerOfModel3d = UploadedFile::getInstance($this, 'markerOfModel3d');
        $result && $this->mask = UploadedFile::getInstance($this, 'mask');
        $result && $this->model3d = UploadedFile::getInstance($this, 'model3d');
        $result && $this->audio = UploadedFile::getInstance($this, 'audio');
        $result && $this->supportingFiles = UploadedFile::getInstances($this, 'supportingFiles');

        return $result;
    }

    public function attributeLabels()
    {
        return [
            'title' => Yii::t('app', 'Title'),
            'video' => Yii::t('album', 'Video'),
            'model3d' => Yii::t('album', 'Model 3D'),
            'markerOfVideo' => Yii::t('album', 'Marker'),
            'mask' => Yii::t('album', 'Mask'),
            'has_alpha' => Yii::t('album', 'Has Alpha'),
            'format' => Yii::t('album', 'Format'),
            'animated' => Yii::t('album', 'Animated'),
            'audio' => Yii::t('album', 'Audio For 3D Model'),
            'supportingFiles' => Yii::t('album', 'Supporting Files'),
            'rotationX' => Yii::t('album', 'X-axis rotation'),
            'rotationY' => Yii::t('album', 'Y-axis rotation'),
            'rotationZ' => Yii::t('album', 'Z-axis rotation'),
            'scale' => Yii::t('album', 'Scale'),
        ];
    }

    /**
     * @return Album
     */
    protected function getAlbumForItem(): ?Album
    {
        return Album::findOne($this->album_id);
    }

    /**
     * @return float|int
     */
    protected function getAllowedFileSize()
    {
        $album = $this->getAlbumForItem();
        if (!$album) {
            return 0;
        }

        $currentStorageSize = (float)$album->storage_size_kb * 1024;
        $allowedStorageSize = (float)$album->storage_amount_mb * 1024 * 1024;

        return $allowedStorageSize - $currentStorageSize;
    }

    public function saveItem()
    {
    	$transaction = \Yii::$app->db->beginTransaction();

    	if ($this->type === static::TYPE_VIDEO) {
    		$storage = new StorageComponent(['uploadedFile' => $this->video]);
            
            if ($file = $storage->save($this->album_id)) {
	            if (!$this->isNewRecord) {
	                $oldFile = $this->videoFile;
	                $oldFile && $oldFile->delete();
	            }
	            $this->video_file_id = $file->id;
                $this->video = null;
            }

            if ($this->mask) {
                $storage = new StorageComponent(['uploadedFile' => $this->mask]);
                if ($file = $storage->save($this->album_id)) {
                    if (!$this->isNewRecord) {
	                    $oldFile = $this->maskFile;
	                    $oldFile && $oldFile->delete();
	                }
	                $this->mask_file_id = $file->id;
                    $this->mask = null;
                }
            }

            if ($this->markerOfVideo) {
                $storage = new StorageComponent(['uploadedFile' => $this->markerOfVideo]);
                if ($file = $storage->save($this->album_id)) {
	                if (!$this->isNewRecord) {
	                    $oldFile = $this->pictureFile;
	                    $oldFile && $oldFile->delete();
	                }
	                $this->picture_file_id = $file->id;
                    $this->is_marker_uploaded = true;
                    $this->markerOfVideo = null;
                    $file->resizeMaxImageResolution();
                }
            } else {
                if ($this->videoMarker) {

                    $storage = StorageComponent::createFromBase64Image($this->videoMarker);
                    if ($file = $storage->save($this->album_id)) {
                    	if (!$this->isNewRecord) {
	                        $oldFile = $this->pictureFile;
	                        $oldFile && $oldFile->delete();
	                    }
	                    $this->picture_file_id = $file->id;
	                    $this->is_marker_uploaded = false;
                    }
                }
            }
    	}

        if ($this->type === static::TYPE_3D_MODEL) {
            $storage = new StorageComponent(['uploadedFile' => $this->model3d]);
            
            if ($file = $storage->save($this->album_id)) {
                if (!$this->isNewRecord) {
                    $oldFile = $this->file3d;
                    $oldFile && $oldFile->delete();
                }
                $this->file_3d_id = $file->id;
                $this->model3d = null;
                list(, $ext) = explode('.', $storage->uploadedFile->name);
                $this->format = $ext;
            }

            if (!empty($this->audio)) {
                $storage = new StorageComponent(['uploadedFile' => $this->audio]);
                if ($file = $storage->save($this->album_id)) {
                    if (!$this->isNewRecord) {
                        $oldFile = $this->audioFile;
                        $oldFile && $oldFile->delete();
                    }
                    $this->audio_file_id = $file->id;
                    $this->audio = null;
                }
            }

            if (!empty($this->supportingFiles)) {
                $fileIdList = [];

                foreach ($this->supportingFiles as $supportFile) {
                    $storage = new StorageComponent(['uploadedFile' => $supportFile]);
                    if ($file = $storage->save($this->album_id)) {
                        $fileIdList[] = $file->id;
                    }
                }

                if (!$this->isNewRecord && !empty($this->supporting_files)) {
                    $availableSupportingFiles = json_decode($this->supporting_files);

                    foreach ($availableSupportingFiles as $fileId) {
                        $oldFile = File::findOne($fileId);
                        $oldFile->delete();
                    }
                }

                $this->supporting_files = json_encode($fileIdList);
                $this->supportingFiles = null;
            }

            if ($this->markerOfModel3d) {
                $storage = new StorageComponent(['uploadedFile' => $this->markerOfModel3d]);
                if ($file = $storage->save($this->album_id)) {
                    if (!$this->isNewRecord) {
                        $oldFile = $this->pictureFile;
                        $oldFile && $oldFile->delete();
                    }
                    $this->picture_file_id = $file->id;
                    $this->is_marker_uploaded = true;
                    $this->markerOfModel3d = null;
                    $file->resizeMaxImageResolution();
                }
            } else {
                if ($this->model3dMarker) {

                    $storage = StorageComponent::createFromBase64Image($this->model3dMarker);
                    if ($file = $storage->save($this->album_id)) {
                        if (!$this->isNewRecord) {
                            $oldFile = $this->pictureFile;
                            $oldFile && $oldFile->delete();
                        }
                        $this->picture_file_id = $file->id;
                        $this->is_marker_uploaded = false;
                    }
                }
            }

            $rotation = [
                "x" => !empty($this->rotationX) ? $this->rotationX : "",
                "y" => !empty($this->rotationY) ? $this->rotationY : "",
                "z" => !empty($this->rotationZ) ? $this->rotationZ : "",
            ];

            $this->rotation = json_encode($rotation, true);
        }

        if (!$this->save(false)) {
            $transaction->rollBack();
            return false;
        }

        $transaction->commit();
        return true;
    }
}