<?php
session_start();
require_once 'config.php';

if (empty($_SESSION['uzivatel'])) {
    header('Location: prihlasit.php');
    exit;
}

$pdo = pripojDB();
$uid = (int)$_SESSION['uzivatel']['id'];

$stmt = $pdo->prepare("
    SELECT l.*, r.datum_rezervace, r.stav
    FROM rezervace r
    JOIN lekce l ON r.lekce_id = l.id
    WHERE r.uzivatel_id = :uid
    ORDER BY l.datum DESC, l.cas DESC
");
$stmt->execute([':uid' => $uid]);
$rezervace = $stmt->fetchAll();

function formatDatum($datum) {
    $dny = ['Neděle','Pondělí','Úterý','Středa','Čtvrtek','Pátek','Sobota'];
    $mesice = ['','ledna','února','března','dubna','května','června','července','srpna','září','října','listopadu','prosince'];
    $ts = strtotime($datum);
    return $dny[date('w', $ts)] . ' ' . date('j', $ts) . '. ' . $mesice[(int)date('n', $ts)];
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moje rezervace – ZenFlow</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="header">
    <a href="index.php" class="logo">🧘 ZenFlow</a>
    <nav class="nav-links">
        <a href="moje_rezervace.php">Moje rezervace</a>
        <span class="user-name">👤 <?= htmlspecialchars($_SESSION['uzivatel']['jmeno']) ?></span>
        <a href="odhlasit.php" class="btn-outline">Odhlásit</a>
    </nav>
</header>

<main class="container">
    <h1 class="page-title">Moje rezervace</h1>

    <?php if (empty($rezervace)): ?>
        <div class="empty-state">
            <p>Zatím nemáte žádné rezervace.</p>
            <a href="index.php" class="btn-reserve">Prohlédnout lekce</a>
        </div>
    <?php else: ?>
        <div class="lekce-grid">
            <?php foreach ($rezervace as $r): ?>
            <div class="lekce-card <?= $r['stav'] === 'zrusena' ? 'cancelled' : '' ?>">
                <div class="lekce-emoji"><?= htmlspecialchars($r['emoji']) ?></div>
                <div class="lekce-body">
                    <div class="lekce-datum"><?= formatDatum($r['datum']) ?> · <?= substr($r['cas'], 0, 5) ?></div>
                    <h3 class="lekce-nazev"><?= htmlspecialchars($r['nazev']) ?></h3>
                    <p class="lekce-instruktor">👩‍🏫 <?= htmlspecialchars($r['instruktor']) ?> · ⏱ <?= $r['trvani_min'] ?> min</p>
                    <div class="lekce-footer">
                        <span class="stav-badge stav-<?= $r['stav'] ?>">
                            <?= $r['stav'] === 'aktivni' ? '✅ Aktivní' : '❌ Zrušena' ?>
                        </span>
                        <?php if ($r['stav'] === 'aktivni' && $r['datum'] >= date('Y-m-d')): ?>
                        <form action="akce.php" method="POST">
                            <input type="hidden" name="akce" value="zrusit">
                            <input type="hidden" name="lekce_id" value="<?= (int)$r['id'] ?>">
                            <button type="submit" class="btn-cancel">Zrušit</button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<footer class="footer">
    <p>© 2025 ZenFlow Yoga Studio</p>
</footer>
<script src="js/script.js"></script>
</body>
</html>
