-- database/migrations/2026-12-21_transfer_observations.sql (Mimi)
-- Community drivers tick what they can see about the patient (bleeding, in labour, ...).
-- Run this ONCE on a database made before 21 Dec 2026 (phpMyAdmin > bedlink > SQL > paste > Go).
-- New databases already get the column from schema.sql.
ALTER TABLE transfers
  ADD COLUMN observations JSON NULL AFTER blood_units;
