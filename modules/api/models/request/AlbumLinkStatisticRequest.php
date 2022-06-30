<?php

namespace app\modules\api\models\request;

use yii\base\Model;
use app\models\Album;
use app\models\AlbumStatistic;
use app\common\helpers\ModelHelper;

class AlbumLinkStatisticRequest extends Model
{
    public $albumId;
    public $linkType;

    public function rules()
    {
        return [
            [['albumId', 'linkType'], 'required'],
            [['albumId'], 'integer'],
            [['linkType'], 'string'],
            ['linkType', 'in', 'range' => ['site', 'phone', 'ig', 'vk', 'tg', 'fb', 'whats_app']]
        ];
    }

    public function save()
    {
        $album = Album::findOne($this->albumId);

        if (empty($album)) {
            $this->addError('', 'Album not found');
            return false;
        }

        if ($album->isInactive()) {
            $this->addError('', 'Album not published');
            return false;
        }

        $albumStatistic = $album->getAlbumStatistic();
        $albumStatistic->{$this->linkType} += 1;

        if (!$albumStatistic->save()) {
            $this->addError('', ModelHelper::getError($albumStatistic));
            return false;
        }

        return true;
    }

    public function getResponseData()
    {
        return ['success' => true];
    }
}