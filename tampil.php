<?php
include "koneksi.php";

$sql_mahasiswa = "SELECT * FROM mahasiswa ORDER BY nim ASC";
$result_mahasiswa = mysqli_query($koneksi, $sql_mahasiswa);

$sql_matakuliah = "select * from matakuliah order by semester ASC, kode_mk ASC";
$result_matakuliah = mysqli_query($koneksi, $sql_matakuliah);

$sql_total = "Select SUM(sks) as total_sks from matakuliah";
$result_total = mysqli_query($koneksi, $sql_total);
$data_total = mysqli_fetch_assoc($result_total);
$total_sks = $data_total['total_sks'] ?? 0;
?>
<!DOCTYPE html>
<html>
<head>
<title>Data Mahasiswa dan Mata Kuliah</title>
<style>
table { border-collapse: collapse; width: 80%; }
th, td { border: 1px solid #333; padding: 6px; }
th { background: #ddd; }
</style>
</head>
<body>
<h2>Daftar Mahasiswa</h2>
<table>
<tr><th>No</th><th>NIM</th><th>Nama</th>
<th>Jurusan</th><th>Angkatan</th></tr>
<?php
$no = 1;
while ($row = mysqli_fetch_assoc($result_mahasiswa)) {
echo "<tr>";
echo "<td>" . $no++ . "</td>";
echo "<td>" . htmlspecialchars($row["nim"]) . "</td>";
echo "<td>" . htmlspecialchars($row["nama"]) . "</td>";
echo "<td>" . htmlspecialchars($row["jurusan"]) . "</td>";
echo "<td>" . $row["angkatan"] . "</td>";
echo "</tr>";
}
?>
</table>
<p>Total: <?php echo mysqli_num_rows($result_mahasiswa); ?> mahasiswa</p>

<h2>Daftar Mata Kuliah</h2>
<table>
    <tr>
        <th>No</th>
        <th>Kode MK</th>
        <th>Nama MK</th>
        <th>SKS</th>
        <th>Semester</th>
        <th>Jenis</th>
        <th>Dosen Pengampu</th>
    </tr>
    <?php
    $no = 1;
    while ($row = mysqli_fetch_assoc($result_matakuliah)) {
        echo "<tr>";
        echo "<td>" . $no++ . "</td>";
        echo "<td>" . htmlspecialchars($row["kode_mk"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["nama_mk"]) . "</td>";
        echo "<td>" . $row["sks"] . "</td>";
        echo "<td>" . $row["semester"] . "</td>";
        echo "<td>" . htmlspecialchars($row["jenis"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["dosen_pengampu"]) . "</td>";
        echo "</tr>";
    }
    ?>
</table>
<p>Total SKS: <?php echo $total_sks; ?></p>
</body>
</html>