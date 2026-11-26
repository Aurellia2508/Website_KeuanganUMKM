CREATE DATABASE IF NOT EXISTS keuangan_umkm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE keuangan_umkm;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 username VARCHAR(50) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE accounts (
 id INT AUTO_INCREMENT PRIMARY KEY,
 code VARCHAR(10) NOT NULL UNIQUE,
 name VARCHAR(100) NOT NULL,
 type ENUM('asset','liability','equity','revenue','expense') NOT NULL,
 normal_balance ENUM('debit','credit') NOT NULL,
 is_active TINYINT(1) DEFAULT 1
);

CREATE TABLE journal_entries (
 id BIGINT AUTO_INCREMENT PRIMARY KEY,
 entry_date DATE NOT NULL,
 reference_no VARCHAR(40) NOT NULL UNIQUE,
 description VARCHAR(255) NOT NULL,
 created_by INT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_journal_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE journal_lines (
 id BIGINT AUTO_INCREMENT PRIMARY KEY,
 journal_entry_id BIGINT NOT NULL,
 account_id INT NOT NULL,
 description VARCHAR(255) NULL,
 debit DECIMAL(15,2) NOT NULL DEFAULT 0,
 credit DECIMAL(15,2) NOT NULL DEFAULT 0,
 CONSTRAINT fk_line_entry FOREIGN KEY (journal_entry_id) REFERENCES journal_entries(id) ON DELETE CASCADE,
 CONSTRAINT fk_line_account FOREIGN KEY (account_id) REFERENCES accounts(id),
 CHECK (debit >= 0 AND credit >= 0),
 CHECK (NOT (debit > 0 AND credit > 0))
);

INSERT INTO users(name, username, password) VALUES
('Administrator UMKM','admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.');

INSERT INTO accounts(code,name,type,normal_balance) VALUES
('1001','Kas','asset','debit'),
('1002','Bank','asset','debit'),
('1101','Piutang Usaha','asset','debit'),
('1201','Persediaan Bahan Baku','asset','debit'),
('1501','Peralatan','asset','debit'),
('1502','Akumulasi Penyusutan Peralatan','asset','credit'),
('2001','Utang Usaha','liability','credit'),
('2101','Utang Bank','liability','credit'),
('3001','Modal Pemilik','equity','credit'),
('3101','Prive Pemilik','equity','debit'),
('4001','Penjualan','revenue','credit'),
('5001','Beban Bahan Baku','expense','debit'),
('5002','Beban Gaji','expense','debit'),
('5003','Beban Sewa','expense','debit'),
('5004','Beban Listrik dan Air','expense','debit'),
('5005','Beban Penyusutan','expense','debit');
