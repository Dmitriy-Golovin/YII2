<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "quizAlbumAnswer".
 *
 * @property int $quizAlbumAnswerId
 * @property int|null $quizAlbumQuestionId
 * @property int|null $isRight
 * @property string|null $description
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property QuizAlbumQuestion $quizAlbumQuestion
 * @property QuizAlbumResult[] $quizAlbumResults
 */
class QuizAlbumAnswer extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'quizAlbumAnswer';
    }

    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['quizAlbumQuestionId', 'isRight', 'created_at', 'updated_at'], 'integer'],
            [['description'], 'string'],
            [['description'], 'trim'],
            [['quizAlbumQuestionId'], 'exist', 'skipOnError' => true, 'targetClass' => QuizAlbumQuestion::className(), 'targetAttribute' => ['quizAlbumQuestionId' => 'quizAlbumQuestionId']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'quizAlbumAnswerId' => 'Quiz Album Answer ID',
            'quizAlbumQuestionId' => 'Quiz Album Question ID',
            'isRight' => 'Is Right',
            'description' => 'Description',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[QuizAlbumQuestion]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getQuizAlbumQuestion()
    {
        return $this->hasOne(QuizAlbumQuestion::className(), ['quizAlbumQuestionId' => 'quizAlbumQuestionId']);
    }

    /**
     * Gets query for [[QuizAlbumResults]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getQuizAlbumResults()
    {
        return $this->hasMany(QuizAlbumResult::className(), ['quizAlbumAnswerId' => 'quizAlbumAnswerId']);
    }
}
