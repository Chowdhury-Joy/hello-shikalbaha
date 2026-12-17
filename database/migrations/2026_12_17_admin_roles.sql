-- Admin roles: super_admin (everything), client_admin (everything except managing
-- super-admins and client admins), editor (content only: no deleting, no alert
-- phone numbers, no settings, no admins). Accounts that exist already become super-admins.
ALTER TABLE admins ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'super_admin' AFTER password_hash;
ALTER TABLE admins ALTER COLUMN role SET DEFAULT 'editor';
