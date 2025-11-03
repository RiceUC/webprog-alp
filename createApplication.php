<?php
    require_once("backend/controller.php");
    $event_id = $_GET['event_id'];
    $event = getEventWithID($event_id);

    if (isset($_POST['submit'])) {
        $event_id = $_POST['event_id'];
        $nama = $_POST['nama'];
        $email = $_POST['email'];
        $nim = $_POST['nim'];
        $kontak = $_POST['kontak'];
        $jurusan = $_POST['jurusan'];
        $angkatan = $_POST['angkatan'];
        $divisi1 = $_POST['divisi1'];
        $divisi2 = $_POST['divisi2'];

        // File Upload Handling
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

                // Check file size (max 500mb)
                if ($fileSize <= $maxSize) {
                    $fileNameNew = uniqid('', true).".".$fileActualExt;
                    $fileDestination = 'uploads/berkas/'.$fileNameNew;
                    move_uploaded_file($fileTmpName, $fileDestination);
                    
                    // Database Insertion
                    $sql_check = "SELECT * FROM event_applications WHERE event_id=$event_id AND nim = $nim";
                    $result = $conn->query($sql_check);

                    if ($result -> num_rows > 0) {
                        $_SESSION['error'] = "Application dari nim \"$nim\" pada acara \"$namaAcara\" sudah terdaftar. Silahkan mendaftar pada acara lain";
                        header("Location: kepanitiaan.php");
                        exit();
                    } else {
                        // Validate form data
                        $sql = "INSERT INTO event_applications (nama_lengkap, email, nim, kontak, jurusan, angkatan, pilihan_divisi_1, pilihan_divisi_2, berkas_url, event_id) VALUES('$nama', '$email', '$nim', '$kontak', '$jurusan', '$angkatan', '$divisi1', '$divisi2', '$fileDestination', $event_id)";
                        if ($conn -> query($sql)) {
                            header("Location:kepanitiaan.php?success=create");
                            exit();
                        }
                    }
                } else {
                    echo "<script type='text/javascript'>alert('File terlalu besar! Maksimal 500mb.');</script>";
                }
            } else {
                echo "<script type='text/javascript'>alert('Ada error dalam file upload!');</script>";
            }
        } else {
            echo "<script type='text/javascript'>alert('Format file tidak didukung. Silahkan unggah file dengan format berbeda.')</script>";
            exit();
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UC Collab | Beranda</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <!-- JQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Navigation Bar -->
    <?php include "layout/nav.html" ?>

    <!-- Section : FORM DAFTAR KEPANITIAAN -->
    <section class="bg-[#FFFEF8]">
        <div class="w-3/4 md:max-w-4xl m-10 mx-auto bg-[#FFF3E9] p-8 rounded-lg shadow text-[#273F4F]">
        <!-- POSTER & NAMA ACARA -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold mt-2 mb-4">Form Pendaftaran <?=$event['event_name']?></h1>
            <img src="<?=$event['poster_url']?>" alt="Poster O-Week 2025" class="mx-auto w-full max-w-md rounded-lg shadow-lg">
        </div>

        <!-- FORM START -->
        <form method="POST" action="createApplication.php?applicationid=<?php echo $_GET['event_id']; ?>" enctype="multipart/form-data" class="space-y-8">
            <!-- Data Diri -->
            <input type="hidden" name="event_id" value="<?php echo $_GET['event_id']; ?>">

            <div>
                <h2 class="text-2xl font-semibold mb-4">Data Diri</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block mb-1 font-medium" for="nama">Nama Lengkap*</label>
                    <input type="text" id="nama" name="nama" class="w-full rounded-lg border-2 shadow-sm px-3 py-2" required>
                </div>
                <div>
                    <label class="block mb-1 font-medium" for="email">Email*</label>
                    <input type="email" id="email" name="email" class="w-full rounded-lg border-2 shadow-sm px-3 py-2" required>
                </div>
                <div>
                    <label class="block mb-1 font-medium" for="nim">NIM*</label>
                    <input type="text" id="nim" name="nim" class="w-full rounded-lg border-2 shadow-sm px-3 py-2" required>
                </div>
                <div>
                    <label class="block mb-1 font-medium" for="kontak">ID Line/ No. Whatsapp*</label>
                    <input type="text" id="kontak" name="kontak" class="w-full rounded-lg border-2 shadow-sm px-3 py-2" required>
                </div>
                <div>
                    <label class="block mb-1 font-medium" for="jurusan">Jurusan*</label>
                    <select id="jurusan" name="jurusan" class="w-full rounded-lg border-2 shadow-sm px-3 py-2" required>
                        <option value="">Pilih Jurusan</option>
                        <option value="IBM-RC">International Business Management - Regular Class</option>
                        <option value="IBM-IC">International Business Management - International Class</option>
                        <option value="ACC">Accounting</option>
                        <option value="VCD">Visual Communication Design</option>
                        <option value="ARS">Architecture</option>
                        <option value="FDB">Fashion Design Business</option>
                        <option value="HTB">Hotel & Tourism Business</option>
                        <option value="CB">Culinary Business</option>
                        <option value="FTP">Food Technology Program</option>
                        <option value="IMT">Informatics</option>
                        <option value="ISB">Information Systems for Business</option>
                        <option value="MED-RC">Medical - Regular Class</option>
                        <option value="MED-IC">Medical - International Class</option>
                        <option value="PSY">Psychology</option>
                        <option value="FIKOM">Communication</option>
                    </select>
                </div>
                <div>
                    <label class="block mb-1 font-medium" for="angkatan">Angkatan*</label>
                    <select id="angkatan" name="angkatan" class="w-full rounded-lg border-2 shadow-sm px-3 py-2" required>
                        <option value="2021">2021</option>
                        <option value="2022">2022</option>
                        <option value="2023">2023</option>
                        <option value="2024">2024</option>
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
                    <option value=>Pilih Divisi</option>
                    <option value="Inventory">Inventory</option>
                    <option value="Event">Event</option>
                    <option value="Marketing">Marketing</option>
                    <option value="LO (Liason Officer)">LO (Liason Officer)</option>
                    <option value="Food and Drinks">Food and Drinks</option>
                    <option value="Fundraising and Sponsorship">Fundraising and Sponsorship</option>
                    <option value="Security and Health">Security and Health</option>
                    <option value="PDD Documentation">PDD Documentation</option>
                    <option value="PDD Design">PDD Design</option>
                    </select>
                </div>
                <div>
                    <label class="block mb-1 font-medium" for="divisi2">Pilihan Divisi 2*</label>
                    <select id="divisi2" name="divisi2" class="w-full rounded-lg border-2 shadow-sm px-3 py-2" required>
                    <option value=>Pilih Divisi</option>
                    <option value="Inventory">Inventory</option>
                    <option value="Event">Event</option>
                    <option value="Marketing">Marketing</option>
                    <option value="LO (Liason Officer)">LO (Liason Officer)</option>
                    <option value="Food and Drinks">Food and Drinks</option>
                    <option value="Fundraising and Sponsorship">Fundraising and Sponsorship</option>
                    <option value="Security and Health">Security and Health</option>
                    <option value="PDD Documentation">PDD Documentation</option>
                    <option value="PDD Design">PDD Design</option>
                    </select>
                </div>
                </div>

            <!-- Pengumpulan Data -->
            <div class="mt-6">
            <!-- Custom Upload Box -->
                <h2 class="text-2xl font-semibold mb-4">Pengumpulan Data</h2>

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
                        required 
                    />
                    </label>
                </div>
                </div>


            <div class="mt-6 text-center">
            <button name="submit" type="submit"
                class="inline-flex items-center justify-center px-6 py-3 bg-orange-500 text-white font-semibold rounded-xl shadow-md transition duration-300 ease-in-out hover:bg-orange-600 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2">
                Kirim
            </button>
            </div>


            </form>
        </div>
    </section>

    <!--  -->
    <?php include "layout/footer.html"?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            console.log('Form method:', form.method);
            console.log('Form action:', form.action);
            
            form.addEventListener('submit', function(e) {
                console.log('Form is being submitted with method:', this.method);
            });
        });
    </script>
</body>
</html>