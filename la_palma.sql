-- =========================================
-- PENGGUNA (Admin & Resepsionis)
-- =========================================
CREATE TABLE pengguna (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(150) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(150) NOT NULL,
    role ENUM('admin','resepsionis') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =========================================
-- DATA TAMU
-- =========================================
CREATE TABLE data_tamu (
    id_tamu INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(150) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    alamat TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =========================================
-- AKUN LOGIN TAMU
-- =========================================
CREATE TABLE akun_tamu (
    id_akun INT AUTO_INCREMENT PRIMARY KEY,
    id_tamu INT NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(150) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_akun_tamu FOREIGN KEY (id_tamu) REFERENCES data_tamu(id_tamu) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =========================================
-- FASILITAS UMUM HOTEL
-- =========================================
CREATE TABLE facilities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    foto VARCHAR(255),
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =========================================
-- DETAIL KAMAR
-- =========================================
CREATE TABLE kamar (
    id_kamar INT AUTO_INCREMENT PRIMARY KEY,
    nama_kamar VARCHAR(150) NOT NULL COMMENT 'contoh: King Bed Fitness Room',
    tipe ENUM('Deluxe','Suite','President') NOT NULL,
    deskripsi TEXT,
    jumlah_tamu INT DEFAULT 2 COMMENT 'Kapasitas tamu, default 2',
    harga_per_malam DECIMAL(10,2) NOT NULL,
    status ENUM('tersedia','dipesan','maintenance') DEFAULT 'tersedia',
    foto VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =========================================
-- RESERVASI
-- =========================================
CREATE TABLE reservasi (
    id_reservasi INT AUTO_INCREMENT PRIMARY KEY,
    id_akun INT NOT NULL,
    tanggal_reservasi DATETIME NOT NULL,
    tanggal_checkin DATE NOT NULL,
    tanggal_checkout DATE NOT NULL,
    status ENUM('pending','confirmed','cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_reservasi_akun FOREIGN KEY (id_akun) REFERENCES akun_tamu(id_akun) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =========================================
-- DETAIL RESERVASI (multi kamar per reservasi)
-- =========================================
CREATE TABLE detail_reservasi (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_reservasi INT NOT NULL,
    id_kamar INT NOT NULL,
    jumlah_malam INT NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_detail_reservasi FOREIGN KEY (id_reservasi) REFERENCES reservasi(id_reservasi) ON DELETE CASCADE,
    CONSTRAINT fk_detail_kamar FOREIGN KEY (id_kamar) REFERENCES kamar(id_kamar) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =========================================
-- TRANSAKSI (Midtrans Integration)
-- =========================================
CREATE TABLE transaksi (
    id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
    id_reservasi INT NOT NULL,
    order_id VARCHAR(100) UNIQUE NOT NULL COMMENT 'Order ID dari sistem',
    transaction_id VARCHAR(100) COMMENT 'ID transaksi dari Midtrans',
    payment_type VARCHAR(50) COMMENT 'Jenis pembayaran, contoh: bank_transfer, gopay, ovo',
    gross_amount DECIMAL(10,2) NOT NULL COMMENT 'Total pembayaran',
    va_number VARCHAR(50) COMMENT 'Nomor Virtual Account',
    bank VARCHAR(50) COMMENT 'Bank untuk VA transfer',
    status ENUM('pending','settlement','cancel','expire','deny') DEFAULT 'pending',
    transaction_time DATETIME,
    settlement_time DATETIME COMMENT 'Waktu pembayaran berhasil',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_transaksi_reservasi FOREIGN KEY (id_reservasi) REFERENCES reservasi(id_reservasi) ON DELETE CASCADE
) ENGINE=InnoDB;
