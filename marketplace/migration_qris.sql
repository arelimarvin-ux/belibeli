USE belibeli_db;
ALTER TABLE payments MODIFY method ENUM('transfer_bank','ewallet','qris','cod') NOT NULL;
