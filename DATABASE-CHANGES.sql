-- Piliin muna ang database na buwangan sa phpMyAdmin.
-- Idempotent ito: ligtas ulitin kung nagawa na ang table.
CREATE TABLE IF NOT EXISTS `events` (
  `event_date` DATE NOT NULL,
  `event_name` VARCHAR(120) NOT NULL DEFAULT '',
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`event_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Walang dagdag na column para sa Draw:
-- ang kasalukuyang fights.winner VARCHAR(6) ay nag-iimbak ng 'draw'.
-- Sa Draw, itinatala ng report/export ang a_parada + b_parada bilang refund
-- at ₱0 na kita ng bahay; report lamang ito at walang aktuwal na payout.
