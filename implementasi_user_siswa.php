// Membuat objek
$admin = new Admin("Pak Budi");
$guru = new Guru("Bu Sinta", "Matematika");
$siswa = new Siswa("Andi");

// Simulasi login
echo $admin->login();
echo $guru->login();
echo $siswa->login();

// Admin mengelola kelas
echo $admin->kelolaKelas();

// Guru memberi nilai
echo $guru->beriNilai(90);

// Siswa menerima nilai
$siswa->tambahNilai(90);
$siswa->tambahNilai(85);

// Siswa melihat rata-rata
echo $siswa->lihatRataRata();