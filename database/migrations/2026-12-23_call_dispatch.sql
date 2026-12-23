-- 2026-12-23 (Mimi): dispatcher part 4B, sending a crew to a call.
-- Adds 3 columns to incidents. Nothing is removed or changed.
--   assigned_at  when the dispatcher pressed Send
--   accepted_at  when the crew pressed Accept (NULL = still waiting for their answer)
--   declined_by  the last crew who said no (so the dispatcher does not send them again)
ALTER TABLE incidents
  ADD COLUMN assigned_at DATETIME NULL AFTER assigned_crew_id,
  ADD COLUMN accepted_at DATETIME NULL AFTER assigned_at,
  ADD COLUMN declined_by INT UNSIGNED NULL AFTER accepted_at,
  ADD CONSTRAINT fk_inc_declined FOREIGN KEY (declined_by) REFERENCES users(user_id) ON DELETE SET NULL;
