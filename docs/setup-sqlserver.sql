-- ============================================================
-- FILE: docs/setup-sqlserver.sql
-- Script setup SQL Server untuk PsikoTest Online
-- Jalankan sebagai Administrator sebelum migrasi
-- ============================================================

-- 1. Buat Database
USE master;
GO

IF NOT EXISTS (SELECT name FROM sys.databases WHERE name = 'psikotest_db')
BEGIN
    CREATE DATABASE psikotest_db
        COLLATE Indonesian_CI_AS;   -- Collation Bahasa Indonesia
END
GO

USE psikotest_db;
GO

-- 2. Buat Login & User (ganti password sesuai kebutuhan)
IF NOT EXISTS (SELECT name FROM sys.server_principals WHERE name = 'psikotest_user')
BEGIN
    CREATE LOGIN psikotest_user
        WITH PASSWORD = 'P@ssw0rd#PsikoTest2024!';
END
GO

IF NOT EXISTS (SELECT name FROM sys.database_principals WHERE name = 'psikotest_user')
BEGIN
    CREATE USER psikotest_user FOR LOGIN psikotest_user;
    EXEC sp_addrolemember 'db_owner', 'psikotest_user';
END
GO

-- 3. Aktifkan Full-Text Search (untuk pencarian soal)
IF NOT EXISTS (
    SELECT * FROM sys.fulltext_catalogs WHERE name = 'psikotest_ft'
)
BEGIN
    CREATE FULLTEXT CATALOG psikotest_ft AS DEFAULT;
END
GO

PRINT '✅ Database psikotest_db berhasil dibuat!';
PRINT '   Login: psikotest_user';
GO
