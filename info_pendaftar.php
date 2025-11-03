<?php
    require_once("backend/controller.php");
    session_start();

    if(!isset($_SESSION['user_id'])) {
        header ("location: masuk.php");
    }

    $event_id = $_GET['event_id'];

    $data_to_be_updated = $_GET["application_id"];
    $application = getApplicationWithID($data_to_be_updated);

    if (isset($_POST["submit"])) {
        // Get form data
        $nama = $_POST['nama'];
        $email = $_POST['email'];
        $nim = $_POST['nim'];
        $kontak = $_POST['kontak'];
        $jurusan = $_POST['jurusan'];
        $angkatan = $_POST['angkatan'];
        $divisi1 = $_POST['divisi1'];
        $divisi2 = $_POST['divisi2'];

        $fileDestination = $application['berkas_url']; // default: pakai berkas lama

        // File Upload Handling
        if (!empty($_FILES['berkas']['name'])) {
            $fileName = $_FILES['berkas']['name'];
            $fileTmpName = $_FILES['berkas']['tmp_name'];
            $fileSize = $_FILES['berkas']['size'];
            $fileError = $_FILES['berkas']['error'];
            $fileType = $_FILES['berkas']['type'];

            $fileExt = explode('.', $fileName);
            $fileActualExt = strtolower(end($fileExt));
            $allowed = array('pdf','docx','png','jpg','jpeg');

            if (in_array($fileActualExt, $allowed)) {
                if ($fileError === 0) {
                    $maxSize = 500 * 1024 * 1024; // 500 MB in bytes

                    if ($fileSize <= $maxSize) {
                        $fileNameNew = uniqid('', true).".".$fileActualExt;
                        $fileDestination = 'uploads/berkas/'.$fileNameNew;
                        move_uploaded_file($fileTmpName, $fileDestination);
                    } else {
                        echo "<script type='text/javascript'>alert('File terlalu besar! Maksimal 500mb.');</script>";
                        exit();
                    }
                } else {
                    echo "<script type='text/javascript'>alert('Ada error dalam file upload!');</script>";
                    exit();
                }
            } else {
                echo "<script type='text/javascript'>alert('Format file tidak didukung. Silahkan unggah file dengan format berbeda.')</script>";
                exit();
            }
        }
            
        $result = updateApplication($data_to_be_updated, $nama, $email, $nim, $kontak, $jurusan, $angkatan, $divisi1, $divisi2, $fileDestination);
        if($result) {
            header("location: list_pendaftar.php?event_id=" . urlencode($event_id) . "&success=update");
            exit();
        } else {
            echo "<script>alert('Gagal mengupdate data!');</script>";
        }
    }    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UC Collab | Form Pendaftaran</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- JQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <!-- Navigation Bar -->
    <?php include "layout/navAdmin.php"?>

    <!-- Section : FORM DAFTAR KEPANITIAAN -->
    <section class="bg-[#FFFEF8]">
        <div class="w-3/4 md:max-w-4xl m-10 mx-auto bg-[#FFF3E9] p-8 rounded-lg shadow text-[#273F4F]">
        <!-- JUDUL -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold mt-2 mb-4">Informasi Pendaftar</h1>
        </div>

        <!-- FORM START -->
        <form action="info_pendaftar.php?event_id=<?=$event_id?>&application_id=<?=$data_to_be_updated;?>" method="POST" enctype="multipart/form-data" class="space-y-8">
            <!-- Data Diri -->
            <div>
                <h2 class="text-2xl font-semibold mb-4">Data Diri</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block mb-1 font-medium" for="nama">Nama Lengkap*</label>
                    <input type="text" id="nama" name="nama" class="w-full rounded-lg border-2 shadow-sm px-3 py-2" value="<?=$application["nama_lengkap"];?>" required>
                </div>
                <div>
                    <label class="block mb-1 font-medium" for="email">Email*</label>
                    <input type="email" id="email" name="email" class="w-full rounded-lg border-2 shadow-sm px-3 py-2" value="<?=$application["email"];?>" required>
                </div>
                <div>
                    <label class="block mb-1 font-medium" for="nim">NIM*</label>
                    <input type="text" id="nim" name="nim" class="w-full rounded-lg border-2 shadow-sm px-3 py-2" value="<?=$application["nim"];?>" required>
                </div>
                <div>
                    <label class="block mb-1 font-medium" for="kontak">ID Line/ No. Whatsapp*</label>
                    <input type="text" id="kontak" name="kontak" class="w-full rounded-lg border-2 shadow-sm px-3 py-2" value="<?=$application["kontak"];?>" required>
                </div>
                <div>
                    <label class="block mb-1 font-medium" for="jurusan">Jurusan*</label>
                    <select id="jurusan" name="jurusan" class="w-full rounded-lg border-2 shadow-sm px-3 py-2" required>
                        <option value="IBM-RC" <?= ($application["jurusan"] == "IBM-RC") ? 'selected' : '' ?>>International Business Management - Regular Class</option>
                        <option value="IBM-IC" <?= ($application["jurusan"] == "IBM-IC") ? 'selected' : '' ?>>International Business Management - International Class</option>
                        <option value="ACC" <?= ($application["jurusan"] == "ACC") ? 'selected' : '' ?>>Accounting</option>
                        <option value="VCD" <?= ($application["jurusan"] == "VCD") ? 'selected' : '' ?>>Visual Communication Design</option>
                        <option value="ARS" <?= ($application["jurusan"] == "ARS") ? 'selected' : '' ?>>Architecture</option>
                        <option value="FDB" <?= ($application["jurusan"] == "FDB") ? 'selected' : '' ?>>Fashion Design Business</option>
                        <option value="HTB" <?= ($application["jurusan"] == "HTB") ? 'selected' : '' ?>>Hotel & Tourism Business</option>
                        <option value="CB" <?= ($application["jurusan"] == "CB") ? 'selected' : '' ?>>Culinary Business</option>
                        <option value="FTP" <?= ($application["jurusan"] == "FTP") ? 'selected' : '' ?>>Food Technology Program</option>
                        <option value="IMT" <?= ($application["jurusan"] == "IMT") ? 'selected' : '' ?>>Informatics</option>
                        <option value="ISB" <?= ($application["jurusan"] == "ISB") ? 'selected' : '' ?>>Information Systems for Business</option>
                        <option value="MED-RC" <?= ($application["jurusan"] == "MED-RC") ? 'selected' : '' ?>>Medical - Regular Class</option>
                        <option value="MED-IC" <?= ($application["jurusan"] == "MED-IC") ? 'selected' : '' ?>>Medical - International Class</option>
                        <option value="PSY" <?= ($application["jurusan"] == "PSY") ? 'selected' : '' ?>>Psychology</option>
                        <option value="FIKOM" <?= ($application["jurusan"] == "FIKOM") ? 'selected' : '' ?>>Communication</option>
                    </select>
                </div>
                <div>
                    <label class="block mb-1 font-medium" for="angkatan">Angkatan*</label>
                    <select id="angkatan" name="angkatan" class="w-full rounded-lg border-2 shadow-sm px-3 py-2" value="<?=$application["jurusan"];?>" required>
                        <option value="2021" <?=($application["angkatan"] == "2021") ? 'selected' : ''?>>2021</option>
                        <option value="2022" <?=($application["angkatan"] == "2022") ? 'selected' : ''?>>2022</option>
                        <option value="2023" <?=($application["angkatan"] == "2023") ? 'selected' : ''?>>2023</option>
                        <option value="2024" <?=($application["angkatan"] == "2024") ? 'selected' : ''?>>2024</option>
                    </select>
                </div>
                </div>
            </div>

            <!-- Pilihan Divisi -->
            <div>
                <h2 class="text-2xl font-semibold mb-4">Pilihan Divisi</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block mb-1 font-medium" for="divisi1">Pilihan Divisi 1*</label>
                    <select id="divisi1" name="divisi1" class="w-full rounded-lg border-2 shadow-sm px-3 py-2" required>
                    <option value="">Pilih Divisi</option>
                    <option value="Inventory" <?= ($application["pilihan_divisi_1"] == "Inventory") ? 'selected' : '' ?>>Inventory</option>
                    <option value="Event" <?= ($application["pilihan_divisi_2"] == "Event") ? 'selected' : '' ?>>Event</option>
                    <option value="Marketing" <?= ($application["pilihan_divisi_1"] == "Marketing") ? 'selected' : '' ?>>Marketing</option>
                    <option value="LO (Liason Officer)" <?= ($application["pilihan_divisi_1"] == "LO (Liason Officer)") ? 'selected' : '' ?>>LO (Liason Officer)</option>
                    <option value="Food and Drinks" <?= ($application["pilihan_divisi_1"] == "Food and Drinks") ? 'selected' : '' ?>>Food and Drinks</option>
                    <option value="Fundraising and Sponsorship" <?= ($application["pilihan_divisi_1"] == "Fundraising and Sponsorship") ? 'selected' : '' ?>>Fundraising and Sponsorship</option>
                    <option value="Security and Health" <?= ($application["pilihan_divisi_1"] == "Security and Health") ? 'selected' : '' ?>>Security and Health</option>
                    <option value="PDD Documentation" <?= ($application["pilihan_divisi_1"] == "PDD Documentation") ? 'selected' : '' ?>>PDD Documentation</option>
                    <option value="PDD Design" <?= ($application["pilihan_divisi_1"] == "PDD Design") ? 'selected' : '' ?>>PDD Design</option>
                    </select>
                </div>
                <div>
                    <label class="block mb-1 font-medium" for="divisi2">Pilihan Divisi 2*</label>
                    <select id="divisi2" name="divisi2" class="w-full rounded-lg border-2 shadow-sm px-3 py-2" required>
                    <option value="">Pilih Divisi</option>
                    <option value="Inventory" <?= ($application["pilihan_divisi_2"] == "Inventory") ? 'selected' : '' ?>>Inventory</option>
                    <option value="Event" <?= ($application["pilihan_divisi_2"] == "Event") ? 'selected' : '' ?>>Event</option>
                    <option value="Marketing" <?= ($application["pilihan_divisi_2"] == "Marketing") ? 'selected' : '' ?>>Marketing</option>
                    <option value="LO (Liason Officer)" <?= ($application["pilihan_divisi_2"] == "LO (Liason Officer)") ? 'selected' : '' ?>>LO (Liason Officer)</option>
                    <option value="Food and Drinks" <?= ($application["pilihan_divisi_2"] == "Food and Drinks") ? 'selected' : '' ?>>Food and Drinks</option>
                    <option value="Fundraising and Sponsorship" <?= ($application["pilihan_divisi_2"] == "Fundraising and Sponsorship") ? 'selected' : '' ?>>Fundraising and Sponsorship</option>
                    <option value="Security and Health" <?= ($application["pilihan_divisi_2"] == "Security and Health") ? 'selected' : '' ?>>Security and Health</option>
                    <option value="PDD Documentation" <?= ($application["pilihan_divisi_2"] == "PDD Documentation") ? 'selected' : '' ?>>PDD Documentation</option>
                    <option value="PDD Design" <?= ($application["pilihan_divisi_2"] == "PDD Design") ? 'selected' : '' ?>>PDD Design</option>
                    </select>
                </div>
                </div>

                

                <!-- Pengumpulan Data -->
                <div class="mt-6">
                <!-- Custom Upload Box -->
                    <h2 class="text-2xl font-semibold mb-4">Pengumpulan Data</h2>

                    <!-- Current File Display -->
                    <?php if (!empty($application['berkas_url'])): ?>
                    <div class="mb-6 p-4 bg-orange-50 rounded-lg border border-orange-200">
                        <h3 class="text-lg font-semibold mb-2 text-orange-800">Berkas Saat Ini</h3>
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-orange-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"/>
                            </svg>
                            <a href="<?= htmlspecialchars($application['berkas_url']) ?>" 
                            target="_blank" 
                            class="text-orange-600 hover:text-orange-800 underline font-medium">
                                Lihat Berkas
                            </a>
                            <span class="text-sm text-gray-500">
                                (File yang sudah diunggah)
                            </span>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="w-full">
                        <label for="berkas" class="block text-sm font-medium text-gray-700 mb-2">Unggahan Berkas*</label>
                        
                        <label for="berkas"
                        class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-orange-300 rounded-xl cursor-pointer bg-white hover:bg-orange-50 transition">
                        
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <svg class="w-10 h-10 mb-3 text-orange-400" fill="none" stroke="currentColor" stroke-width="1.8"
                            viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 16l4-4a1 1 0 011.414 0l2.086 2.086a1 1 0 001.414 0L20 8M4 6h16a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V8a2 2 0 012-2z" />
                            </svg>
                            <p class="mb-1 text-sm text-gray-600">Klik untuk mengunggah berkas</p>
                            <p class="text-xs text-gray-400">PDF, DOCX, PNG, JPG (maks 10MB)</p>
                        </div>

                        <input 
                            id="berkas" 
                            name="berkas" 
                            type="file" 
                            class="hidden" 
                            accept=".pdf,.docx,.png,.jpg,.jpeg"
                        />
                        </label>
                    </div>
                    </div>


                <div class="mt-6 text-center flex justify-center space-x-4">
                <button name="delete-btn" type="button" onclick="confirmDelete()"
                    class="inline-flex items-center justify-center px-6 py-3 bg-red-500 text-white font-semibold rounded-xl shadow-md transition duration-300 ease-in-out hover:bg-red-600 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-red-400 focus:ring-offset-2">
                    Hapus
                </button>

                <button name="submit" type="submit"
                    class="inline-flex items-center justify-center px-6 py-3 bg-orange-500 text-white font-semibold rounded-xl shadow-md transition duration-300 ease-in-out hover:bg-orange-600 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2">
                    Simpan
                </button>
            </div>
    </form>

            <script>
            function confirmDelete() {
                if (confirm('Apakah Anda yakin ingin menghapus?')) {
                    // Add your delete logic here
                    window.location.href = 'deleteApplication.php?event_id=<?php echo $event_id; ?>&deleteid=<?php echo $data_to_be_updated; ?>';
                }
            }
            </script>
            </section>

    <!-- Footer -->
    <?php include "layout/footer.html"?>

</body>
</html>