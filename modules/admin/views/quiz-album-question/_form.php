<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use Yii;
use yii\web\View;

/* @var $this yii\web\View */
/* @var $model app\modules\admin\model\form\QuizAlbumQuestionForm */
/* @var $form yii\widgets\ActiveForm */

$deleteText = Yii::t('app', 'Delete');
?>

<div class="quiz-album-question-form">

    <?php $form = ActiveForm::begin(['id' => 'form']); ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <div id="answer-container">

        <h3 style="margin-top: 10px;"><?= Yii::t('quiz-album-question', 'Answers') . ':' ?></h3>

        <div id="answer-list" style="padding: 10px 0 10px 0">

            <?php foreach ($model->quizAlbumAnswers as $answer) : ?>

                <div class="answer-item">

                    <div class="answer-element">
                        <?= $answer->description ?>
                    </div>
                    <span class="answer-delete btn btn-danger btn-sm"><?= $deleteText ?></span>

                </div>

            <?php endforeach; ?>

        </div>

        <textarea id="answer-text" rows="6" style="width: 100%"></textarea>

        <?= Html::tag('span', Yii::t('quiz-album-question', 'Add answer'), ['id' => 'add-answer-button', 'class' => 'btn btn-primary btn-sm']) ?>

    </div>

    <?= $form->field($model, 'answerList')->hiddenInput()->label(false) ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<?php

$js = <<<JS

let form = $('#form'),
    answerListInput = $('#quizalbumquestionform-answerlist'),
    answerListContainer = $('#answer-list'),
    addAnswerButton = $('#add-answer-button'),
    answerText = $('#answer-text');

$('.answer-delete').each(function() {
    $(this).on('click', function() {
        $(this).parent().remove();
    })
})

addAnswerButton.on('click', function() {
    if (answerText.val()) {
        createAnswerBlock(answerText.val());
        answerText.val('');
    }
})

function createAnswerBlock(text) {
    let container = document.createElement('div'),
        answerEl = document.createElement('div'),
        deleteButton = document.createElement('span');

    container.classList.add('answer-item');
    answerEl.classList.add('answer-element');
    deleteButton.classList.add('answer-delete');
    deleteButton.classList.add('btn');
    deleteButton.classList.add('btn-danger');
    deleteButton.classList.add('btn-sm');
    answerEl.innerHTML = text;
    deleteButton.innerHTML = "{$deleteText}";

    container.append(answerEl);
    container.append(deleteButton);
    answerListContainer.append(container);

    deleteButton.addEventListener('click', function() {
        deleteButton.parentElement.remove();
    });
}

form.on('beforeSubmit', function() {
    let answerListEl = document.querySelectorAll('.answer-element'),
        result = [];

    for (let el of answerListEl) {
        result.push(el.innerHTML);
    }

    answerListInput.val(JSON.stringify(result));
    console.log(answerListInput.val())
})

JS;

$this->registerJs($js, View::POS_READY);

?>
