-- 2027-01-01 (Mimi): NBS part 6B, blood requests.
-- A hospital blood bank asks NBS for blood; NBS marks it Sending; the blood bank marks it Received
-- (and its stock goes up in the same step). Adds 1 new table. Nothing else changes.
CREATE TABLE blood_requests (
  request_id      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  hospital_id     INT UNSIGNED NOT NULL,
  blood_type      ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') NOT NULL,
  units_requested SMALLINT UNSIGNED NOT NULL,
  urgency         ENUM('urgent','routine') NOT NULL DEFAULT 'routine',
  note            VARCHAR(200) NULL,
  status          ENUM('open','sending','received','cancelled','declined') NOT NULL DEFAULT 'open',
  units_sent      SMALLINT UNSIGNED NULL,
  decline_reason  VARCHAR(200) NULL,
  requested_by    INT UNSIGNED NULL,
  handled_by      INT UNSIGNED NULL,               -- the NBS officer who pressed Sending or Decline
  received_by     INT UNSIGNED NULL,
  sending_at      DATETIME NULL,
  closed_at       DATETIME NULL,                   -- received, cancelled or declined
  created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_br_hosp FOREIGN KEY (hospital_id)  REFERENCES hospitals(hospital_id) ON DELETE CASCADE,
  CONSTRAINT fk_br_req  FOREIGN KEY (requested_by) REFERENCES users(user_id)         ON DELETE SET NULL,
  CONSTRAINT fk_br_hand FOREIGN KEY (handled_by)   REFERENCES users(user_id)         ON DELETE SET NULL,
  CONSTRAINT fk_br_recv FOREIGN KEY (received_by)  REFERENCES users(user_id)         ON DELETE SET NULL,
  INDEX idx_br_status (status, urgency, created_at),
  INDEX idx_br_hosp   (hospital_id, status)
) ENGINE=InnoDB;
