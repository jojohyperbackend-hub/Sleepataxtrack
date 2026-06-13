<?php
require_once 'config.php';

$target = $pdo->query('SELECT * FROM sleep_targets ORDER BY id DESC LIMIT 1')->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sleep_target'])) {
    $sleep_target = $_POST['sleep_target'];
    $wake_target  = $_POST['wake_target'];

    if ($target) {
        $stmt = $pdo->prepare('UPDATE sleep_targets SET sleep_target = ?, wake_target = ? WHERE id = ?');
        $stmt->execute([$sleep_target, $wake_target, $target['id']]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO sleep_targets (sleep_target, wake_target) VALUES (?, ?)');
        $stmt->execute([$sleep_target, $wake_target]);
    }

    header('Location: index.php');
    exit;
}

$latest = $pdo->query('SELECT * FROM sleep_logs ORDER BY created_at DESC LIMIT 1')->fetch();

$avg = $pdo->query('SELECT AVG(duration) as avg_dur FROM sleep_logs WHERE sleep_time >= DATE_SUB(NOW(), INTERVAL 7 DAY)')->fetch();

$now = new DateTime();
$banners = [];

if ($target) {
    $sleep_target_dt = DateTime::createFromFormat('H:i:s', $target['sleep_target']);
    $wake_target_dt  = DateTime::createFromFormat('H:i:s', $target['wake_target']);

    $now_time = (int)$now->format('Hi');
    $sleep_time = (int)$sleep_target_dt->format('Hi');
    $wake_time  = (int)$wake_target_dt->format('Hi');

    if ($now_time >= $sleep_time) {
        $banners[] = ['type' => 'sleep', 'msg' => 'SUDAH WAKTUNYA TIDUR!'];
    }
    if ($now_time >= $wake_time) {
        $banners[] = ['type' => 'wake', 'msg' => 'SUDAH WAKTUNYA BANGUN!'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SLEEP TRACKER</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <header>
    <span class="logo">◈ SLEEP TRACKER</span>
    <span class="clock" id="live-clock">--:--:--</span>
  </header>

  <main>
    <?php if (!empty($banners)): ?>
      <div id="banners">
        <?php foreach ($banners as $i => $b): ?>
          <div class="banner" id="banner-<?= $i ?>">
            ▸ <?= htmlspecialchars($b['msg']) ?>
            <button class="banner-dismiss" onclick="document.getElementById('banner-<?= $i ?>').remove()">✕</button>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if (isset($_GET['saved'])): ?>
      <div class="banner banner--ok" id="banner-saved">
        ✓ LOG TIDUR BERHASIL DISIMPAN.
        <button class="banner-dismiss" onclick="document.getElementById('banner-saved').remove()">✕</button>
      </div>
    <?php endif; ?>

    <div class="grid-two">
      <div class="panel">
        <h2 class="panel-title">▸ LOG MALAM INI</h2>
        <?php if ($latest): ?>
          <div class="stat-row"><span class="stat-label">TIDUR</span><span class="stat-value"><?= date('H:i', strtotime($latest['sleep_time'])) ?></span></div>
          <div class="stat-row"><span class="stat-label">BANGUN</span><span class="stat-value"><?= date('H:i', strtotime($latest['wake_time'])) ?></span></div>
          <div class="stat-row"><span class="stat-label">DURASI</span><span class="stat-value <?= $latest['duration'] < 7 ? 'text-danger' : '' ?>"><?= number_format($latest['duration'], 1) ?> JAM</span></div>
          <?php if ($latest['notes']): ?>
            <div class="stat-row"><span class="stat-label">CATATAN</span><span class="stat-value stat-value--dim"><?= htmlspecialchars($latest['notes']) ?></span></div>
          <?php endif; ?>
        <?php else: ?>
          <p class="empty-state">— BELUM ADA LOG —</p>
        <?php endif; ?>
      </div>

      <div class="panel">
        <h2 class="panel-title">▸ RATA-RATA MINGGUAN</h2>
        <?php if ($avg['avg_dur']): ?>
          <div class="display-number <?= $avg['avg_dur'] < 7 ? 'text-danger' : '' ?>">
            <?= number_format($avg['avg_dur'], 1) ?>
          </div>
          <p class="display-unit">JAM / MALAM</p>
        <?php else: ?>
          <p class="empty-state">— BELUM ADA DATA —</p>
        <?php endif; ?>
      </div>
    </div>

    <div class="panel">
      <h2 class="panel-title">▸ TARGET TIDUR</h2>
      <form method="POST" action="index.php">
        <div class="form-inline">
          <div class="form-group">
            <label for="sleep_target">TARGET TIDUR</label>
            <input type="time" id="sleep_target" name="sleep_target"
              value="<?= $target ? substr($target['sleep_target'], 0, 5) : '23:00' ?>" required>
          </div>
          <div class="form-group">
            <label for="wake_target">TARGET BANGUN</label>
            <input type="time" id="wake_target" name="wake_target"
              value="<?= $target ? substr($target['wake_target'], 0, 5) : '06:00' ?>" required>
          </div>
          <button type="submit" class="btn btn--primary">[ SIMPAN TARGET ]</button>
        </div>
      </form>
    </div>

    <div class="form-actions">
      <a href="log.php" class="btn btn--primary">[ CATAT TIDUR ]</a>
      <a href="stats.php" class="btn btn--ghost">[ LIHAT STATISTIK ]</a>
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