<?php
session_start();
require_once 'config.php';

$pdo = pripojDB();
$zprava = $_SESSION['zprava'] ?? '';
unset($_SESSION['zprava']);

// Načtení lekcí s počtem rezervací
$stmt = $pdo->query("
    SELECT l.*,
        (SELECT COUNT(*) FROM rezervace r WHERE r.lekce_id = l.id AND r.stav = 'aktivni') AS obsazeno
    FROM lekce l
    WHERE l.datum >= CURDATE()
    ORDER BY l.datum, l.cas
");
$lekce = $stmt->fetchAll();

// Rezervace přihlášeného uživatele
$mojeRezervace = [];
if (!empty($_SESSION['uzivatel'])) {
    $stmt2 = $pdo->prepare("SELECT lekce_id FROM rezervace WHERE uzivatel_id = :uid AND stav = 'aktivni'");
    $stmt2->execute([':uid' => $_SESSION['uzivatel']['id']]);
    $mojeRezervace = array_column($stmt2->fetchAll(), 'lekce_id');
}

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
    <title>ZenFlow Yoga Studio</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="header">
    <div class="logo">🧘 ZenFlow</div>
    <nav class="nav-links">
        <?php if (!empty($_SESSION['uzivatel'])): ?>
            <a href="moje_rezervace.php">Moje rezervace</a>
            <span class="user-name">👤 <?= htmlspecialchars($_SESSION['uzivatel']['jmeno']) ?></span>
            <a href="odhlasit.php" class="btn-outline">Odhlásit</a>
        <?php else: ?>
            <a href="prihlasit.php">Přihlásit</a>
            <a href="registrace.php" class="btn-outline">Registrace</a>
        <?php endif; ?>
    </nav>
</header>

<div class="hero">
    <h1>Najdi svůj klid</h1>
    <p>Rezervuj si místo na naší jogové lekci</p>
</div>

<main class="container">
    <?php if ($zprava): ?>
        <div class="alert alert-success"><?= htmlspecialchars($zprava) ?></div>
    <?php endif; ?>

    <h2 class="section-title">Nadcházející lekce</h2>

    <div class="lekce-grid">
        <?php foreach ($lekce as $l):
            $volno = $l['kapacita'] - $l['obsazeno'];
            $rezervovano = in_array($l['id'], $mojeRezervace);
            $plno = $volno <= 0;
        ?>
        <div class="lekce-card <?= $rezervovano ? 'reserved' : '' ?> <?= $plno && !$rezervovano ? 'full' : '' ?>">
            <div class="lekce-emoji"><?= htmlspecialchars($l['emoji']) ?></div>
            <div class="lekce-body">
                <div class="lekce-datum"><?= formatDatum($l['datum']) ?> · <?= substr($l['cas'], 0, 5) ?></div>
                <h3 class="lekce-nazev"><?= htmlspecialchars($l['nazev']) ?></h3>
                <p class="lekce-instruktor">👩‍🏫 <?= htmlspecialchars($l['instruktor']) ?> · ⏱ <?= $l['trvani_min'] ?> min</p>
                <p class="lekce-popis"><?= htmlspecialchars($l['popis']) ?></p>
                <div class="lekce-footer">
                    <span class="kapacita <?= $volno <= 2 ? 'low' : '' ?>">
                        <?= $plno ? '❌ Plno' : "✅ Volných míst: $volno" ?>
                    </span>
                    <?php if ($rezervovano): ?>
                        <form action="akce.php" method="POST">
                            <input type="hidden" name="akce" value="zrusit">
                            <input type="hidden" name="lekce_id" value="<?= (int)$l['id'] ?>">
                            <button type="submit" class="btn-cancel">Zrušit rezervaci</button>
                        </form>
                    <?php elseif (!$plno): ?>
                        <?php if (!empty($_SESSION['uzivatel'])): ?>
                            <form action="akce.php" method="POST">
                                <input type="hidden" name="akce" value="rezervovat">
                                <input type="hidden" name="lekce_id" value="<?= (int)$l['id'] ?>">
                                <button type="submit" class="btn-reserve">Rezervovat</button>
                            </form>
                        <?php else: ?>
                            <a href="prihlasit.php" class="btn-reserve">Přihlásit a rezervovat</a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</main>

<footer class="footer">
    <p>© 2025 ZenFlow Yoga Studio</p>
</footer>

</body>
</html>
