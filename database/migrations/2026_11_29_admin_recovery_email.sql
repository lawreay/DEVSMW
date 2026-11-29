-- Add a configured recovery email address to administrator accounts.
-- Existing accounts remain NULL until an administrator saves an address
-- from Admin > Account Security after signing in.
ALTER TABLE admin_users
    ADD COLUMN email VARCHAR(254) NULL AFTER display_name;
