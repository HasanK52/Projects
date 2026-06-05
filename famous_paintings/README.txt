1- Proje klasörü oluşturun, klasöre girin.
2- Sanal ortam oluşturun, aktif edin.
3- Postresql ve pgAdmin kurun.
4- Gerekli ide' leri kurun (örn.:datagrip, pycharm)
5- Gerekli kütüphaneleri yükleyin. (pip install flask psycopg2-binary python-dotenv)
6- psql veya ide(DataGrip)/pgAdmin ile bağlanın.
7- Consol' da databesi' i ve tabloları oluşturun.
8- Proje klasöründeki schema.sql (veya sağlanan DDL scripti) dosyasını çalıştırarak tabloları, VIEW, TRIGGER ve PROCEDURE'leri oluşturun.
9- CSV verilerini import edin. Sırasıyla: ulkeler, tablo_boyutlari, ressamlar, muzeler, konular, sanat_eserleri, muze_calisma_saatleri, eser_konu_iliskileri, eser_gorselleri
10- Import sonrası FK ve dönüşüm sorguları: setup/fix_relations.sql dosyasındaki UPDATE komutlarını çalıştırarak ulke_id, cm dönüşümleri ve N:N eşleşmelerini tamamlayın.
11- app.py ve index.html dosyalarını kaydedin.
12- app.py dosyasını çalıştırın ve localhost bağlantısını açın.
13- Güvenlik Uyarısı: .env dosyasını asla public repository'lere yüklemeyin. .gitignore dosyasına .env ekleyin.


Bu proje akademik değerlendirme amacıyla geliştirilmiştir.
Veri seti Kaggle'dan alınmış, temizlenmiş ve normalize edilmiştir.
Tüm SQL sorguları PostgreSQL 14+ uyumludur.

Geliştirici: [Hasan Karabacak]