<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "quizAlbumResult".
 *
 * @property int $quizAlbumResultId
 * @property int|null $quizAlbumQuestionId
 * @property int|null $quizAlbumAnswerId
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property QuizAlbumAnswer $quizAlbumAnswer
 * @property QuizAlbumQuestion $quizAlbumQuestion
 */
class QuizAlbumResult extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'quizAlbumResult';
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
            [['quizAlbumQuestionId', 'quizAlbumAnswerId', 'created_at', 'updated_at'], 'integer'],
            [['quizAlbumAnswerId'], 'exist', 'skipOnError' => true, 'targetClass' => QuizAlbumAnswer::className(), 'targetAttribute' => ['quizAlbumAnswerId' => 'quizAlbumAnswerId']],
            [['quizAlbumQuestionId'], 'exist', 'skipOnError' => true, 'targetClass' => QuizAlbumQuestion::className(), 'targetAttribute' => ['quizAlbumQuestionId' => 'quizAlbumQuestionId']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'quizAlbumResultId' => 'Quiz Album Result ID',
            'quizAlbumQuestionId' => 'Quiz Album Question ID',
            'quizAlbumAnswerId' => 'Quiz Album Answer ID',
            'created_at' => Yii::t('app', 'Date and time'),
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[QuizAlbumAnswer]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getQuizAlbumAnswer()
    {
        return $this->hasOne(QuizAlbumAnswer::className(), ['quizAlbumAnswerId' => 'quizAlbumAnswerId']);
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
}
