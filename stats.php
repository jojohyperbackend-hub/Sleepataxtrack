<?php
require_once 'config.php';

$logs = $pdo->query('
    SELECT * FROM sleep_logs
    WHERE sleep_time >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    ORDER BY sleep_time DESC
')->fetchAll();

$avg = $pdo->query('
    SELECT AVG(duration) as avg_dur FROM sleep_logs
    WHERE sleep_time >= DATE_SUB(NOW(), INTERVAL 7 DAY)
')->fetch();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>STATISTIK — SLEEP TRACKER</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <header>
    <span class="logo">◈ SLEEP TRACKER</span>
    <span class="clock" id="live-clock">--:--:--</span>
  </header>

  <main>
    <div class="panel">
      <h1 class="panel-title">▸ STATISTIK 7 HARI TERAKHIR</h1>

      <?php if ($avg['avg_dur']): ?>
        <div class="stats-summary">
          <span class="stat-label">RATA-RATA DURASI</span>
          <span class="display-number <?= $avg['avg_dur'] < 7 ? 'text-danger' : '' ?>">
            <?= number_format($avg['avg_dur'], 1) ?>
          </span>
          <span class="display-unit">JAM / MALAM</span>
        </div>
      <?php endif; ?>

      <?php if (!empty($logs)): ?>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>TANGGAL</th>
                <th>JAM TIDUR</th>
                <th>JAM BANGUN</th>
                <th>DURASI</th>
                <th>CATATAN</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($logs as $log): ?>
                <tr class="<?= $log['duration'] < 7 ? 'row--danger' : '' ?>">
                  <td><?= date('d M Y', strtotime($log['sleep_time'])) ?></td>
                  <td><?= date('H:i', strtotime($log['sleep_time'])) ?></td>
                  <td><?= date('H:i', strtotime($log['wake_time'])) ?></td>
                  <td><?= number_format($log['duration'], 1) ?> JAM</td>
                  <td class="td-dim"><?= $log['notes'] ? htmlspecialchars($log['notes']) : '—' ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <p class="empty-state">— BELUM ADA DATA 7 HARI TERAKHIR —</p>
      <?php endif; ?>

      <div class="form-actions">
        <a href="index.php" class="btn btn--ghost">[ KEMBALI ]</a>
        <a href="log.php" class="btn btn--primary">[ CATAT TIDUR ]</a>
      </div>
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