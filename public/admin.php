<?php
/** Supervisor dashboard: KPIs per course, averages per question, latest comments, CSV export. */
declare(strict_types=1);
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/layout.php';

$pdo = db();
if (($_GET['export'] ?? '') === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="feedback.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['id', 'course', 'content', 'trainer', 'practice', 'platform', 'comment', 'created_at']);
    foreach ($pdo->query('SELECT * FROM responses ORDER BY id') as $r) fputcsv($out, $r);
    exit;
}
$total = (int)$pdo->query('SELECT COUNT(*) FROM responses')->fetchColumn();
$byCourse = $pdo->query('SELECT course, COUNT(*) n,
    ROUND(AVG((content+trainer+practice+platform)/4.0),2) avg
    FROM responses GROUP BY course ORDER BY avg DESC')->fetchAll();
$avgQ = $pdo->query('SELECT ROUND(AVG(content),2) content, ROUND(AVG(trainer),2) trainer,
    ROUND(AVG(practice),2) practice, ROUND(AVG(platform),2) platform FROM responses')->fetch() ?: [];
$comments = $pdo->query("SELECT course, comment, created_at FROM responses
    WHERE comment IS NOT NULL AND comment <> '' ORDER BY id DESC LIMIT 8")->fetchAll();
$overall = $total ? round(array_sum($avgQ) / count($avgQ), 2) : 0;
head('لوحة المشرف'); ?>
<h1 class="title">لوحة المشرف</h1>
<div class="kpis">
  <div class="card kpi"><b><?= $total ?></b><small>إجمالي الردود</small></div>
  <div class="card kpi"><b><?= $overall ?></b><small>متوسط الرضا / ٥</small></div>
  <div class="card kpi"><b><?= count($byCourse) ?></b><small>دورات مقيّمة</small></div>
  <div class="card kpi"><a class="btn" href="?export=csv">⬇ تصدير CSV</a></div>
</div>
<div class="grid2">
  <section class="card"><h2>الرضا حسب الدورة</h2>
    <?php foreach ($byCourse as $c): $w = $c['avg'] / 5 * 100; ?>
      <div class="bar"><span><?= e($c['course']) ?> <small>(<?= $c['n'] ?>)</small></span><i data-w="<?= $w ?>"><u></u></i><b><?= $c['avg'] ?></b></div>
    <?php endforeach; if (!$byCourse): ?><p class="muted">لا توجد ردود بعد.</p><?php endif; ?>
  </section>
  <section class="card"><h2>متوسط كل عبارة</h2>
    <?php foreach (QUESTIONS as $k => [$en, $ar]): $v = (float)($avgQ[$k] ?? 0); ?>
      <div class="bar"><span><?= e($ar) ?></span><i data-w="<?= $v / 5 * 100 ?>"><u></u></i><b><?= $v ?></b></div>
    <?php endforeach; ?>
  </section>
</div>
<section class="card"><h2>آخر الملاحظات</h2>
  <?php foreach ($comments as $c): ?>
    <blockquote><?= e($c['comment']) ?><cite><?= e($c['course']) ?> · <?= e($c['created_at']) ?></cite></blockquote>
  <?php endforeach; if (!$comments): ?><p class="muted">لا توجد ملاحظات.</p><?php endif; ?>
</section>
<?php foot();
