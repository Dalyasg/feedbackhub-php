<?php
/** Public survey form: trainees rate a course (1–5) and leave a comment. */
declare(strict_types=1);
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/layout.php';

$ok = false; $errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? null)) $errors[] = 'انتهت صلاحية النموذج، أعيدي المحاولة.';
    $course = $_POST['course'] ?? '';
    if (!in_array($course, COURSES, true)) $errors[] = 'اختاري الدورة.';
    $vals = [];
    foreach (array_keys(QUESTIONS) as $k) {
        $v = filter_var($_POST[$k] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);
        if ($v === false || $v === null) $errors[] = 'قيّمي كل العبارات.';
        $vals[$k] = $v;
    }
    $comment = mb_substr(trim($_POST['comment'] ?? ''), 0, 500);
    if (!$errors) {
        $st = db()->prepare('INSERT INTO responses (course, content, trainer, practice, platform, comment) VALUES (?,?,?,?,?,?)');
        $st->execute([$course, $vals['content'], $vals['trainer'], $vals['practice'], $vals['platform'], $comment ?: null]);
        $ok = true;
    }
    $errors = array_unique($errors);
}
head('استبيان رضا المتدربين'); ?>
<h1 class="title">استبيان رضا المتدربين</h1>
<p class="lead">رأيك يطوّر التدريب. الاستبيان مجهول الهوية ويأخذ أقل من دقيقة.</p>
<?php if ($ok): ?>
  <div class="card ok">✅ شكراً لك! تم حفظ تقييمك.</div>
<?php endif; foreach ($errors as $er): ?>
  <div class="card err">⚠️ <?= e($er) ?></div>
<?php endforeach; ?>
<form method="post" class="card" id="survey">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <label>الدورة
    <select name="course" required><option value="">اختاري…</option>
      <?php foreach (COURSES as $c): ?><option><?= e($c) ?></option><?php endforeach; ?>
    </select></label>
  <?php foreach (QUESTIONS as $k => [$en, $ar]): ?>
    <fieldset class="rate"><legend><?= e($ar) ?> <small><?= e($en) ?></small></legend>
      <?php for ($i = 1; $i <= 5; $i++): ?>
        <label><input type="radio" name="<?= $k ?>" value="<?= $i ?>" required><span><?= $i ?></span></label>
      <?php endfor; ?>
    </fieldset>
  <?php endforeach; ?>
  <label>ملاحظات (اختياري)<textarea name="comment" maxlength="500" rows="3"></textarea></label>
  <p class="count"><span id="cc">0</span>/500</p>
  <button class="btn">إرسال التقييم</button>
</form>
<?php foot();
