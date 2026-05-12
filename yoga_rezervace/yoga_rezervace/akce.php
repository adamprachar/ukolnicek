<?php
session_start();
require_once 'config.php';

if (empty($_SESSION['uzivatel'])) {
    header('Location: prihlasit.php');
    exit;
}

$akce = $_POST['akce'] ?? '';
$lekceid = (int)($_POST['lekce_id'] ?? 0);
$uid = (int)$_SESSION['uzivatel']['id'];
$pdo = pripojDB();

if ($akce === 'rezervovat' && $lekceid > 0) {
    // Ověř že lekce existuje a má volná místa
    $stmt = $pdo->prepare("
        SELECT l.id, l.kapacita,
            (SELECT COUNT(*) FROM rezervace r WHERE r.lekce_id = l.id AND r.stav = 'aktivni') AS obsazeno
        FROM lekce l WHERE l.id = :id AND l.datum >= CURDATE()
    ");
    $stmt->execute([':id' => $lekceid]);
    $lekce = $stmt->fetch();

    if ($lekce && ($lekce['kapacita'] - $lekce['obsazeno']) > 0) {
        // Zkus vložit (UNIQUE KEY zabrání duplicitě)
        try {
            $ins = $pdo->prepare("INSERT INTO rezervace (uzivatel_id, lekce_id) VALUES (:uid, :lid)");
            $ins->execute([':uid' => $uid, ':lid' => $lekceid]);
            $_SESSION['zprava'] = 'Rezervace byla úspěšně provedena! 🧘';
        } catch (PDOException $e) {
            // Duplicitní rezervace — obnov pokud byla zrušena
            $upd = $pdo->prepare("UPDATE rezervace SET stav='aktivni' WHERE uzivatel_id=:uid AND lekce_id=:lid");
            $upd->execute([':uid' => $uid, ':lid' => $lekceid]);
            $_SESSION['zprava'] = 'Rezervace obnovena! 🧘';
        }
    } else {
        $_SESSION['zprava'] = 'Lekce je již plná nebo neexistuje.';
    }
}

if ($akce === 'zrusit' && $lekceid > 0) {
    $stmt = $pdo->prepare("UPDATE rezervace SET stav='zrusena' WHERE uzivatel_id=:uid AND lekce_id=:lid");
    $stmt->execute([':uid' => $uid, ':lid' => $lekceid]);
    $_SESSION['zprava'] = 'Rezervace byla zrušena.';
}

header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'index.php'));
exit;
