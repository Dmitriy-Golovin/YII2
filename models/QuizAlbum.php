<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "quizAlbum".
 *
 * @property int $quizAlbumId
 * @property int|null $albumId
 * @property int|null $status
 * @property string|null $title
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property Albums $album
 * @property QuizAlbumQuestion[] $quizAlbumQuestions
 */
class QuizAlbum extends \yii\db\ActiveRecord
{
    const STATUS_ACTIVE = 1;
    const STATUS_NOT_ACTIVE = 0;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'quizAlbum';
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
            [['albumId', 'status', 'created_at', 'updated_at'], 'integer'],
            [['title'], 'string', 'max' => 255],
            ['title', 'required'],
            [['albumId'], 'exist', 'skipOnError' => true, 'targetClass' => Album::className(), 'targetAttribute' => ['albumId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'quizAlbumId' => 'Quiz Album ID',
            'albumId' => 'Album ID',
            'status' => Yii::t('quiz-album', 'Active'),
            'title' => Yii::t('quiz-album', 'Title'),
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Album]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAlbum()
    {
        return $this->hasOne(Album::className(), ['id' => 'albumId']);
    }

    /**
     * Gets query for [[QuizAlbumQuestions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getQuizAlbumQuestions()
    {
        return $this->hasMany(QuizAlbumQuestion::className(), ['quizAlbumId' => 'quizAlbumId']);
    }

    public function getContent()
    {
        $result = [];
        $result['questionList'] = array_map(function(QuizAlbumQuestion $model) {

            return [
                'questionId' => $model->quizAlbumQuestionId,
                'question' => $model->description,
                'answerList' => array_map(function(QuizAlbumAnswer $modelAnswer) {
                    return [
                        'answerId' => $modelAnswer->quizAlbumAnswerId,
                        'answer' => $modelAnswer->description,
                    ];
                }, $model->quizAlbumAnswers),
            ];
        }, $this->quizAlbumQuestions);

        $result['title'] = $this->title;
        $result['quizAlbumId'] = $this->quizAlbumId;
        return $result;
    }
}
