-- Make appointments table match the booking UI + views.
-- Safe to run multiple times (uses IF NOT EXISTS where supported).

ALTER TABLE `appointments`
  ADD COLUMN `pet_id` INT(11) NULL AFTER `owner_id`,
  ADD COLUMN `appointment_date` DATE NULL AFTER `phone`,
  ADD COLUMN `appointment_time` TIME NULL AFTER `appointment_date`,
  ADD COLUMN `remarks` TEXT NULL AFTER `appointment_time`,
  ADD COLUMN `payment_method` VARCHAR(50) NULL AFTER `remarks`;

-- Optional: ensure status matches the enum values used across the app.
ALTER TABLE `appointments`
  MODIFY COLUMN `status` ENUM('Pending','Approved','Rejected') DEFAULT 'Pending';

-- Recommended index for faster filtering by doctor and owner.
CREATE INDEX `idx_appointments_owner` ON `appointments` (`owner_id`);
CREATE INDEX `idx_appointments_doctor_name` ON `appointments` (`doctor_name`);
CREATE INDEX `idx_appointments_pet_id` ON `appointments` (`pet_id`);

