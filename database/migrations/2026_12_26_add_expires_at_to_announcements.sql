-- Add optional auto-expiry date to announcements
ALTER TABLE `announcements`
    ADD COLUMN `expires_at` DATE NULL AFTER `is_active`;
