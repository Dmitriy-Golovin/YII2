<?php

namespace app\modules\api\models\request;

use yii\base\Model;

class AlbumItemRequest extends Model
{
    public $title;

    public function rules()
    {
        return [
            ['title', 'string', 'max' => 255],
            ['title', 'required'],
        ];
    }
}
