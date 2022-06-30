<?php

namespace app\models;

use app\common\event\CalculateAlbumStorageEvent;
use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "album_items".
 *
 * @property int $id
 * @property int $album_id
 * @property string $title
 * @property string $videoMarkerPosition
 * @property int $video_file_id
 * @property int $picture_file_id
 * @property int $mask_file_id
 * @property int $created_by
 * @property int $created_at
 * @property int $updated_at
 * @property int $is_marker_uploaded
 * @property int $has_alpha
 * @property string $type
 * @property string $format
 * @property int $animated
 * @property int $3d_file_id
 * @property int $audio_file_id
 * @property string $supporting_files
 *
 * @property Album $album
 * @property User $createdBy
 * @property File $pictureFile
 * @property File $videoFile
 * @property File $maskFile
 * @property File $file3d
 * @property File $audioFile
 * @property AlbumItemStatistic[] $albumItemStatistics
 */
class AlbumItem extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'album_items';
    }

    const EVENT_MODEL_CHANGED = 'EVENT_MODEL_CHANGED';

    const TYPE_VIDEO = 'video';
    const TYPE_3D_MODEL = 'model3d';

    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
            ],
            [
                'class' => BlameableBehavior::class,
                'updatedByAttribute' => false,
                'createdByAttribute' => 'created_by'
            ]
        ];
    }

    public static function typeLabels()
    {
        return [
            static::TYPE_VIDEO => Yii::t('album', 'Video File'),
            static::TYPE_3D_MODEL => Yii::t('album', '3D Model'),
        ];
    }

    public static function formatLabels()
    {
        return [
            'obj' => 'obj',
            'dae' => 'dae',
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['album_id', 'title'], 'required'],
            [['album_id', 'video_file_id', 'picture_file_id', 'created_by', 'created_at', 'updated_at', 'has_alpha', 'animated', 'file_3d_id', 'audio_file_id'], 'integer'],
            [['title', 'videoMarkerPosition', 'type', 'format', 'supporting_files'], 'string', 'max' => 255],
            [
                ['album_id'],
                'exist',
                'skipOnError' => true,
                'targetClass' => Album::class,
                'targetAttribute' => ['album_id' => 'id']
            ],
            [
                ['created_by'],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::class,
                'targetAttribute' => ['created_by' => 'id']
            ],
            [
                ['picture_file_id'],
                'exist',
                'skipOnError' => true,
                'targetClass' => File::class,
                'targetAttribute' => ['picture_file_id' => 'id']
            ],
            [
                ['video_file_id'],
                'exist',
                'skipOnError' => true,
                'targetClass' => File::class,
                'targetAttribute' => ['video_file_id' => 'id']
            ],
            [
                ['mask_file_id'],
                'exist',
                'skipOnError' => true,
                'targetClass' => File::class,
                'targetAttribute' => ['mask_file_id' => 'id']
            ],
            [['is_marker_uploaded'], 'boolean']
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'album_id' => Yii::t('app', 'Album ID'),
            'title' => Yii::t('app', 'Title'),
            'video_file_id' => Yii::t('album', 'Video File ID'),
            'picture_file_id' => Yii::t('album', 'Picture File ID'),
            'has_alpha' => Yii::t('album', 'Has Alpha'),
            'mask_file_id' => Yii::t('album', 'Mask File ID'),
            'type' => Yii::t('album', 'Type'),
            'format' => Yii::t('album', 'Format'),
            'animated' => Yii::t('album', 'Animated'),
            'file_3d_id' => Yii::t('album', 'File 3d ID'),
            'audio_file_id' => Yii::t('album', 'Audio File ID'),
            'supporting_files' => Yii::t('album', 'Supporting Files'),
            'created_by' => Yii::t('common', 'Created By'),
            'created_at' => Yii::t('common', 'Created At'),
            'updated_at' => Yii::t('common', 'Updated At'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAlbum()
    {
        return $this->hasOne(Album::class, ['id' => 'album_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPictureFile()
    {
        return $this->hasOne(File::class, ['id' => 'picture_file_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMaskFile()
    {
        return $this->hasOne(File::class, ['id' => 'mask_file_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getVideoFile()
    {
        return $this->hasOne(File::class, ['id' => 'video_file_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFile3d()
    {
        return $this->hasOne(File::class, ['id' => 'file_3d_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAudioFile()
    {
        return $this->hasOne(File::class, ['id' => 'audio_file_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAlbumItemStatistics()
    {
        return $this->hasMany(AlbumItemStatistic::class, ['contentId' => 'id']);
    }

    /**
     * {@inheritdoc}
     * @return \app\models\query\AlbumItemQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \app\models\query\AlbumItemQuery(get_called_class());
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);
        $this->trigger(self::EVENT_MODEL_CHANGED, new CalculateAlbumStorageEvent(['sender' => $this->album]));
    }


    public function afterDelete()
    {
        $this->pictureFile && $this->pictureFile->delete();
        $this->videoFile && $this->videoFile->delete();
        $this->maskFile && $this->maskFile->delete();

        parent::afterDelete();

        $this->trigger(self::EVENT_MODEL_CHANGED, new CalculateAlbumStorageEvent(['sender' => $this->album]));
    }

    public function getSupportingFileList()
    {
        if (empty($this->supporting_files)) {
            return [];
        }

        $result = [];

        foreach (json_decode($this->supporting_files) as $fileId) {
            $file = File::findOne($fileId);
            $item['url'] = $file->getUrl();
            $item['original_name'] = !empty($file->originalName) ? $file->originalName : '';
            $result[] = $item;
        }

        return $result;
    }

    public function getFormat3dModel()
    {
        list(, $ext) = explode('.', $this->file3d->path);
        return $ext;
    }

    public function getRotation()
    {
        $result = [
            'x' => 0,
            'y' => 0,
            'z' => 0,
        ];

        if (!empty($this->rotation)) {
            $rotation = json_decode($this->rotation);

            foreach ($rotation as $index => &$item) {
                $item = (int)$item;
            }

            $result = $rotation;
        }

        return $result;
    }
}
