<?php
/** Seeds demo data: php src/seed.php */
require __DIR__ . '/db.php';
$st = db()->prepare('INSERT INTO responses (course, content, trainer, practice, platform, comment) VALUES (?,?,?,?,?,?)');
$notes = ['التطبيق العملي ممتاز', 'Great trainer!', 'نحتاج وقت أكثر للمعمل', null, 'المنصة سهلة', null];
mt_srand(7);
for ($i = 0; $i < 40; $i++) {
    $c = COURSES[$i % count(COURSES)];
    $r = fn() => max(1, min(5, 3 + mt_rand(-1, 2)));
    $st->execute([$c, $r(), $r(), $r(), $r(), $notes[$i % count($notes)]]);
}
echo "Seeded 40 responses\n";
