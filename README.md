# ◈ SLEEP TRACKER

Aplikasi web untuk memantau dan menganalisis pola tidur harian. Dibangun dengan PHP Native dan MySQL.

---

## Tech Stack

| Komponen | Teknologi |
|----------|-----------|
| Backend  | PHP Native |
| Database | MySQL |
| Frontend | HTML + CSS Native |
| Server   | Apache (XAMPP / Laragon) |

---

## Struktur Project

```
sleep-tracker/
├── index.php        # Dashboard utama
├── log.php          # Form input tidur
├── stats.php        # Statistik mingguan
├── config.php       # Koneksi database
└── assets/
    └── style.css    # Styling global
```

---

## Instalasi

### Pilih Local Server

Gunakan salah satu:

- **XAMPP** — [https://www.apachefriends.org](https://www.apachefriends.org)
- **Laragon** — [https://laragon.org](https://laragon.org)

---

### 1. Copy Project

**XAMPP**
```
C:/xampp/htdocs/sleep-tracker/
```

**Laragon**
```
C:/laragon/www/sleep-tracker/
```

---

### 2. Setup Database

Pilih salah satu cara:

#### Via HeidiSQL

1. Buka HeidiSQL → Connect ke server lokal
2. Klik kanan di panel kiri → **Create new** → **Database**
3. Beri nama `sleep_tracker` → klik **OK**
4. Klik database `sleep_tracker` → tab **Query**
5. Paste query berikut lalu klik **Execute** (F9):

```sql
CREATE TABLE IF NOT EXISTS `sleep_logs` (
  `id`         INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `sleep_time` DATETIME      NOT NULL,
  `wake_time`  DATETIME      NOT NULL,
  `duration`   DECIMAL(4,2)  NOT NULL,
  `notes`      VARCHAR(255)      NULL,
  `created_at` TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_sleep_time` (`sleep_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `sleep_targets` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `sleep_target` TIME         NOT NULL,
  `wake_target`  TIME         NOT NULL,
  `updated_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `sleep_targets` (`sleep_target`, `wake_target`)
VALUES ('23:00:00', '06:00:00');
```

#### Via phpMyAdmin

1. Buka `http://localhost/phpmyadmin`
2. Klik **New** di sidebar kiri
3. Beri nama database `sleep_tracker` → klik **Create**
4. Pilih database `sleep_tracker` → tab **SQL**
5. Paste query di atas lalu klik **Go**

---

### 3. Konfigurasi Koneksi

Buka `config.php`, sesuaikan jika perlu:

```php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'sleep_tracker');
define('DB_USER', 'root');
define('DB_PASS', '');
```

> Laragon dan XAMPP default user `root` tanpa password.

---

### 4. Jalankan Aplikasi

Pastikan Apache dan MySQL aktif, lalu buka browser:

**XAMPP**
```
http://localhost/sleep-tracker/
```

**Laragon**
```
http://sleep-tracker.test/
```

> Laragon otomatis membuat virtual host berdasarkan nama folder.

---

## Fitur

### Dashboard (`index.php`)
- Log tidur terbaru
- Rata-rata durasi tidur 7 hari terakhir
- Form target jam tidur dan bangun
- Banner peringatan otomatis jika melewati target

### Log Tidur (`log.php`)
- Input waktu mulai tidur dan waktu bangun
- Durasi dihitung otomatis
- Field catatan opsional
- Validasi: wake time harus lebih besar dari sleep time

### Statistik Mingguan (`stats.php`)
- Data 7 hari terakhir dalam tabel
- Rata-rata durasi mingguan
- Baris merah jika durasi < 7 jam

---

## Validasi & Rules

| Kondisi | Aksi |
|---------|------|
| `wake_time` ≤ `sleep_time` | Error, form tidak submit |
| Durasi < 7 jam | Baris merah di tabel statistik |
| Waktu ≥ `sleep_target` | Banner "Sudah waktunya tidur!" |
| Waktu ≥ `wake_target` | Banner "Sudah waktunya bangun!" |

---

## Skema Database

### `sleep_logs`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id` | INT UNSIGNED | Primary key |
| `sleep_time` | DATETIME | Waktu mulai tidur |
| `wake_time` | DATETIME | Waktu bangun |
| `duration` | DECIMAL(4,2) | Durasi dalam jam |
| `notes` | VARCHAR(255) | Catatan opsional |
| `created_at` | TIMESTAMP | Waktu input |

### `sleep_targets`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id` | INT UNSIGNED | Primary key |
| `sleep_target` | TIME | Target jam tidur |
| `wake_target` | TIME | Target jam bangun |
| `updated_at` | TIMESTAMP | Waktu update terakhir |