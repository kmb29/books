<?php
use yii\helpers\Html;
use yii\helpers\Url;

/** @var array $years */
/** @var int|null $year */
/** @var array $topAuthors */

$this->title = 'Топ 10 авторов по количеству книг';
?>

<h1><?= Html::encode($this->title) ?></h1>

<div class="top-authors-filter" style="margin-bottom: 20px;">
    <form method="get" action="<?= Url::to(['site/top-authors']) ?>">
        <label for="year">Выберите год:</label>
        <select name="year" id="year" class="form-control" style="width:200px; display:inline-block;">
            <option value="">-- выберите --</option>
            <?php foreach ($years as $y): ?>
                <option value="<?= Html::encode($y) ?>" <?= $y == $year ? 'selected' : '' ?>>
                    <?= Html::encode($y) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary">Показать</button>
    </form>
</div>

<?php if ($year): ?>
    <h3>Результаты за <?= Html::encode($year) ?> год</h3>

    <?php if (!empty($topAuthors)): ?>
        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>Автор</th>
                <th>Количество книг</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($topAuthors as $author): ?>
                <tr>
                    <td><?= Html::encode($author['author_name']) ?></td>
                    <td><?= Html::encode($author['book_count']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>В выбранном году книги не найдены.</p>
    <?php endif; ?>
<?php else: ?>
    <p>Пожалуйста, выберите год для просмотра отчета.</p>
<?php endif; ?>
