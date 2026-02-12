<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Website Sederhana CI4</title>
</head>
<body>
    <h1>📦 Sistem Manajemen Produk & Pesanan</h1>
    <p>Menampilkan data dari 5 tabel (tanpa CSS).</p>

    <hr>

    <h2>📁 Kategori</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th><th>Nama</th><th>Dibuat</th><th>Diupdate</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $cat): ?>
            <tr>
                <td><?= $cat['id'] ?></td>
                <td><?= $cat['name'] ?></td>
                <td><?= $cat['created_at'] ?></td>
                <td><?= $cat['updated_at'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>📱 Produk</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th><th>Kategori ID</th><th>Nama</th><th>Harga</th><th>Stok</th><th>Dibuat</th><th>Diupdate</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= $p['category_id'] ?></td>
                <td><?= $p['name'] ?></td>
                <td><?= number_format($p['price'], 0, ',', '.') ?></td>
                <td><?= $p['stock'] ?></td>
                <td><?= $p['created_at'] ?></td>
                <td><?= $p['updated_at'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>👥 Pelanggan</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th><th>Nama</th><th>Email</th><th>Telepon</th><th>Dibuat</th><th>Diupdate</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($customers as $c): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><?= $c['name'] ?></td>
                <td><?= $c['email'] ?></td>
                <td><?= $c['phone'] ?></td>
                <td><?= $c['created_at'] ?></td>
                <td><?= $c['updated_at'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>🛒 Pesanan</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th><th>Pelanggan ID</th><th>Tgl Pesan</th><th>Total</th><th>Dibuat</th><th>Diupdate</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $o): ?>
            <tr>
                <td><?= $o['id'] ?></td>
                <td><?= $o['customer_id'] ?></td>
                <td><?= $o['order_date'] ?></td>
                <td><?= number_format($o['total'], 0, ',', '.') ?></td>
                <td><?= $o['created_at'] ?></td>
                <td><?= $o['updated_at'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>🧾 Item Pesanan</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th><th>Pesanan ID</th><th>Produk ID</th><th>Jumlah</th><th>Harga</th><th>Dibuat</th><th>Diupdate</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orderItems as $item): ?>
            <tr>
                <td><?= $item['id'] ?></td>
                <td><?= $item['order_id'] ?></td>
                <td><?= $item['product_id'] ?></td>
                <td><?= $item['quantity'] ?></td>
                <td><?= number_format($item['price'], 0, ',', '.') ?></td>
                <td><?= $item['created_at'] ?></td>
                <td><?= $item['updated_at'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <hr>
    <p><i>Website sederhana CodeIgniter 4 – 5 tabel, migration, seeder, tanpa CSS.</i></p>
</body>
</html>