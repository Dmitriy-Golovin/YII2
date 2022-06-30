<?php

namespace app\modules\api\models\request;

use yii\base\Model;
use app\models\AlbumItem;
use app\models\AlbumItemStatistic;
use app\common\helpers\ModelHelper;

class AlbumItemStatisticRequest extends Model
{
    public $contentId;
    public $userGuid;
    public $platform;
    public $actionType;
    public $mode;
    public $watchDuration;
    public $totalDuration;

    public function rules()
    {
        return [
            [['contentId', 'watchDuration', 'totalDuration'], 'integer'],
            [['userGuid', 'platform', 'actionType', 'mode'], 'string'],
            [['contentId', 'userGuid', 'platform', 'actionType'], 'required'],
            [
                'contentId',
                'exist',
                'skipOnError' => false,
                'targetClass' => AlbumItem::class,
                'targetAttribute' => ['contentId' => 'id']
            ],
            ['platform', 'in', 'range' => [AlbumItemStatistic::PLATFORM_IOS, AlbumItemStatistic::PLATFORM_ANDROID]],
            ['actionType', 'in', 'range' => [AlbumItemStatistic::ACTION_START, AlbumItemStatistic::ACTION_END, AlbumItemStatistic::ACTION_DROP, AlbumItemStatistic::ACTION_DOWNLOADED]],
            ['mode', 'in', 'range' => [AlbumItemStatistic::MODE_STREAMING, AlbumItemStatistic::MODE_OFFLINE]],
            [
                'mode', 'required',
                'when' => function($model) {
                    return $model->actionType != AlbumItemStatistic::ACTION_DOWNLOADED;
                }
            ],
            [
                'watchDuration', 'required',
                'when' => function($model) {
                    return $model->actionType == AlbumItemStatistic::ACTION_DROP;
                }
            ],
        ];
    }

    public function save()
    {
        if ($this->actionType != AlbumItemStatistic::ACTION_DROP) {
            $this->watchDuration = null;
        }

        $albumItemStatistic = new AlbumItemStatistic();
        $albumItemStatistic->load($this->getAttributes(), '');

        if (!$albumItemStatistic->save()) {
            $this->addError('', ModelHelper::getError($albumItemStatistic));
            return false;
        }

        return true;
    }

    public function getResponseData()
    {
        return ['success' => true];
    }
}