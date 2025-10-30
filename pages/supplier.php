<?php
include_once '../config/db.php';

// ====== PROSES CRUD ======
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    // Tambah
    if ($aksi === 'tambah') {
        $nama = $_POST['nama_supplier'] ?? '';
        $kontak = $_POST['kontak'] ?? '';

        if (empty($nama)) {
            echo "❌ Nama supplier wajib diisi!";
            exit;
        }

        $sql = "INSERT INTO supplier (nama_supplier, kontak) VALUES ('$nama', '$kontak')";
        echo $conn->query($sql)
            ? "✅ Supplier berhasil ditambahkan."
            : "❌ Gagal: " . $conn->error;
        exit;
    }

    // Edit
    if ($aksi === 'edit') {
        $id = $_POST['id_supplier'] ?? '';
        $nama = $_POST['nama_supplier'] ?? '';
        $kontak = $_POST['kontak'] ?? '';

        if (empty($id) || empty($nama)) {
            echo "❌ Data tidak lengkap!";
            exit;
        }

        $sql = "UPDATE supplier SET nama_supplier='$nama', kontak='$kontak' WHERE id_supplier='$id'";
        echo $conn->query($sql)
            ? "✅ Supplier berhasil diperbarui."
            : "❌ Gagal update: " . $conn->error;
        exit;
    }

    // Hapus
    if ($aksi === 'hapus') {
        $id = $_POST['id_supplier'] ?? '';
        if (empty($id)) {
            echo "❌ ID supplier tidak ditemukan!";
            exit;
        }

        $sql = "DELETE FROM supplier WHERE id_supplier='$id'";
        echo $conn->query($sql)
            ? "✅ Supplier berhasil dihapus."
            : "❌ Gagal hapus: " . $conn->error;
        exit;
    }
}
?>

<h2 style="text-align:center;">📇 Data Supplier</h2>

<!-- Tombol tetap di kiri -->
<div style="margin-bottom:15px;">
  <button onclick="showForm()" 
          style="background:#1e88e5;color:white;padding:8px 12px;border:none;border-radius:5px;cursor:pointer;">
    + Tambah Supplier
  </button>
</div>

<!-- Form di tengah -->
<div id="form-supplier" style="display:none;margin-top:10px;text-align:center;">
  <form id="supplierForm" 
        style="display:inline-block;text-align:left;background:#f9f9f9;padding:20px;border-radius:8px;
               box-shadow:0 2px 6px rgba(0,0,0,0.1);">
    <input type="hidden" name="aksi" id="aksi" value="tambah">
    <input type="hidden" name="id_supplier" id="id_supplier">

    <label>Nama Supplier:</label><br>
    <input type="text" name="nama_supplier" id="nama_supplier" required 
           style="width:260px;padding:6px;border:1px solid #ccc;border-radius:5px;"><br><br>

    <label>Kontak:</label><br>
    <input type="text" name="kontak" id="kontak" 
           style="width:260px;padding:6px;border:1px solid #ccc;border-radius:5px;"><br><br>

    <div style="text-align:center;">
      <button type="submit" 
              style="background:#4caf50;color:white;border:none;padding:8px 12px;border-radius:5px;">Simpan</button>
      <button type="button" onclick="hideForm()" 
              style="background:#e53935;color:white;border:none;padding:8px 12px;border-radius:5px;">Batal</button>
    </div>
  </form>
</div>

<!-- Tabel di tengah -->
<div id="table-area" style="margin-top:20px;text-align:center;">
<table border="1" width="90%" cellpadding="10" cellspacing="0" 
       style="margin:auto;border-collapse:collapse;text-align:center;">
  <tr style="background:#e3f2fd;">
    <th style="width:50px;">No</th>
    <th>Nama Supplier</th>
    <th>Kontak</th>
    <th style="width:150px;">Aksi</th>
  </tr>
<?php
$sql = "SELECT * FROM supplier ORDER BY id_supplier DESC";
$supplier = $conn->query($sql);
$no = 1;
while ($row = $supplier->fetch_assoc()) {
  echo "<tr>
          <td>{$no}</td>
          <td>".htmlspecialchars($row['nama_supplier'])."</td>
          <td>".htmlspecialchars($row['kontak'])."</td>
          <td>
            <button onclick=\"editSupplier({$row['id_supplier']},'".htmlspecialchars($row['nama_supplier'])."',
                      '".htmlspecialchars($row['kontak'])."')\" 
                    style='background:#ffb300;color:white;border:none;padding:5px 10px;border-radius:5px;cursor:pointer;'>
                    Edit</button>
            <button onclick=\"hapusSupplier({$row['id_supplier']})\" 
                    style='background:#e53935;color:white;border:none;padding:5px 10px;border-radius:5px;cursor:pointer;'>
                    Hapus</button>
          </td>
        </tr>";
  $no++;
}
?>
</table>
</div>

<script>
function showForm(){
  document.getElementById('form-supplier').style.display='block';
}
function hideForm(){
  document.getElementById('form-supplier').style.display='none';
  document.getElementById('supplierForm').reset();
  document.getElementById('aksi').value='tambah';
}

document.getElementById('supplierForm').addEventListener('submit', function(e){
  e.preventDefault();
  const fd = new FormData(e.target);
  fetch('supplier.php', { method:'POST', body:fd })
  .then(r=>r.text())
  .then(res=>{
    alert(res.trim());
    location.reload();
  })
  .catch(err=>alert('❌ '+err));
});

function hapusSupplier(id){
  if(!confirm('Yakin ingin menghapus supplier ini?')) return;
  fetch('supplier.php', {
    method:'POST',
    body:new URLSearchParams({aksi:'hapus',id_supplier:id})
  })
  .then(r=>r.text())
  .then(res=>{
    alert(res.trim());
    location.reload();
  });
}

function editSupplier(id,nama,kontak){
  showForm();
  document.getElementById('aksi').value='edit';
  document.getElementById('id_supplier').value=id;
  document.getElementById('nama_supplier').value=nama;
  document.getElementById('kontak').value=kontak;
}
</script>
