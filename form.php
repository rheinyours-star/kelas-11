<?php require 'navbar.php'; ?> 

<div class="container my-4"> 
    <div class="row justify-content-center"> 
        <div class="col-md-6"> 

            <!-- CEK EMPTY PHP + POPUP JAVASCRIPT -->
            <?php
            if (isset($_POST['kirim'])) {
                // Ambil data input
                $nis = $_POST['nis']; 
                $nama = $_POST['nama']; 
                $kelas = $_POST['kelas']; 
                $username = $_POST['username']; 
                $password = $_POST['password']; 

                // Cek pakai empty() jika ada salah satu yang kosong
                if (empty($nis) || empty($nama) || empty($kelas) || empty($username) || empty($password)) {
                    // Munculkan popup javascript melayang di bawah search bar
                    echo "<script>alert('Gagal! Data tidak boleh kosong.');</script>";
                } else {
                    // Penanda kalau semua form sudah terisi aman
                    $sukses = true;
                }
            }
            ?>

            <!-- Form Dimulai --> 
            <form action="" method="POST"> 
                <!-- Satu Card Utama --> 
                <div class="card mb-3"> 
                    <div class="card-header"> 
                        <h3 class="mb-0">Form Tambah Siswa</h3> 
                    </div> 
                    <div class="card-body"> 
                        <!-- Bagian 1: Data Utama -->
                        <div class="form-floating mb-3"> 
                            <input type="text" name="nis" class="form-control" placeholder="NIS"> 
                            <label for="nis">Nomor Induk Siswa</label> 
                        </div> 
                        <div class="form-floating mb-3"> 
                            <input type="text" name="nama" class="form-control" placeholder="Nama"> 
                            <label for="nama">Nama Lengkap Siswa</label> 
                        </div> 
                        <div class="form-floating mb-3"> 
                            <input type="text" name="kelas" class="form-control" placeholder="Kelas"> 
                            <label for="kelas">Kelas Siswa</label> 
                        </div> 

                        <hr> <!-- Garis Pembatas -->

                        <!-- Bagian 2: Gender -->
                        <h5 class="mb-3">Jenis Kelamin</h5>
                        <div class="form-check"> 
                            <input class="form-check-input" type="radio" name="jenis_kelamin" value="Laki-laki"> 
                            <label class="form-check-label" for="genderL">Laki-laki</label> 
                        </div> 
                        <div class="form-check mb-3"> 
                            <input class="form-check-input" type="radio" name="jenis_kelamin" value="Perempuan" checked> 
                            <label class="form-check-label" for="genderP">Perempuan</label> 
                        </div> 

                        <hr> <!-- Garis Pembatas -->

                        <!-- Bagian 3: Data Kredensial Akun -->
                        <h5 class="mb-3">Data Kredensial Akun</h5>
                        <div class="form-floating mb-3"> 
                            <input type="text" name="username" class="form-control" placeholder="Username"> 
                            <label for="username">Username Akun</label> 
                        </div> 
                        <div class="form-floating mb-3"> 
                            <input type="password" name="password" class="form-control" placeholder="Password"> 
                            <label for="password">Password Akun</label> 
                        </div> 
                    </div> 
                </div> 

                <!-- Tombol --> 
                <div class="mb-4"> 
                    <button type="submit" name="kirim" class="btn btn-primary btn-lg">Simpan Data</button> 
                    <button type="button" class="btn btn-secondary btn-lg">Kembali</button> 
                </div> 
            </form> 
            <!-- Done --> 
        </div> 
    </div> 
</div> 

<!-- Output cetak data hanya jalan kalau variabel $sukses ada nilainya -->
<?php if(isset($sukses)): ?> 
<div class="container mb-5">
    <h3>Output dari Form:</h3> 
    <hr> 
    <?php 
    $jenis_kelamin = $_POST['jenis_kelamin']; 

    echo "NIS = " . $nis . "<br>"; 
    echo "Nama = " . $nama . "<br>"; 
    echo "Kelas = " . $kelas . "<br>"; 
    echo "Jenis Kelamin = " . $jenis_kelamin . "<br>"; 
    ?> 
</div>
<?php endif; ?> 

<?php require 'footer.php'; ?>
