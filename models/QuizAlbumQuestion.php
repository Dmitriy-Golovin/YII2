<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "quizAlbumQuestion".
 *
 * @property int $quizAlbumQuestionId
 * @property int|null $quizAlbumId
 * @property string|null $description
 * @property int|null $status
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property QuizAlbumAnswer[] $quizAlbumAnswers
 * @property QuizAlbum $quizAlbum
 * @property QuizAlbumResult[] $quizAlbumResults
 */
class QuizAlbumQuestion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'quizAlbumQuestion';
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
            [['quizAlbumId', 'status', 'created_at', 'updated_at'], 'integer'],
            [['description'], 'string'],
            [['quizAlbumId'], 'exist', 'skipOnError' => true, 'targetClass' => QuizAlbum::className(), 'targetAttribute' => ['quizAlbumId' => 'quizAlbumId']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'quizAlbumQuestionId' => 'Quiz Album Question ID',
            'quizAlbumId' => 'Quiz Album ID',
            'description' => Yii::t('quiz-album-question', 'Question'),
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[QuizAlbumAnswers]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getQuizAlbumAnswers()
    {
        return $this->hasMany(QuizAlbumAnswer::className(), ['quizAlbumQuestionId' => 'quizAlbumQuestionId']);
    }

    /**
     * Gets query for [[QuizAlbum]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getQuizAlbum()
    {
        return $this->hasOne(QuizAlbum::className(), ['quizAlbumId' => 'quizAlbumId']);
    }

    /**
     * Gets query for [[QuizAlbumResults]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getQuizAlbumResults()
    {
        return $this->hasMany(QuizAlbumResult::className(), ['quizAlbumQuestionId' => 'quizAlbumQuestionId']);
    }
}
