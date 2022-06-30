<?php

namespace app\modules\admin\models\form;

use app\models\QuizAlbumQuestion;
use Yii;
use yii\base\Model;
use yii\helpers\Json;
use app\models\QuizAlbumAnswer;

class QuizAlbumQuestionForm extends QuizAlbumQuestion
{
	public $answerList;

    public function rules()
    {
        return [
            [['description'], 'required'],
            [['description'], 'string'],
            [['answerList'], 'safe'],
        ];
    }

    public function saveAnswerList($answerList)
    {
        foreach ($this->quizAlbumAnswers as $oldAnswer) {
            $oldAnswer->delete();
        }

        if (!empty($answerList)) {
            foreach ($answerList as $item) {
                $answer = new QuizAlbumAnswer([
                    'quizAlbumQuestionId' => $this->quizAlbumQuestionId,
                    'description' => $item,
                ]);

                $answer->save();
            }
        }
    }
}