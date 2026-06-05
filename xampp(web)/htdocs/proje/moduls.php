<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Depo Yönetim Sistemi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-image: url('https://www.esalco.com/wp-content/uploads/2023/09/lojistik-depolama.jpg');
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background-color: #f8f9fa;
        }

        .container {
            display: flex;
            flex-direction: row;
            gap: 20px;
            width: 90%;
            max-width: 1200px;
            margin: 20px auto;
        }

        .section {
            flex: 1;
            background-color: #ffffff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow-y: auto;
            max-height: 80vh;
        }

        h2 {
            text-align: center;
            margin-bottom: 15px;
            color: #333;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        form input, form button {
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        form button {
            background-color: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
        }

        form button:hover {
            background-color: #0056b3;
        }

        .toggle-buttons {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .toggle-buttons button {
            padding: 10px 20px;
            font-size: 16px;
            border: none;
            border-radius: 4px;
            background-color: #007bff;
            color: white;
            cursor: pointer;
        }

        .toggle-buttons button.active {
            background-color: #0056b3;
        }

        #productList {
            margin-top: 20px;
        }

        #productList div {
            padding: 10px;
            background-color: #e9ecef;
            border-radius: 4px;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th, table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        table th {
            background-color: #007bff;
            color: white;
        }

        #as {
            background-color: skyblue;
            font: bold;
        }

        .active{
            color: green;
        }

        h1{
            color: orangered;
            font: bold;
        }
    </style>
</head>
<body>
    <h1>Depo Yönetim Sistemi</h1>

    <div class="container">
        <div class="section" id="as">
            <h2>Bilgilendirme</h2><br>
            <h2 class="active">Varyantlı Ürünlerde Stoksuz Kalmayın</h2><br>
            <p>Ürünlerinize varyant ekleyerek stoklarınızı detaylı bir şekilde yönetebilir, olası stok problemlerini önceden engelleyebilirsiniz.</p><br>
            <h2 class="active">Kritik Stok Seviyelerinde Anında Uyarı</h2><br>
            <p>Kritik stok seviyelerine ulaşıldığında anında bildirim alın; böylece ürün eksikliklerini zamanında tespit ederek müşterilerinizi mağdur etmeyin.</p><br>
            <h2 class="active">Depolar Arası Transfer Artık Çok Kolay</h2><br>
            <p>Depolarınızdaki stokları tek bir ekrandan görüntüleyin ve azalan stoklar için depolar arasında hızlıca transfer yaparak operasyonunuzu aksatmayın.</p><br>
            <h2 class="active">Yazar Kasa POS Entegrasyonu ile Zahmetsiz Stok Takibi</h2><br>
            <p>POS cihazınızdan yaptığınız satış işlemlerini Bizim Hesap’a otomatik olarak aktarın, stoklarınızı manuel işlem yapmadan güncel tutun.</p><br>
            <h2 class="active">Toplu Ürün Yükleyerek Zaman Kazanın</h2><br>
            <p>Ürünlerinizi toplu bir şekilde sisteme yükleyebilir, toplu görsel veya fiyat güncellemeleri yaparak saatler sürecek iş yükünü dakikalara indirebilirsiniz.</p><br>
            <h2 class="active">Ürün Reçeteleriyle Doğru Stok Yönetimi</h2><br>
            <p>Ürünleriniz için reçeteler oluşturun. Üretim ve satış süreçlerinde reçetelerdeki tüm malzemelerin stoklarını otomatik olarak güncelleyin, hata payını sıfıra indirin.</p><br>
            <h2 class="active">Sadece Bizde: Detaylı Depo Yönetimi</h2><br>
            <p>Şube ya da kişi bazlı depolar oluşturabilir, hatta aracınızı depo olarak tanımlayabilirsiniz. Stoklarınızı ayrı ayrı takip ederken, tüm depolarınızı tek bir ekrandan kolayca yönetebilirsiniz.</p>
        </div>

        <div class="section">
            <h2>Ürün Yönetimi</h2>

            <div class="toggle-buttons">
                <button id="addButton" class="active">Ürün Ekle</button>
                <button id="removeButton">Ürün Çıkar</button>
            </div>

            <form id="productForm">
                <input type="text" id="name" placeholder="Ürün Adı" required />
                <input type="number" id="quantity" placeholder="Miktar" required />
                <input type="number" id="price" placeholder="Fiyat" />
                <button type="submit">Ekle</button>
            </form>

            <form id="removeProductForm" style="display: none;">
                <input type="text" id="removeName" placeholder="Ürün Adı" required />
                <input type="number" id="removeQuantity" placeholder="Miktar" required />
                <button type="submit">Çıkar</button>
            </form>

            <div id="productList"></div>
        </div>
    </div>

    <div class="container">
        <div class="section">
            <h2>Malzeme Bilgileri</h2>
            <form>
                <input type="text" placeholder="Malzeme" required />
                <input type="number" placeholder="Miktar" required />
                <input type="text" placeholder="Parti" required />
                <input type="text" placeholder="Kaynak Adres" required />
                <input type="text" placeholder="Hedef Adres" required />
                <button type="submit">Kaydet</button>
            </form>
        </div>

        <div class="section">
            <h2>Kaynak ve Malzeme Girişi</h2>
            <form>
                <input type="text" placeholder="Kaynak Adres" required />
                <input type="text" placeholder="Malzeme" required />
                <input type="number" placeholder="Miktar" required />
                <button type="submit">Kaydet</button>
            </form>
        </div>
    </div>

    <div class="container">
        <div class="section">
            <h2>Malzeme Listesi</h2>
            <table>
                <thead>
                    <tr>
                        <th>Malzeme ID</th>
                        <th>Malzeme</th>
                        <th>Tanım</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><input type="text" placeholder="Malzeme ID" /></td>
                        <td><input type="text" placeholder="Malzeme" /></td>
                        <td><input type="text" placeholder="Tanım" /></td>
                    </tr>
                    <tr>
                        <td><input type="text" placeholder="Malzeme ID" /></td>
                        <td><input type="text" placeholder="Malzeme" /></td>
                        <td><input type="text" placeholder="Tanım" /></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const addButton = document.getElementById("addButton");
        const removeButton = document.getElementById("removeButton");
        const productForm = document.getElementById("productForm");
        const removeProductForm = document.getElementById("removeProductForm");

        addButton.addEventListener("click", () => {
            productForm.style.display = "block";
            removeProductForm.style.display = "none";
            addButton.classList.add("active");
            removeButton.classList.remove("active");
        });

        removeButton.addEventListener("click", () => {
            productForm.style.display = "none";
            removeProductForm.style.display = "block";
            removeButton.classList.add("active");
            addButton.classList.remove("active");
        });

        productForm.addEventListener("submit", (event) => {
            event.preventDefault();
            const name = document.getElementById("name").value;
            const quantity = document.getElementById("quantity").value;
            const price = document.getElementById("price").value;
            const productList = document.getElementById("productList");

            const productDiv = document.createElement("div");
            productDiv.textContent = `${name} - ${quantity} - ${price || "N/A"} TL`;
            productList.appendChild(productDiv);

            productForm.reset();
        });

        removeProductForm.addEventListener("submit", (event) => {
            event.preventDefault();
            const removeName = document.getElementById("removeName").value;
            const productList = document.getElementById("productList");

            Array.from(productList.children).forEach((child) => {
                if (child.textContent.includes(removeName)) {
                    productList.removeChild(child);
                }
            });

            removeProductForm.reset();
        });
    </script>
</body>
</html>
