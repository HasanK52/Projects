CREATE TABLE IF NOT EXISTS ulkeler (
    id SERIAL PRIMARY KEY, ad VARCHAR(100) NOT NULL UNIQUE, kod VARCHAR(3) UNIQUE
);
CREATE TABLE IF NOT EXISTS ressamlar (
    id SERIAL PRIMARY KEY, tam_ad VARCHAR(200) NOT NULL UNIQUE, dogum_yili INT, olum_yili INT, milliyet VARCHAR(50), uslub VARCHAR(50), ulke_id INT REFERENCES ulkeler(id) ON DELETE SET NULL
);
CREATE TABLE IF NOT EXISTS muzeler (
    id SERIAL PRIMARY KEY, ad VARCHAR(200) NOT NULL UNIQUE, adres VARCHAR(250), sehir VARCHAR(100), eyalet VARCHAR(50), posta_kodu VARCHAR(20), ulke_id INT REFERENCES ulkeler(id) ON DELETE SET NULL, telefon VARCHAR(30), web_sitesi TEXT
);
CREATE TABLE IF NOT EXISTS muze_calisma_saatleri (
    id SERIAL PRIMARY KEY, muze_id INT REFERENCES muzeler(id) ON DELETE CASCADE, gun VARCHAR(15) NOT NULL CHECK (gun IN ('Pazartesi','Sali','Carsamba','Persembe','Cuma','Cumartesi','Pazar')), acilis_saati TIME NOT NULL, kapanis_saati TIME NOT NULL, CONSTRAINT chk_saat CHECK (kapanis_saati > acilis_saati)
);
CREATE TABLE IF NOT EXISTS tablo_boyutlari (
    id SERIAL PRIMARY KEY, genislik_inch NUMERIC(5,2), yukseklik_inch NUMERIC(5,2), genislik_cm NUMERIC(5,2), yukseklik_cm NUMERIC(5,2), etiket VARCHAR(100)
);
CREATE TABLE IF NOT EXISTS konular (
    id SERIAL PRIMARY KEY, ad VARCHAR(100) NOT NULL UNIQUE
);
CREATE TABLE IF NOT EXISTS sanat_eserleri (
    id SERIAL PRIMARY KEY, baslik VARCHAR(250) NOT NULL, ressam_id INT REFERENCES ressamlar(id) ON DELETE RESTRICT, muze_id INT REFERENCES muzeler(id) ON DELETE SET NULL, boyut_id INT REFERENCES tablo_boyutlari(id) ON DELETE SET NULL, yapilis_yili INT CHECK (yapilis_yili > 1300 AND yapilis_yili <= 2026), tur VARCHAR(50), teknik VARCHAR(50), ana_gorsel_url TEXT, wiki_url TEXT, olusturulma_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS eser_konu_iliskileri (
    eser_id INT REFERENCES sanat_eserleri(id) ON DELETE CASCADE, konu_id INT REFERENCES konular(id) ON DELETE CASCADE, PRIMARY KEY (eser_id, konu_id)
);
CREATE TABLE IF NOT EXISTS eser_gorselleri (
    id SERIAL PRIMARY KEY, eser_id INT REFERENCES sanat_eserleri(id) ON DELETE CASCADE, gorsel_url TEXT NOT NULL, sira INT DEFAULT 1
);

CREATE OR REPLACE VIEW vw_eser_detay_raporu AS
SELECT e.id, e.baslik, e.tur,
       r.tam_ad AS ressam, r.uslub,
       m.ad AS muze, m.sehir,
       u.ad AS ulke,
       tb.etiket AS boyut,
       (SELECT COUNT(*) FROM eser_konu_iliskileri eki WHERE eki.eser_id = e.id) AS konu_sayisi
FROM sanat_eserleri e
JOIN ressamlar r ON e.ressam_id = r.id
LEFT JOIN muzeler m ON e.muze_id = m.id
LEFT JOIN ulkeler u ON m.ulke_id = u.id
LEFT JOIN tablo_boyutlari tb ON e.boyut_id = tb.id;

-- 3. TRIGGER & LOG TABLOSU
CREATE TABLE IF NOT EXISTS eser_islem_loglari (
    id SERIAL PRIMARY KEY, eser_id INT, islem_turu VARCHAR(10), eski_baslik VARCHAR(250), yeni_baslik VARCHAR(250), degisim_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE OR REPLACE FUNCTION fn_eser_logla() RETURNS TRIGGER AS $$
BEGIN
    IF TG_OP = 'UPDATE' THEN INSERT INTO eser_islem_loglari (eser_id, islem_turu, eski_baslik, yeni_baslik) VALUES (OLD.id, 'GUNCELLEME', OLD.baslik, NEW.baslik);
    ELSIF TG_OP = 'DELETE' THEN INSERT INTO eser_islem_loglari (eser_id, islem_turu, eski_baslik, yeni_baslik) VALUES (OLD.id, 'SILME', OLD.baslik, NULL);
    END IF; RETURN NEW;
END; $$ LANGUAGE plpgsql;
CREATE TRIGGER trg_eser_denetim AFTER UPDATE OR DELETE ON sanat_eserleri FOR EACH ROW EXECUTE FUNCTION fn_eser_logla();

-- 4. STORED PROCEDURE
CREATE OR REPLACE PROCEDURE sp_esere_konu_ata(p_eser_id INT, p_konu_ad VARCHAR(100)) LANGUAGE plpgsql AS $$
DECLARE v_konu_id INT;
BEGIN
    INSERT INTO konular (ad) VALUES (p_konu_ad) ON CONFLICT (ad) DO NOTHING;
    SELECT id INTO v_konu_id FROM konular WHERE ad = p_konu_ad;
    INSERT INTO eser_konu_iliskileri (eser_id, konu_id) VALUES (p_eser_id, v_konu_id) ON CONFLICT (eser_id, konu_id) DO NOTHING;
    RAISE NOTICE 'Konu basariyla atandi.';
END; $$;
ALTER TABLE muzeler ADD COLUMN web_sitesi TEXT;
ALTER TABLE muzeler DROP COLUMN telefon;
ALTER TABLE muze_calisma_saatleri
ALTER COLUMN acilis_saati TYPE varchar(10)
USING acilis_saati::varchar(10);
UPDATE muze_calisma_saatleri SET
    acilis_saati = TO_TIMESTAMP(acilis_saati, 'HH12:MI:AM')::TIME,
    kapanis_saati = TO_TIMESTAMP(kapanis_saati, 'HH12:MI:AM')::TIME;
-- 1. Geçici tabloyu oluştur
CREATE TABLE tmp_konular (
    work_id INT,
    subject TEXT
);
DROP TABLE tmp_eserler;
-- Tekrarları temizle ve konular tablosuna ekle
INSERT INTO konular (ad)
SELECT DISTINCT TRIM(subject)
FROM tmp_konular
WHERE subject IS NOT NULL AND TRIM(subject) <> ''
ON CONFLICT (ad) DO NOTHING;
-- Eser ID'leri ile Konu ID'lerini eşleştir
INSERT INTO eser_konu_iliskileri (eser_id, konu_id)
SELECT DISTINCT t.work_id, k.id
FROM tmp_konular t
JOIN konular k ON k.ad = TRIM(t.subject)
WHERE t.subject IS NOT NULL
ON CONFLICT (eser_id, konu_id) DO NOTHING;
INSERT INTO eser_konu_iliskileri (eser_id, konu_id)
SELECT DISTINCT t.work_id, k.id
FROM tmp_konular t
JOIN konular k ON k.ad = TRIM(t.subject)
WHERE t.work_id IN (SELECT id FROM sanat_eserleri) -- Sadece DB'de var olan eserler
ON CONFLICT (eser_id, konu_id) DO NOTHING;
SELECT 'Toplam subject kaydı' AS bilgi, COUNT(*) FROM tmp_konular
UNION ALL
SELECT 'Başarılı eşleşme', COUNT(*) FROM eser_konu_iliskileri
UNION ALL
SELECT 'Atlanan (orphan) kayıtlar', COUNT(*)
FROM tmp_konular
WHERE work_id NOT IN (SELECT id FROM sanat_eserleri);
CREATE TABLE tmp_eserler (
    id INT,
    baslik TEXT,
    ressam_id INT,
    tur TEXT,
    muze_id INT
);
-- Önce tabloyu boşalt (yarım kaldıysa diye)
TRUNCATE TABLE sanat_eserleri CASCADE;

-- Benzersiz kayıtları asıl tabloya taşı
INSERT INTO sanat_eserleri (id, baslik, ressam_id, tur, muze_id)
SELECT DISTINCT ON (id) id, baslik, ressam_id, muze_id
FROM tmp_eserler
ORDER BY id, baslik
ON CONFLICT (id) DO NOTHING;
SELECT COUNT(*) AS toplam_eser FROM sanat_eserleri;

-- 1. Ülkeleri çıkar & kaydet
INSERT INTO ulkeler (ad)
SELECT DISTINCT TRIM(milliyet) FROM ressamlar WHERE milliyet IS NOT NULL
ON CONFLICT (ad) DO NOTHING;

INSERT INTO ulkeler (ad)
SELECT DISTINCT TRIM(ulke_adi) FROM muzeler WHERE ulke_adi IS NOT NULL
ON CONFLICT (ad) DO NOTHING;

-- 2. FK'ları güncelle (ülke bağlama)
UPDATE ressamlar SET ulke_id = u.id
FROM ulkeler u WHERE ressamlar.milliyet = u.ad;

UPDATE muzeler SET ulke_id = u.id
FROM ulkeler u WHERE muzeler.ulke_adi = u.ad;

-- 3. İnç → CM dönüşümü (1 inch = 2.54 cm)
UPDATE tablo_boyutlari SET
    genislik_cm = ROUND(genislik_inch * 2.54, 2),
    yukseklik_cm = ROUND(yukseklik_inch * 2.54, 2)
WHERE genislik_inch IS NOT NULL;

-- 5. N:N İlişkiyi doldur (subject → eser_konu_iliskileri)
-- Önce subject.csv'deki eşlemeleri geçici tabloya al veya doğrudan INSERT yap
INSERT INTO eser_konu_iliskileri (eser_id, konu_id)
SELECT DISTINCT s.work_id, k.id
FROM (SELECT work_id, subject FROM subject) s
JOIN konular k ON k.ad = s.subject
ON CONFLICT DO NOTHING;

-- 6. Görselleri aktar (image_link.csv'den ilk link)
INSERT INTO eser_gorselleri (eser_id, gorsel_url, sira)
SELECT work_id, link_1, 1 FROM image_link WHERE link_1 IS NOT NULL
ON CONFLICT DO NOTHING;

SELECT 'ulkeler' AS tablo, COUNT(*) FROM ulkeler
UNION ALL SELECT 'ressamlar', COUNT(*) FROM ressamlar
UNION ALL SELECT 'muzeler', COUNT(*) FROM muzeler
UNION ALL SELECT 'tablo_boyutlari', COUNT(*) FROM tablo_boyutlari
UNION ALL SELECT 'sanat_eserleri', COUNT(*) FROM sanat_eserleri
UNION ALL SELECT 'konular', COUNT(*) FROM konular
UNION ALL SELECT 'eser_konu_iliskileri', COUNT(*) FROM eser_konu_iliskileri;

CREATE OR REPLACE PROCEDURE sp_assign_painting_to_exhibition(
    p_painting_id INT,
    p_exhibition_id INT,
    p_display_order INT DEFAULT NULL
)
LANGUAGE plpgsql AS $$
DECLARE
    v_exists INT;
BEGIN
    SELECT COUNT(*) INTO v_exists FROM paintings WHERE id = p_painting_id;
    IF v_exists = 0 THEN
        RAISE EXCEPTION 'Painting ID % bulunamadı.', p_painting_id;
    END IF;

    INSERT INTO painting_exhibitions (painting_id, exhibition_id, display_order)
    VALUES (p_painting_id, p_exhibition_id, p_display_order)
    ON CONFLICT (painting_id, exhibition_id) DO NOTHING;

    RAISE NOTICE 'Eser başarıyla sergiye atandı.';
END;
$$;

-- Çalıştırma örneği:
CALL sp_assign_painting_to_exhibition(1, 5, 3);

SELECT * FROM sp_esere_konu_ata() ORDER BY degisim_tarihi DESC;

UPDATE sanat_eserleri SET baslik = 'Test Denemesi' WHERE id = 1;
-- Ardından log tablosunu tekrar çek, satır eklendiğini göreceksin.