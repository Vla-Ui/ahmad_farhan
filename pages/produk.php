<?php
include_once '../config/db.php';

// ====== PROSES CRUD ======
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    // Tambah
    if ($aksi === 'tambah') {
        $nama = $_POST['nama_produk'] ?? '';
        $stok = $_POST['stok'] ?? 0;
        $harga = $_POST['harga'] ?? 0;
        if (empty($nama) || $harga <= 0) {
            echo "❌ Nama produk dan harga wajib diisi!";
            exit;
        }
        $sql = "INSERT INTO produk (nama_produk, stok, harga) VALUES ('$nama','$stok','$harga')";
        echo $conn->query($sql) ? "✅ Produk berhasil ditambahkan." : "❌ Gagal: " . $conn->error;
        exit;
    }

    // Edit
    if ($aksi === 'edit') {
        $id = $_POST['id_produk'] ?? '';
        $nama = $_POST['nama_produk'] ?? '';
        $stok = $_POST['stok'] ?? 0;
        $harga = $_POST['harga'] ?? 0;
        if (empty($id) || empty($nama)) {
            echo "❌ Data tidak lengkap!";
            exit;
        }
        $sql = "UPDATE produk SET nama_produk='$nama', stok='$stok', harga='$harga' WHERE id_produk='$id'";
        echo $conn->query($sql) ? "✅ Produk berhasil diperbarui." : "❌ Gagal update: " . $conn->error;
        exit;
    }

    // Hapus
    if ($aksi === 'hapus') {
        $id = $_POST['id_produk'] ?? '';
        if (empty($id)) {
            echo "❌ ID produk tidak ditemukan!";
            exit;
        }
        $sql = "DELETE FROM produk WHERE id_produk='$id'";
        echo $conn->query($sql) ? "✅ Produk berhasil dihapus." : "❌ Gagal hapus: " . $conn->error;
        exit;
    }
}
?>

<h2 style="text-align:center;">🛒 Data Produk</h2>

<!-- Tombol tetap di kiri -->
<div style="margin-bottom:15px;">
  <button onclick="showForm()" style="background:#1e88e5;color:white;padding:8px 12px;border:none;border-radius:5px;cursor:pointer;">
    + Tambah Produk
  </button>
</div>

<!-- Form di tengah -->
<div id="form-produk" style="display:none;margin-top:10px;text-align:center;">
  <form id="produkForm" style="display:inline-block;text-align:left;background:#f9f9f9;padding:20px;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,0.1);">
    <input type="hidden" name="aksi" id="aksi" value="tambah">
    <input type="hidden" name="id_produk" id="id_produk">

    <label>Nama Produk:</label><br>
    <input type="text" name="nama_produk" id="nama_produk" required style="width:260px;padding:6px;border:1px solid #ccc;border-radius:5px;"><br><br>

    <label>Stok:</label><br>
    <input type="number" name="stok" id="stok" min="0" value="0" style="width:260px;padding:6px;border:1px solid #ccc;border-radius:5px;"><br><br>

    <label>Harga:</label><br>
    <input type="number" name="harga" id="harga" step="0.01" required style="width:260px;padding:6px;border:1px solid #ccc;border-radius:5px;"><br><br>

    <div style="text-align:center;">
      <button type="submit" style="background:#4caf50;color:white;border:none;padding:8px 12px;border-radius:5px;">Simpan</button>
      <button type="button" onclick="hideForm()" style="background:#e53935;color:white;border:none;padding:8px 12px;border-radius:5px;">Batal</button>
    </div>
  </form>
</div>

<!-- Tabel di tengah -->
<div id="table-area" style="margin-top:20px;text-align:center;">
<table border="1" width="90%" cellpadding="10" cellspacing="0" style="margin:auto;border-collapse:collapse;text-align:center;">
  <tr style="background:#e3f2fd;">
    <th style="width:50px;">No</th>
    <th>Nama Produk</th>
    <th>Stok</th>
    <th>Harga</th>
    <th style="width:150px;">Aksi</th>
  </tr>
<?php
$sql = "SELECT * FROM produk ORDER BY id_produk DESC";
$produk = $conn->query($sql);
$no = 1;
while ($row = $produk->fetch_assoc()) {
  echo "<tr>
          <td>{$no}</td>
          <td>".htmlspecialchars($row['nama_produk'])."</td>
          <td>{$row['stok']}</td>
          <td>Rp ".number_format($row['harga'], 2, ',', '.')."</td>
          <td>
            <button onclick=\"editProduk({$row['id_produk']},'".htmlspecialchars($row['nama_produk'])."',{$row['stok']},{$row['harga']})\" 
              style='background:#ffb300;color:white;border:none;padding:5px 10px;border-radius:5px;cursor:pointer;'>Edit</button>
            <button onclick=\"hapusProduk({$row['id_produk']})\" 
              style='background:#e53935;color:white;border:none;padding:5px 10px;border-radius:5px;cursor:pointer;'>Hapus</button>
          </td>
        </tr>";
  $no++;
}
?>
</table>
</div>

<script>
function showForm(){
  document.getElementById('form-produk').style.display='block';
}
function hideForm(){
  document.getElementById('form-produk').style.display='none';
  document.getElementById('produkForm').reset();
  document.getElementById('aksi').value='tambah';
}

document.getElementById('produkForm').addEventListener('submit', function(e){
  e.preventDefault();
  const fd = new FormData(e.target);
  fetch('produk.php', { method:'POST', body:fd })
  .then(r=>r.text())
  .then(res=>{
    alert(res.trim());
    location.reload();
  })
  .catch(err=>alert('❌ '+err));
});

function hapusProduk(id){
  if(!confirm('Yakin ingin menghapus produk ini?')) return;
  fetch('produk.php', {
    method:'POST',
    body:new URLSearchParams({aksi:'hapus',id_produk:id})
  })
  .then(r=>r.text())
  .then(res=>{
    alert(res.trim());
    location.reload();
  });
}

function editProduk(id,nama,stok,harga){
  showForm();
  document.getElementById('aksi').value='edit';
  document.getElementById('id_produk').value=id;
  document.getElementById('nama_produk').value=nama;
  document.getElementById('stok').value=stok;
  document.getElementById('harga').value=harga;
}
</script>
