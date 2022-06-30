<?php

namespace app\models;

use app\common\event\DestroyStorageEvent;
use app\components\StorageSizeComponent;
use Ramsey\Uuid\Uuid;
use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "albums".
 *
 * @property int $id
 * @property int $album_group_id
 * @property int $status
 * @property string $title
 * @property string $qr
 * @property int $views_count_limit
 * @property int $storage_amount_mb
 * @property int $storage_touched_at
 * @property int $created_by
 * @property int $user_id
 * @property int $created_at
 * @property int $updated_at
 * @property int $storage_size_kb
 * @property int $isActiveViewsLimit
 *
 * @property string $site
 * @property string $phone
 * @property string $ig
 * @property string $vk
 * @property string $tg
 * @property string $fb
 * @property string $whats_app
 *
 * @property AlbumItem[] $albumItems
 * @property AlbumQrCode[] $albumQrCodes
 * @property AlbumGroup $albumGroup
 * @property User $createdBy
 * @property User $user
 * @property QuizAlbum[] $quizAlbums
 * @property AlbumStatistic[] $albumStatistics
 */
class Album extends \yii\db\ActiveRecord implements EnableDisableInterface
{
    const STATUS_UNPUBLISHED = 0;
    const STATUS_PUBLISHED = 1;

    const NOT_ACTIVE_VIEWS_LIMIT = 0;
    const ACTIVE_VIEWS_LIMIT = 1;

    const EVENT_DESTROY_STORAGE = 'EVENT_DESTROY_STORAGE';

    const SCENARIO_ADMIN_CREATE = 'adminCreate';

    public function getStatuses()
    {
        return [
            self::STATUS_UNPUBLISHED => Yii::t('album', 'Status Unpublished'),
            self::STATUS_PUBLISHED => Yii::t('album', 'Status Published'),
        ];
    }

    /**
     * @return bool
     */
    public function isActive()
    {
        return (int) $this->status === self::STATUS_PUBLISHED;
    }

    /**
     * @return bool
     */
    public function isInactive()
    {
        return (int) $this->status === self::STATUS_UNPUBLISHED;
    }

    /**
     * @return string|null
     */
    public function getCurrentStatus()
    {
        return ArrayHelper::getValue($this->getStatuses(), $this->status);
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'albums';
    }

    public function scenarios()
    {
        return array_merge(parent::scenarios(), [
            self::SCENARIO_ADMIN_CREATE => [
                'title',
                'album_group_id',
                'views_count_limit',
                'user_id',
                'status',
                'qr'
            ]
        ]);
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            $this->qr = Uuid::uuid4()->__toString();
        }

        return parent::beforeValidate();
    }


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
                'createdByAttribute' => 'created_by',
            ]
        ];
    }


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                [
                    'album_group_id',
                    'status',
                    'views_count_limit',
                    'storage_amount_mb',
                    'storage_touched_at',
                    'user_id',
                    'created_by',
                    'created_at',
                    'updated_at',
                    'isActiveViewsLimit',
                ],
                'integer'
            ],
            [['storage_size_kb'], 'number'],
            [['storage_amount_mb'], 'number', 'max' => $this->getFreeStorage(), 'message' => ''],
            [['views_count_limit', 'title', 'views_count_limit', 'storage_amount_mb', 'status', 'user_id'], 'required'],
            [['title'], 'string', 'max' => 255],
            [['qr'], 'string', 'max' => 64],
            [
                ['album_group_id'],
                'exist',
                'skipOnError' => true,
                'targetClass' => AlbumGroup::class,
                'targetAttribute' => ['album_group_id' => 'id']
            ],
            [
                ['created_by'],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::class,
                'targetAttribute' => ['created_by' => 'id']
            ],
            [
                ['user_id'],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::class,
                'targetAttribute' => ['user_id' => 'id']
            ],
            [['site', 'phone', 'ig', 'vk', 'tg', 'fb', 'whats_app'], 'string', 'max' => 255],
        ];
    }

    public function getFreeStorage(): int
    {
        if (!$this->user) {
            return 0;
        }

        $storageComponent = new StorageSizeComponent(['user' => $this->user]);

        return $storageComponent->getFreeStorage();
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('album', 'ID'),
            'album_group_id' => Yii::t('album', 'Album Group ID'),
            'status' => Yii::t('common', 'Status'),
            'title' => Yii::t('album', 'Title'),
            'views_count_limit' => Yii::t('album', 'Views Count Limit'),
            'storage_amount_mb' => Yii::t('album', 'Storage Amount Mb'),
            'storage_touched_at' => Yii::t('album', 'Storage Touched At'),
            'created_by' => Yii::t('common', 'Created By'),
            'user_id' => Yii::t('album', 'User Id'),
            'created_at' => Yii::t('common', 'Created At'),
            'updated_at' => Yii::t('common', 'Updated At'),
            'site' => Yii::t('album', 'Site'),
            'phone' => Yii::t('album', 'Phone'),
            'ig' => Yii::t('album', 'Instagram'),
            'vk' => Yii::t('album', 'VK'),
            'tg' => Yii::t('album', 'Telegram'),
            'fb' => Yii::t('album', 'Facebook'),
            'whats_app' => Yii::t('album', 'WhatsApp'),
            'isActiveViewsLimit' => Yii::t('album', 'Download limit'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAlbumItems()
    {
        return $this->hasMany(AlbumItem::class, ['album_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAlbumQrCodes()
    {
        return $this->hasMany(AlbumQrCode::class, ['album_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAlbumGroup()
    {
        return $this->hasOne(AlbumGroup::class, ['id' => 'album_group_id']);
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
    public function getAlbumStatistics()
    {
        return $this->hasMany(AlbumStatistic::class, ['albumId' => 'id']);
    }

    /**
     * Gets query for [[QuizAlbums]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getQuizAlbums()
    {
        return $this->hasMany(QuizAlbum::className(), ['albumId' => 'id']);
    }

    public function getAlbumStatistic()
    {
        $albumStatistic = $this->getAlbumStatistics()
            ->one();

        if (empty($albumStatistic)) {
            $albumStatistic = new AlbumStatistic();
            $albumStatistic->albumId = $this->id;
            $albumStatistic->site = 0;
            $albumStatistic->phone = 0;
            $albumStatistic->ig = 0;
            $albumStatistic->vk = 0;
            $albumStatistic->tg = 0;
            $albumStatistic->fb = 0;
            $albumStatistic->whats_app = 0;
        }

        return $albumStatistic;
    }

    /**
     * {@inheritdoc}
     * @return \app\models\query\AlbumQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \app\models\query\AlbumQuery(get_called_class());
    }

    /**
     * @return bool
     */
    public function isStorageTouched()
    {
        return $this->storage_touched_at > 0;
    }

    public function touchStorage()
    {
        $this->storage_touched_at = time();
    }

    public function afterDelete()
    {
        $this->trigger(self::EVENT_DESTROY_STORAGE, new DestroyStorageEvent(['sender' => $this]));
        parent::afterDelete();
    }

    public function setEnabled()
    {
        $this->status = self::STATUS_PUBLISHED;
    }

    public function setDisabled()
    {
        $this->status = self::STATUS_UNPUBLISHED;
    }

    public function isQuizAvailable()
    {
        $quizAlbum = $this->getQuizAlbums()
            ->one();

        if (empty($quizAlbum)) {
            return false;
        }

        if ($quizAlbum->status == QuizAlbum::STATUS_NOT_ACTIVE) {
            return false;
        }

        return true;
    }

    public function getQuizResultQuery()
    {
        return QuizAlbumResult::find()
            ->joinWith('quizAlbumQuestion.quizAlbum')
            ->andWhere(['quizAlbum.albumId' => $this->id])
            ->orderBy(['quizAlbumResult.created_at' => SORT_DESC]);
    }
}
