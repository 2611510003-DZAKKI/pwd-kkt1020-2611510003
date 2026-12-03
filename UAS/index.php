<?php
session_start();

// ==========================================
// 1. KONEKSI DATABASE
// ==========================================
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_seminar";
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
	die("Koneksi gagal: " . $conn->connect_error);
}

// ==========================================
// 2. LOGIKA FORM KONTAK (SESSION)
// ==========================================
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["form_type"]) && $_POST["form_type"] === "kontak") {
	$nama = trim((string) ($_POST["nama"] ?? ""));
	$email = trim((string) ($_POST["email"] ?? ""));
	$semesterForm = trim((string) ($_POST["semester"] ?? ""));
	$tanggal = trim((string) ($_POST["tanggal"] ?? ""));
	$jenisPesan = trim((string) ($_POST["jenis_pesan"] ?? ""));
	$minat = $_POST["minat"] ?? [];
	$prodi = trim((string) ($_POST["prodi"] ?? ""));
	$pesan = trim((string) ($_POST["pesan"] ?? ""));

	if (!is_array($minat)) {
		$minat = [];
	}

	$_SESSION["nama"] = $nama;
	$_SESSION["email"] = $email;
	$_SESSION["semester"] = $semesterForm;
	$_SESSION["tanggal"] = $tanggal;
	$_SESSION["jenis_pesan"] = $jenisPesan;
	$_SESSION["minat"] = $minat;
	$_SESSION["prodi"] = $prodi;
	$_SESSION["pesan"] = $pesan;

	header("Location: index.php#contact");
	exit;
}

// ==========================================
// 3. LOGIKA CRUD SEMINAR
// ==========================================
// CREATE & UPDATE
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["form_type"]) && $_POST["form_type"] === "seminar") {
	$nama = $_POST["nama"];
	$nim = $_POST["nim"];
	$prodi = $_POST["prodi"];
	$seminar = $_POST["pilihan_seminar"];
	$alasan = $_POST["alasan"];
	$id = $_POST["id"] ?? null;

	if ($id) {
		$stmt = $conn->prepare("UPDATE pendaftaran_seminar SET nama=?, nim=?, prodi=?, pilihan_seminar=?, alasan=? WHERE id=?");
		$stmt->bind_param("sssssi", $nama, $nim, $prodi, $seminar, $alasan, $id);
	} else {
		$stmt = $conn->prepare("INSERT INTO pendaftaran_seminar (nama, nim, prodi, pilihan_seminar, alasan) VALUES (?, ?, ?, ?, ?)");
		$stmt->bind_param("sssss", $nama, $nim, $prodi, $seminar, $alasan);
	}

	if ($stmt->execute()) {
		$pesan_sukses = "Data berhasil disimpan!";
	} else {
		$pesan_error = "Gagal menyimpan: " . $stmt->error;
	}
	$stmt->close();

	header("Location: index.php#seminar");
	exit;
}

// DELETE
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["hapus_id"])) {
	$id_hapus = $_POST["hapus_id"];
	$stmt = $conn->prepare("DELETE FROM pendaftaran_seminar WHERE id = ?");
	$stmt->bind_param("i", $id_hapus);
	if ($stmt->execute()) {
		$pesan_sukses = "Data berhasil dihapus!";
	}
	$stmt->close();

	header("Location: index.php#seminar");
	exit;
}

// READ
$edit_data = null;
if (isset($_GET["edit"])) {
	$id_edit = $_GET["edit"];
	$stmt = $conn->prepare("SELECT * FROM pendaftaran_seminar WHERE id = ?");
	$stmt->bind_param("i", $id_edit);
	$stmt->execute();
	$result = $stmt->get_result();
	$edit_data = $result->fetch_assoc();
	$stmt->close();
}

$semua_data = $conn->query("SELECT * FROM pendaftaran_seminar ORDER BY id DESC");

// ==========================================
// 4. VARIABEL & KONSTANTA (TUGAS P6)
// ==========================================
$nim = "0344300002";
$namaMahasiswa = "Cantika Putih";
$programStudi = "SI";
$tahunAkademik = "2026/2027";
$semester = 4;
$ipk = 3.75;
$statusAktif = true;
$catatanTambahan = null;
define("NAMA_MATA_KULIAH", "Pemrograman Web Dasar");
define("PROFIL_GITHUB", "satpamal");

$batasSemester = 8;
$sisaSemester = $batasSemester - $semester;
$semesterValid = $semester >= 1 && $semester <= $batasSemester;
$statusSemester = ($semesterValid && $statusAktif) ? "Sesuai rentang" : "Perlu diperiksa";

if ($semester < 3) {
	$keteranganSemester = "Semester awal";
} elseif ($semester <= 6) {
	$keteranganSemester = "Semester menengah";
} else {
	$keteranganSemester = "Semester akhir";
}

$namaProdi = ($programStudi == "SI") ? "Sistem Informasi" : (($programStudi == "TI") ? "Teknik Informatika" : "Lainnya");

switch ($programStudi) {
	case "SI":
		$fokusProgramStudi = "Sistem informasi dan proses bisnis";
		break;
	case "TI":
		$fokusProgramStudi = "Komputasi dan pengembangan perangkat lunak";
		break;
	default:
		$fokusProgramStudi = "Belum ditentukan";
}
?>
<!doctype html>
<html lang="id">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Profil Mahasiswa</title>
	<link rel="stylesheet" href="style.css" />
</head>

<body>
	<header>
		<div class="header-top">
			<h1>Profil Mahasiswa</h1>
			<button class="nav-toggle" id="navToggle" type="button" aria-label="Buka navigasi" aria-controls="navMenu" aria-expanded="false">&#9776;</button>
		</div>
		<nav>
			<ul id="navMenu">
				<li><a href="#home">Beranda</a></li>
				<li><a href="#about">Tentang</a></li>
				<li><a href="#contact">Kontak</a></li>
				<li><a href="#seminar">Pendaftaran Seminar</a></li>
			</ul>
		</nav>
	</header>
	<main>

		<!-- SECTION HOME -->
		<section id="home">
			<h2>Selamat Datang</h2>
			<p>Halo, saya <strong><?php echo $namaMahasiswa; ?></strong>. Saya sedang mempelajari matakuliah <strong><?php print NAMA_MATA_KULIAH; ?></strong> pada tahun akademik <?php echo $tahunAkademik; ?>.</p>
			<img src="img/foto-profil.jpg" alt="Foto profil Nama Mahasiswa" />
		</section>

		<!-- SECTION ABOUT -->
		<section id="about">
			<h2>Tentang Saya</h2>
			<article>
				<h3>Profil Singkat</h3>
				<p>Program Studi: <?php echo $namaProdi . " (" . $programStudi . ")"; ?></p>
				<p>Fokus program studi: <?php echo $fokusProgramStudi; ?></p>
				<p>Status mahasiswa: <?php echo $statusAktif ? "Aktif" : "Tidak aktif"; ?></p>
				<p>Semester: <?php echo $semester . " (" . $keteranganSemester . ")"; ?></p>
				<p>Sisa semester hingga batas: <?php echo $sisaSemester; ?></p>
				<p>Pemeriksaan rentang semester: <?php echo $statusSemester; ?></p>
				<p>IPK: <?php echo number_format($ipk, 2, ',', '.'); ?></p>
				<p>Catatan tambahan: <?php echo $catatanTambahan === null ? "Belum ada" : $catatanTambahan; ?></p>

				<h3>Target Belajar (Perulangan for)</h3>
				<ol>
					<?php
					for ($i = 1; $i <= 5; $i++) {
						echo "<li>Target belajar ke-" . $i . ": ";
						switch ($i) {
							case 1:
								echo "Memahami sintaks dasar PHP.";
								break;
							case 2:
								echo "Menggunakan variabel dan konstanta.";
								break;
							case 3:
								echo "Menerapkan operator dan percabangan.";
								break;
							case 4:
								echo "Menggunakan perulangan for dan while.";
								break;
							default:
								echo "Belum dipetakan";
								break;
						}
						echo "</li>";
					}
					?>
				</ol>

				<h3>Semester (Perulangan while):</h3>
				<ol>
					<?php
					$nomorSemester = 1;
					while ($nomorSemester <= 3) {
						echo "<li>Semester " . $nomorSemester . "</li>";
						$nomorSemester++;
					}
					?>
				</ol>
			</article>
		</section>

		<!-- SECTION CONTACT -->
		<section id="contact">
			<h2>Kontak</h2>
			<p>Kunjungi <a target="_blank" href="https://github.com/<?= PROFIL_GITHUB ?>">profil GitHub saya</a>.</p>

			<form id="contactForm" class="js-contact-form" data-validation="contact" action="index.php" method="post" novalidate>
				<input type="hidden" name="form_type" value="kontak">
				<div class="form-group">
					<label for="nama">Nama Lengkap</label><br />
					<input class="input-form" type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" minlength="3" maxlength="50" required />
				</div>
				<div class="form-group">
					<label for="email">Email</label><br />
					<input class="input-form" type="email" id="email" name="email" placeholder="nama@email.com" required />
				</div>
				<div class="form-group">
					<label for="semester">Semester</label><br />
					<input class="input-form" type="number" id="semester" name="semester" min="1" max="14" required />
				</div>
				<div class="form-group">
					<label for="tanggal">Tanggal Kunjungan</label><br />
					<input class="input-form" type="date" id="tanggal" name="tanggal" required />
				</div>
				<div class="form-group">
					<p>Jenis Pesan</p>
					<input type="radio" id="pertanyaan" name="jenis_pesan" value="pertanyaan" required />
					<label for="pertanyaan">Pertanyaan</label>
					<input type="radio" id="saran" name="jenis_pesan" value="saran" />
					<label for="saran">Saran</label>
				</div>
				<div class="form-group">
					<p>Topik yang Diminati</p>
					<input type="checkbox" id="minat-html" name="minat[]" value="HTML" />
					<label for="minat-html">HTML</label>
					<input type="checkbox" id="minat-css" name="minat[]" value="CSS" />
					<label for="minat-css">CSS</label>
				</div>
				<div class="form-group">
					<label for="prodi">Program Studi</label><br />
					<select class="input-form" id="prodi" name="prodi" required>
						<option value="">-- Pilih Program Studi --</option>
						<option value="SI">Sistem Informasi</option>
						<option value="TI">Teknik Informatika</option>
					</select>
				</div>
				<div class="form-group">
					<label for="pesan">Pesan</label><br />
					<textarea class="input-form" id="pesan" name="pesan" maxlength="300" placeholder="Tulis pesan Anda" required></textarea>
				</div>
				<button type="submit">Kirim</button>
				<button type="reset">Batal</button>
				<p class="form-feedback" data-form-feedback aria-live="polite"></p>
			</form>

			<?php if (isset($_SESSION["nama"])): ?>
				<article id="hasilKontak" class="submission-result" aria-live="polite">
					<h3>Data Formulir yang Dikirim</h3>
					<p><strong>Nama Lengkap:</strong> <?= htmlspecialchars($_SESSION["nama"] ?? "", ENT_QUOTES, "UTF-8") ?></p>
					<p><strong>Email:</strong> <?= htmlspecialchars($_SESSION["email"] ?? "", ENT_QUOTES, "UTF-8") ?></p>
					<p><strong>Semester:</strong> <?= htmlspecialchars($_SESSION["semester"] ?? "", ENT_QUOTES, "UTF-8") ?></p>
					<p><strong>Tanggal Kunjungan:</strong> <?= htmlspecialchars($_SESSION["tanggal"] ?? "", ENT_QUOTES, "UTF-8") ?></p>
					<p><strong>Jenis Pesan:</strong> <?= htmlspecialchars($_SESSION["jenis_pesan"] ?? "", ENT_QUOTES, "UTF-8") ?></p>
					<p><strong>Topik yang Diminati:</strong> <?= htmlspecialchars(implode(", ", $_SESSION["minat"] ?? []), ENT_QUOTES, "UTF-8") ?></p>
					<p><strong>Program Studi:</strong> <?= htmlspecialchars($_SESSION["prodi"] ?? "", ENT_QUOTES, "UTF-8") ?></p>
					<p><strong>Pesan:</strong> <?= nl2br(htmlspecialchars($_SESSION["pesan"] ?? "", ENT_QUOTES, "UTF-8")) ?></p>
				</article>
			<?php endif; ?>
		</section>

		<!-- SECTION SEMINAR (CRUD) -->
		<section id="seminar">
			<h2>Pendaftaran Seminar Teknologi</h2>

			<?php if (isset($pesan_sukses)) echo "<p style='color:green'>$pesan_sukses</p>"; ?>
			<?php if (isset($pesan_error)) echo "<p style='color:red'>$pesan_error</p>"; ?>

			<form action="index.php#seminar" method="post">
				<input type="hidden" name="form_type" value="seminar">
				<input type="hidden" name="id" value="<?= $edit_data['id'] ?? '' ?>">

				<label for="nama">Nama Peserta</label>
				<input type="text" id="nama" name="nama" value="<?= $edit_data['nama'] ?? '' ?>" placeholder="Masukkan nama peserta" required>

				<label for="nim">NIM</label>
				<input type="text" id="nim" name="nim" value="<?= $edit_data['nim'] ?? '' ?>" placeholder="Masukkan NIM" required>

				<label for="prodi">Program Studi</label>
				<input type="text" id="prodi" name="prodi" value="<?= $edit_data['prodi'] ?? '' ?>" placeholder="Masukkan program studi" required>

				<label for="pilihan_seminar">Pilihan Seminar</label>
				<select id="pilihan_seminar" name="pilihan_seminar" required>
					<option value="">-- Pilih Seminar --</option>
					<option value="Bisnis Digital" <?= ($edit_data['pilihan_seminar'] ?? '') == 'Bisnis Digital' ? 'selected' : '' ?>>Artificial Intelligence</option>
					<option value="Teknik Informatika" <?= ($edit_data['pilihan_seminar'] ?? '') == 'Teknik Informatika' ? 'selected' : '' ?>>Web Development</option>
					<option value="Sistem Informasi" <?= ($edit_data['pilihan_seminar'] ?? '') == 'Sistem Informasi' ? 'selected' : '' ?>>Cyber Security</option>
					<option value="Pendidikan Informasi" <?= ($edit_data['pilihan_seminar'] ?? '') == 'Pendidikan Informasi' ? 'selected' : '' ?>>Data Analytics</option>
				</select>

				<label for="alasan">Alasan kamu Mengikuti Seminar</label>
				<textarea id="alasan" name="alasan" placeholder="Tuliskan alasan mengikuti seminar" rows="4" required><?= $edit_data['alasan'] ?? '' ?></textarea>

				<button type="submit"><?= $edit_data ? "Update Data" : "Kirim" ?></button>
				<?php if ($edit_data): ?>
					<a href="index.php#seminar" style="margin-left: 10px; text-decoration: none;">Batal Edit</a>
				<?php else: ?>
					<button type="reset">Batal</button>
				<?php endif; ?>
			</form>

			<h3 style="margin-top: 30px;">Daftar Peserta Seminar</h3>
			<table border="1" cellpadding="10" cellspacing="0" style="width:100%; text-align:left;">
				<thead>
					<tr>
						<th>ID</th>
						<th>Nama</th>
						<th>NIM</th>
						<th>Prodi</th>
						<th>Seminar</th>
						<th>Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php if ($semua_data->num_rows > 0): ?>
						<?php while ($row = $semua_data->fetch_assoc()): ?>
							<tr>
								<td><?= $row['id'] ?></td>
								<td><?= htmlspecialchars($row['nama']) ?></td>
								<td><?= htmlspecialchars($row['nim']) ?></td>
								<td><?= htmlspecialchars($row['prodi']) ?></td>
								<td><?= htmlspecialchars($row['pilihan_seminar']) ?></td>
								<td>
									<a href="?edit=<?= $row['id'] ?>#seminar">Edit</a> |
									<form method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
										<input type="hidden" name="hapus_id" value="<?= $row['id'] ?>">
										<button type="submit" style="color:red; cursor:pointer; border:none; background:none;">Hapus</button>
									</form>
								</td>
							</tr>
						<?php endwhile; ?>
					<?php else: ?>
						<tr>
							<td colspan="6">Belum ada data pendaftaran.</td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>
		</section>

	</main>

	<footer>
		<p>&copy; <?= date("Y") ?> <?php echo $namaMahasiswa; ?> [<?= $nim ?>]</p>
	</footer>
	<script src="script.js"></script>
</body>

</html>