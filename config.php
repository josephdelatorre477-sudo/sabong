<?php
// === SETTINGS ===
const DB_HOST = '127.0.0.1';
const DB_NAME = 'buwangan';
const DB_USER = 'root';
const DB_PASS = '';
const PASSWORD_ENCODER = 'pc1-1234';  // PC 1: lahat ng gawain (PALITAN)
const PASSWORD_EDITOR  = 'pc2-1234';  // PC 2: pag-edit ng pusta at final print lang (PALITAN)
date_default_timezone_set('Asia/Manila');
session_start();

function db() {
  static $pdo;
  if ($pdo) return $pdo;
  $pdo = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES => false]);
  $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4');
  $pdo->exec('USE `' . DB_NAME . '`');
  // a = entry sa kaliwa, b = entry sa kanan. Ang Meron ay ang may mas malaking parada (meron_side).
  $pdo->exec('CREATE TABLE IF NOT EXISTS fights(
    id INT AUTO_INCREMENT PRIMARY KEY, event_date DATE NOT NULL, no INT NOT NULL,
    a_name VARCHAR(80) NOT NULL DEFAULT "", b_name VARCHAR(80) NOT NULL DEFAULT "",
    a_parada INT NOT NULL DEFAULT 0, b_parada INT NOT NULL DEFAULT 0,
    winner VARCHAR(6) NOT NULL DEFAULT "", meron_side CHAR(1) NOT NULL DEFAULT "a",
    printed TINYINT NOT NULL DEFAULT 0, rev INT NOT NULL DEFAULT 0,
    UNIQUE KEY uq(event_date,no)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
  $pdo->exec('CREATE TABLE IF NOT EXISTS parada_log(
    id INT AUTO_INCREMENT PRIMARY KEY, fight_id INT NOT NULL, side VARCHAR(6) NOT NULL,
    old_val INT NOT NULL, new_val INT NOT NULL, at DATETIME NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
  $pdo->exec('CREATE TABLE IF NOT EXISTS owners(name VARCHAR(80) PRIMARY KEY) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
  $pdo->exec('CREATE TABLE IF NOT EXISTS events(
    event_date DATE PRIMARY KEY, event_name VARCHAR(120) NOT NULL DEFAULT "",
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');

  // i-convert ang lumang bersyon (meron_/wala_ columns) nang hindi nawawala ang data.
  $old = $pdo->prepare('SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=? AND TABLE_NAME=? AND COLUMN_NAME=?');
  $old->execute([DB_NAME, 'fights', 'meron_name']);
  if ((int)$old->fetchColumn() > 0) {
    $pdo->exec('ALTER TABLE fights CHANGE meron_name a_name VARCHAR(80) NOT NULL DEFAULT "",
      CHANGE wala_name b_name VARCHAR(80) NOT NULL DEFAULT "",
      CHANGE meron_parada a_parada INT NOT NULL DEFAULT 0, CHANGE wala_parada b_parada INT NOT NULL DEFAULT 0,
      ADD COLUMN meron_side CHAR(1) NOT NULL DEFAULT "a"');
    $pdo->exec('UPDATE fights SET winner=IF(winner="meron","a",IF(winner="wala","b","")), meron_side=IF(b_parada>a_parada,"b","a")');
    $pdo->exec('UPDATE parada_log SET side=IF(side="meron","a","b")');
  }
  return $pdo;
}
