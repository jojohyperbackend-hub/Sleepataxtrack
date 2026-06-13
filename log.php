<?php
require_once 'config.php';

$error = null;
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sleep_time = $_POST['sleep_time'] ?? '';
    $wake_time  = $_POST['wake_time'] ?? '';
    $notes      = trim($_POST['notes'] ?? '');

    if (empty($sleep_time) || empty($wake_time)) {
        $error = 'SLEEP TIME DAN WAKE TIME WAJIB DIISI.';
    } elseif (strtotime($wake_time) <= strtotime($sleep_time)) {
        $error = 'WAKE TIME HARUS LEBIH BESAR DARI SLEEP TIME.';
    } else {
        $duration = (strtotime($wake_time) - strtotime($sleep_time)) / 3600;

        $stmt = $pdo->prepare('INSERT INTO sleep_logs (sleep_time, wake_time, duration, notes) VALUES (?, ?, ?, ?)');
        $stmt->execute([$sleep_time, $wake_time, round($duration, 2), $notes ?: null]);

        header('Location: index.php?saved=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LOG TIDUR — SLEEP TRACKER</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <header>
    <span class="logo">◈ SLEEP TRACKER</span>
    <span class="clock" id="live-clock">--:--:--</span>
  </header>

  <main>
    <div class="panel">
      <h1 class="panel-title">▸ LOG TIDUR</h1>

      <?php if ($error): ?>
        <div class="banner banner--danger">
          ✕ <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="log.php">
        <div class="form-group">
          <label for="sleep_time">WAKTU MULAI TIDUR</label>
          <input
            type="datetime-local"
            id="sleep_time"
            name="sleep_time"
            value="<?= htmlspecialchars($_POST['sleep_time'] ?? '') ?>"
            required
          >
        </div>

        <div class="form-group">
          <label for="wake_time">WAKTU BANGUN</label>
          <input
            type="datetime-local"
            id="wake_time"
            name="wake_time"
            value="<?= htmlspecialchars($_POST['wake_time'] ?? '') ?>"
            required
          >
        </div>

        <div class="form-group">
          <label for="notes">CATATAN <span class="label-opt">(OPSIONAL)</span></label>
          <input
            type="text"
            id="notes"
            name="notes"
            placeholder="misal: susah tidur, mimpi buruk..."
            maxlength="255"
            value="<?= htmlspecialchars($_POST['notes'] ?? '') ?>"
          >
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn--primary">[ SIMPAN LOG ]</button>
          <a href="index.php" class="btn btn--ghost">[ BATAL ]</a>
        </div>
      </form>
    </div>
  </main>

  <script>
    function tick() {
      document.getElementById('live-clock').textContent =
        new Date().toTimeString().slice(0, 8);
    }
    setInterval(tick, 1000);
    tick();
  </script>
</body>
</html>
