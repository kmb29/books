<?php
/** @var yii\web\View $this */
/** @var \common\models\Book[] $books */
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Каталог книг';
?>

<h1><?= Html::encode($this->title) ?></h1>

<div class="book-list">
    <?php foreach ($books as $book): ?>
        <div class="book-item" style="margin-bottom: 20px;">
            <h3><?= Html::encode($book->title) ?></h3>
            <?php if ($book->cover_image): ?>
                <img src="<?= Url::to('@web/uploads/' . $book->cover_image) ?>" alt="<?= Html::encode($book->title) ?>" style="max-width:150px;">
            <?php endif; ?>
            <p><strong>Год:</strong> <?= Html::encode($book->year) ?></p>
            <p><?= Html::encode($book->description) ?></p>

            <p><strong>Авторы:</strong>
                <?php
                $links = [];
                foreach ($book->authors as $author) {
                    $links[] = Html::a(
                            Html::encode($author->name),
                            ['site/subscribe', 'id' => $author->id]
                    );
                }
                echo implode(', ', $links);
                ?>
            </p>
        </div>
    <?php endforeach; ?>
</div>
