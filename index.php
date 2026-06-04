<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sweet Bakery</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="drip-wrapper">
    <div class="container">
        <h1>Sweet Bakery</h1>
        <p class="subtitle">Fresh, Sweet & Made with Love</p>

        <form action="add.php" method="POST">
            <input type="text" name="nama" placeholder="Masukkan Nama Kamu" required>

            <div class="products">
                <div class="card">
                    <img src="assets/images/cupcake.jpg" alt="Cupcake Vanilla">
                    <h3>Cupcake Vanilla</h3>
                    <p class="price">Rp15.000</p>
                    <input type="number" name="jumlah[Cupcake Vanilla]" min="1" value="1" class="qty-input">
                    <br>
                    <input type="checkbox" name="pilih[]" value="Cupcake Vanilla" style="margin-top: 10px;">
                </div>

                <div class="card">
                    <img src="assets/images/cookies.jpg" alt="Cookies Choco">
                    <h3>Cookies Choco</h3>
                    <p class="price">Rp12.000</p>
                    <input type="number" name="jumlah[Cookies Choco]" min="1" value="1" class="qty-input">
                    <br>
                    <input type="checkbox" name="pilih[]" value="Cookies Choco" style="margin-top: 10px;">
                </div>

                <div class="card">
                    <img src="assets/images/donut.jpg" alt="Donut Strawberry">
                    <h3>Donut Strawberry</h3>
                    <p class="price">Rp18.000</p>
                    <input type="number" name="jumlah[Donut Strawberry]" min="1" value="1" class="qty-input">
                    <br>
                    <input type="checkbox" name="pilih[]" value="Donut Strawberry" style="margin-top: 10px;">
                </div>
            </div>

            <button type="submit">Pesan Sekarang</button>
        </form>
    </div>
</div>

</body>
</html>