<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var \common\models\Author $author */
/** @var \common\models\Subscription $model */

$this->title = 'Подписка на автора: ' . $author->name;
?>

<h1><?= Html::encode($this->title) ?></h1>

<?php $form = ActiveForm::begin(); ?>

<?= $form->field($model, 'guest_phone')->textInput(['maxlength' => true, 'placeholder' => '+7...']) ?>

<div class="form-group">
    <?= Html::submitButton('Подписаться', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>

