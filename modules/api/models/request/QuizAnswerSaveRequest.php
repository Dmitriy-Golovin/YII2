<?php

namespace app\modules\api\models\request;

use yii\base\Model;
use app\models\QuizAlbum;
use app\models\QuizAlbumQuestion;
use app\models\QuizAlbumAnswer;
use app\models\QuizAlbumResult;
use app\common\helpers\ModelHelper;
use Yii;

class QuizAnswerSaveRequest extends Model
{
    public $quizAlbumId;
    public $questionId;
    public $answerId;

    public function rules()
    {
        return [
            [['quizAlbumId', 'questionId', 'answerId'], 'required'],
            [['quizAlbumId', 'questionId', 'answerId'], 'integer'],
            [['quizAlbumId'], 'exist', 'skipOnError' => true, 'targetClass' => QuizAlbum::class],
        ];
    }

    public function save()
    {
        $quizAlbum = QuizAlbum::findOne($this->quizAlbumId);

        if ($quizAlbum->status == QuizAlbum::STATUS_NOT_ACTIVE) {
            $this->addError('', 'Quiz not found');
            return false;
        }

        $quizAlbumQuestion = $quizAlbum->getQuizAlbumQuestions()
            ->andWhere(['quizAlbumQuestionId' => $this->questionId])
            ->one();

        if (empty($quizAlbumQuestion)) {
            $this->addError('', Yii::t('quiz-album', 'Question not found'));
            return false;
        }

        $quizAlbumAnswer = $quizAlbumQuestion->getQuizAlbumAnswers()
            ->andWhere(['quizAlbumAnswerId' => $this->answerId])
            ->one();

        if (empty($quizAlbumAnswer)) {
            $this->addError('', Yii::t('quiz-album', 'Answer not found'));
            return false;
        }

        $quizAlbumResult = new QuizAlbumResult([
            'quizAlbumQuestionId' => $this->questionId,
            'quizAlbumAnswerId' => $this->answerId,
        ]);

        if (!$quizAlbumResult->save()) {
            $this->addError('', ModelHelper::getError($quizAlbumResult));
            return false;
        }

        return true;
    }

    public function getResponseData()
    {
        return ['success' => true];
    }
}