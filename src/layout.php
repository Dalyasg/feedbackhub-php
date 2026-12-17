<?php function head(string $title): void { ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title) ?> · FeedbackHub</title>
<link rel="icon" href="logo-mark.svg">
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="brand"><img src="logo-mark.svg" alt="" width="40" height="40">
  <div><b>FeedbackHub</b><small>DALIA ALOTIBI · PHP + SQLite</small></div>
  <nav><a href="index.php">الاستبيان</a><a href="admin.php">لوحة المشرف</a></nav>
</header>
<main class="wrap">
<?php } function foot(): void { ?>
</main>
<footer class="brand">© <?= date('Y') ?> Dalia Alotibi · <a href="https://github.com/Dalyasg">GitHub</a></footer>
<script src="js/app.js"></script>
</body></html>
<?php }
