-- Jalankan una volta sul database Belibeli esistente.
ALTER TABLE products ADD COLUMN qris_image VARCHAR(255) NULL AFTER image;
