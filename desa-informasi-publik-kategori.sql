use db_desa; --name

drop table if exists tbMasterInformasiPublikKategori;
create table tbMasterInformasiPublikKategori (
	informasiPublikKategoriID VARCHAR(15) PRIMARY KEY,
    informasiPublikKategoriNama VARCHAR(150),
    informasiPublikKategoriCreate DATETIME DEFAULT NOW()
);

-- STORED PROCEDURE SELECT ALL & SELECT BY ID
DROP PROCEDURE IF EXISTS informasiPublikKategoriGet;
DELIMITER $$
CREATE PROCEDURE informasiPublikKategoriGet(
	IN keyword VARCHAR(200))
BEGIN
	DROP TABLE IF EXISTS temp; DROP TABLE IF EXISTS temp1;
    CREATE TEMPORARY TABLE temp SELECT * FROM tbMasterInformasiPublikKategori;
	CREATE TEMPORARY TABLE temp1 SELECT * FROM temp; DELETE FROM temp1;
    
    IF (keyword <> '') THEN
		INSERT INTO temp1 SELECT * FROM temp WHERE (informasiPublikKategoriID=keyword);
        DELETE FROM temp; INSERT INTO temp SELECT * FROM temp1; SELECT * FROM temp1;
	ELSE
		-- SELECT * FROM tbMasterInformasiPublikKategori;
        		SELECT produkHukumID, produkHukumJenisNama, produkHukumJudul, produkHukumJenis, produkHukumNomor, produkHukumTahun, produkHukumTentang, 
			produkHukumPeriodeAktif, produkHukumKeterangan, produkHukumTglUpload, produkHukumTglUbah, produkHukumUpload, produkHukumDokumen, produkHukumStatus
		FROM tbProdukHukum 
		LEFT JOIN tbMasterprodukHukumJenis ON tbProdukHukum.produkHukumJenis = tbMasterprodukHukumJenis.produkHukumJenisID;
	END IF;
		
	SELECT * FROM temp;
    DROP TABLE temp; DROP TABLE temp1;
    
END $$
DELIMITER ;
CALL informasiPublikKategoriGet('');
CALL informasiPublikKategoriGet('2022032900001');

-- STORED PROCEDURE INSERT & UPDATE
DROP PROCEDURE IF EXISTS informasiPublikKategoriSet;
DELIMITER $$
CREATE PROCEDURE informasiPublikKategoriSet(
	IN idIPKategori VARCHAR(50),
    IN namaIPKategori VARCHAR(150)
    )
BEGIN 
	DECLARE urutan VARCHAR(50) DEFAULT '';
    
	SET idIPKategori = TRIM(idIPKategori) ; 
    SET namaIPKategori = TRIM(namaIPKategori) ; 
    
    IF (namaIPKategori='')
		THEN SELECT TRUE AS ErrCode, 'Data Tidak Lengkap !' AS ErrMsg;
	ELSE
		IF (idIPKategori='') THEN 
			SET idIPKategori = DATE_FORMAT(NOW(), '%Y%m%d');
            SELECT IFNULL(MAX(RIGHT(informasiPublikKategoriID,5)),0) + 1
				INTO urutan FROM tbMasterInformasiPublikKategori WHERE informasiPublikKategoriID LIKE CONCAT(idIPKategori,'%');
			SET idIPKategori = CONCAT(idIPKategori,RIGHT(CONCAT('00000',urutan),5));
            INSERT INTO tbMasterInformasiPublikKategori(informasiPublikKategoriID) VALUES (idIPKategori);commit;
		ELSE
			SELECT informasiPublikKategoriID INTO idIPKategori FROM tbMasterInformasiPublikKategori WHERE MD5(informasiPublikKategoriID) = idIPKategori;
		END IF;
			UPDATE tbMasterInformasiPublikKategori
				SET informasiPublikKategoriNama=namaIPKategori
				WHERE informasiPublikKategoriID=idIPKategori;
            SELECT FALSE AS ErrCode, 'Proses Simpan Data Produk Hukum Jenis Berhasil' AS ErrMsg;
	END IF;
END $$
DELIMITER ;
-- CALL informasiPublikKategoriSet('','Informasi Setiap Saat');
-- CALL informasiPublikKategoriSet('','Informasi Berkala');
-- CALL informasiPublikKategoriSet('','Informasi Dikecualikan');
-- CALL informasiPublikKategoriSet('','Informasi Tetap');
-- CALL informasiPublikKategoriSet('','Informasi Berkala');
-- CALL informasiPublikKategoriSet('','Informasi Insidental');
-- CALL informasiPublikKategoriGet('');

CALL informasiPublikKategoriSet('','Informasi Tetap');
CALL informasiPublikKategoriSet('','Informasi Berkala');
CALL informasiPublikKategoriSet('','Informasi Insidental/Event');
CALL informasiPublikKategoriGet('');

-- STORED PROCEDURE DELETE
DROP PROCEDURE IF EXISTS informasiPublikKategoriDelete;
DELIMITER $$
CREATE PROCEDURE informasiPublikKategoriDelete(
	IN idIPKategori VARCHAR(50))
BEGIN
	IF (TRIM(idIPKategori)='') or (NOT(EXISTS(SELECT * FROM tbMasterInformasiPublikKategori WHERE informasiPublikKategoriID = idIPKategori))) THEN
		SELECT TRUE AS ErrCode, 'ID Produk Hukum Tidak Ditemukan !' AS ErrMsg;
	ELSE 
		DELETE FROM tbMasterInformasiPublikKategori WHERE informasiPublikKategoriID=idIPKategori;
        SELECT FALSE AS ErrCode, 'Data Produk Hukum Berhasil Terhapus' AS ErrMsg;
	END IF;
END $$
DELIMITER ;
CALL informasiPublikKategoriDelete('2022031500004');