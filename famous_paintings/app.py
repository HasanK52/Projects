import os
import psycopg2
from flask import Flask, render_template, request
from dotenv import load_dotenv

load_dotenv()
app = Flask(__name__)

def get_db():
    return psycopg2.connect(
        host=os.getenv("DB_HOST"), dbname=os.getenv("DB_NAME"),
        user=os.getenv("DB_USER"), password=os.getenv("DB_PASS"),
        port=os.getenv("DB_PORT", "5432")
    )

TABLOLAR = {
    'sanat_eserleri': '🎨 Eserler',
    'ressamlar': '👨‍🎨 Ressamlar',
    'muzeler': '🏛️ Müzeler',
    'tablo_boyutlari': '📐 Boyutlar',
    'muze_calisma_saatleri': '⏰ Çalışma Saatleri',
    'eser_gorselleri': '🖼️ Görseller'
}

@app.route("/")
def index():
    secili_tablo = request.args.get('tab', 'sanat_eserleri')
    if secili_tablo not in TABLOLAR:
        secili_tablo = 'sanat_eserleri'

    conn = get_db()
    cur = conn.cursor()

    if secili_tablo == 'sanat_eserleri':
        # ✅ year sütunu tamamen kaldırıldı
        cur.execute("""
            SELECT id, baslik, ressam_id, muze_id, tur
            FROM sanat_eserleri LIMIT 25000;
        """)
    elif secili_tablo == 'ressamlar':
        cur.execute("""
            SELECT id, tam_ad, dogum_yili, olum_yili, milliyet, uslub 
            FROM ressamlar LIMIT 1000;
        """)
    elif secili_tablo == 'muze_calisma_saatleri':
        cur.execute("""
            SELECT muze_id, gun, acilis_saati, kapanis_saati 
            FROM muze_calisma_saatleri LIMIT 1000;
        """)
    else:
        cur.execute(f"SELECT * FROM {secili_tablo} LIMIT 1000;")

    veriler = cur.fetchall()
    kolonlar = [desc[0] for desc in cur.description]

    cur.close()
    conn.close()

    return render_template("index.html",
                           tablar=TABLOLAR,
                           aktif_tab=secili_tablo,
                           kolonlar=kolonlar,
                           veriler=veriler)

@app.route("/sorgu", methods=["POST"])
def calistir_sorgu():
    q_id = request.form.get("sorgu_id")
    # ✅ Year yerine mevcut verilerle (tur, teknik, uslub, boyutlar) yeniden kurgulandı
    sorgular = {
        "1": "SELECT r.tam_ad, COUNT(e.id) AS toplam_eser FROM ressamlar r JOIN sanat_eserleri e ON r.id = e.ressam_id GROUP BY r.tam_ad ORDER BY toplam_eser DESC LIMIT 10;",
        "2": "SELECT sehir, COUNT(id) AS muze_sayisi FROM muzeler GROUP BY sehir ORDER BY muze_sayisi DESC LIMIT 10;",
        "3": "SELECT tur, COUNT(id) AS eser_sayisi FROM sanat_eserleri GROUP BY tur ORDER BY eser_sayisi DESC;",
        "4": "SELECT e.baslik, COUNT(eki.konu_id) AS konu_sayisi FROM sanat_eserleri e JOIN eser_konu_iliskileri eki ON e.id = eki.eser_id GROUP BY e.id, e.baslik HAVING COUNT(eki.konu_id) > 2;",
        "5": "SELECT r.uslub, COUNT(e.id) AS eser_sayisi FROM ressamlar r JOIN sanat_eserleri e ON r.id = e.ressam_id WHERE r.uslub IS NOT NULL GROUP BY r.uslub ORDER BY eser_sayisi DESC LIMIT 10;",
        "6": "SELECT milliyet, COUNT(id) AS ressamlar_sayisi FROM ressamlar GROUP BY milliyet ORDER BY ressamlar_sayisi DESC LIMIT 10;",
        "7": "SELECT ad, sehir FROM muzeler WHERE id NOT IN (SELECT muze_id FROM muze_calisma_saatleri WHERE gun = 'Pazartesi');",
        "8": "SELECT m.ad, AVG(EXTRACT(HOUR FROM (s.kapanis_saati - s.acilis_saati))) AS ortalama_acik_saat FROM muzeler m JOIN muze_calisma_saatleri s ON m.id = s.muze_id GROUP BY m.ad ORDER BY ortalama_acik_saat DESC LIMIT 5;",
        "9": "SELECT r.tam_ad, COUNT(DISTINCT e.muze_id) AS muze_sayisi FROM ressamlar r JOIN sanat_eserleri e ON r.id = e.ressam_id GROUP BY r.tam_ad HAVING COUNT(DISTINCT e.muze_id) > 1 ORDER BY muze_sayisi DESC;",
        "10": "SELECT e.baslik, ROUND(AVG(tb.genislik_cm * tb.yukseklik_cm), 2) AS ortalama_alan_cm2 FROM sanat_eserleri e JOIN tablo_boyutlari tb ON e.id = tb.id WHERE tb.genislik_cm IS NOT NULL AND tb.yukseklik_cm IS NOT NULL GROUP BY e.baslik ORDER BY ortalama_alan_cm2 DESC;",
        "11": "SELECT s.baslik AS eser_adi, r.tam_ad AS ressam_adi, m.ad AS muze_adi, s.tur AS tur, m.sehir AS sehir, m.ulke_adi AS ulke FROM sanat_eserleri s JOIN muzeler m ON s.muze_id = m.id JOIN ressamlar r ON s.ressam_id = r.id WHERE m.sehir = 'Moscow';"

    }

    conn = get_db()
    cur = conn.cursor()
    cur.execute(sorgular.get(q_id, sorgular["1"]))
    sonuclar = cur.fetchall()
    basliklar = [desc[0] for desc in cur.description]
    cur.close()
    conn.close()

    return render_template("index.html",
                           tablar=TABLOLAR,
                           aktif_tab='sanat_eserleri',
                           kolonlar=[], veriler=[],
                           sorgu_basliklar=basliklar, sorgu_sonuclar=sonuclar)

if __name__ == "__main__":
    app.run(debug=True)