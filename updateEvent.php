<?php
    require_once("backend/controller.php");
    session_start();

    $data_to_be_updated = $_GET["updateid"];
    $data = getEventWithID($data_to_be_updated);
    
    if (isset($_POST["submit"])) {
        // Get form data
        $namaKepanitiaan = $_POST['namaAcaraEdit'];
        $kategori = $_POST['kategoriEdit'];
        $deskripsi = $_POST['deskripsiEdit'];
        $tanggalTutup = $_POST['tanggalTutupEdit'];
        $lokasi = $_POST['lokasiEdit'];
        $fileDestination = 'uploads/berkas/'.$data['poster_url'];

        if (!empty($_FILES['posterEdit']['name'])) {
            $fileName = $_FILES['posterEdit']['name'];
            $fileTmpName = $_FILES['posterEdit']['tmp_name'];
            $fileSize = $_FILES['posterEdit']['size'];
            $fileError = $_FILES['posterEdit']['error'];
            $fileType = $_FILES['posterEdit']['type'];

            $fileExt = explode('.', $fileName);
            $fileActualExt = strtolower(end($fileExt));
            $allowed = array('jpg', 'jpeg', 'png');
            if (in_array($fileActualExt, $allowed)) {
                if ($fileError === 0) {
                    // Debug Message
                    // echo "<script type='text/javascript'>alert('File size: \"". $fileSize ."\"bytes');</script>";

                    $maxSize = 500 * 1024 * 1024; // 500 MB in bytes

                    // Check file size (max 500MB)
                    if ($fileSize <= $maxSize) {
                        // The uniqid() function generates a unique ID based on the microtime (the current time in microseconds)
                        $fileNameNew = uniqid('', true).".".$fileActualExt;
                        $fileDestination = 'uploads/'.$fileNameNew;
                        move_uploaded_file($fileTmpName, $fileDestination);

                    } else {
                        echo "<script type='text/javascript'>alert('File terlalu besar! Maksimal 500mb.');</script>";
                    }
                } else {
                    echo "<script type='text/javascript'>alert('Ada error dalam file upload!');</script>";
                }
            } else {
                echo "<script type='text/javascript'>
                    alert('Format file tidak didukung. Silakan unggah file JPG atau PNG.');
                    window.location.href = 'updateEvent.php?updateid=$data_to_be_updated';
                </script>";
                exit();
            }
        }
        $result = updateEvent($data_to_be_updated, $namaKepanitiaan, $deskripsi, $lokasi, $tanggalTutup, $fileDestination, $kategori);
        if($result) {
            header("Location: dashboard.php?success=update");
            exit();
        } else {
            echo "<script>alert('Gagal mengupdate event.');</script>";
        }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Create Event</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <?php if (isset($_SESSION['error'])): ?>
        <script>
            alert("<?php echo $_SESSION['error']; ?>");
        </script>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- Navigation Bar -->
    <?php include "layout/navAdmin.php" ?>

    <!-- Section : FORM UPLOAD OPEN RECRUITMENT KEPANITIAAN -->
    <section class="bg-[#FFFEF8]">
        <div class="w-3/4 md:max-w-4xl m-10 mx-auto bg-[#FFF3E9] p-8 rounded-lg shadow text-[#273F4F]">

            <h1 class="text-3xl font-semibold text-center mb-8">Edit Informasi Acara</h1>

            <form class="space-y-8" action="updateEvent.php?updateid=<?=$data_to_be_updated?>" method="POST" enctype="multipart/form-data">
                <!-- Informasi Umum -->
                <div>
                    <h2 class="text-2xl font-semibold mb-4">Informasi Umum</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block mb-1 font-medium" for="namaKepanitiaan">Nama Kepanitiaan*</label>
                        <input type="text" id="namaKepanitiaan" name="namaAcaraEdit" class="w-full rounded-lg border-2 shadow-sm px-3 py-2" value="<?=$data['event_name']?>">
                    </div>
                    <div>
                        <label class="block mb-1 font-medium" for="kategori">Kategori*</label>
                        <select id="kategori" name="kategoriEdit" class="w-full rounded-lg border-2 shadow-sm px-3 py-2" value="<?=$data['category_id']?>">
                        <option value=>Pilih Kategori</option>
                        <option value=1 <?= $data['category_id'] == 1 ? 'selected' : '' ?>>Seminar</option>
                        <option value=2 <?= $data['category_id'] == 2 ? 'selected' : '' ?>>Workshop</option>
                        <option value=3 <?= $data['category_id'] == 3 ? 'selected' : '' ?>>Kompetisi</option>
                        <option value=4 <?= $data['category_id'] == 4 ? 'selected' : '' ?>>Bazaar</option>
                        <option value=5 <?= $data['category_id'] == 5 ? 'selected' : '' ?>>O-Week</option>
                        </select>
                    </div>
                    <div>
                        <label class="block mb-1 font-medium" for="deskripsi">Deskripsi Singkat*</label>
                        <textarea id="deskripsi" name="deskripsiEdit" class="w-full rounded-lg border-2 shadow-sm px-3 py-2" ><?= htmlspecialchars($data['description']) ?></textarea>
                    </div>
                    
                    </div>
                </div>

                <!-- Waktu & Lokasi -->
                <div>
                    <h2 class="text-2xl font-semibold mb-4">Waktu & Lokasi</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block mb-1 font-medium" for="tanggalTutupEdit">Tanggal Pendaftaran Ditutup*</label>
                            <input type="date" id="tanggalTutup" name="tanggalTutupEdit" class="w-full rounded-lg border-2 shadow-sm px-3 py-2" value="<?=$data['application_deadline']?>">
                        </div>
                        <div>
                            <label class="block mb-1 font-medium" for="lokasiEdit">Lokasi*</label>
                            <input type="text" id="lokasi" name="lokasiEdit" class="w-full rounded-lg border-2 shadow-sm px-3 py-2" value="<?=$data['location']?>">
                        </div>
                    </div>
                </div>

                <!-- Unggah Poster -->
                <div class="mt-6">
                <h2 class="text-2xl font-semibold mb-4">Unggah Poster</h2>
                <label for="poster" class="block text-sm font-medium text-gray-700 mb-2">Poster Kepanitiaan</label>

                <label for="poster"
                    class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-orange-300 rounded-xl cursor-pointer bg-white hover:bg-orange-50 transition">
                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                    <!-- Image-style upload icon -->
                    <svg class="w-10 h-10 mb-3 text-orange-400" fill="none" stroke="currentColor" stroke-width="1.5"
                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round"
                        d="M4 16l4-4a1 1 0 011.414 0l2.086 2.086a1 1 0 001.414 0L20 8M4 6h16a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V8a2 2 0 012-2z" />
                    </svg>
                    <p class="mb-1 text-sm text-gray-500">Klik untuk mengunggah poster</p>
                    <p class="text-xs text-gray-400">Format: JPG, PNG (maks 5MB)</p>
                    </div>
                    <input id="poster" name="posterEdit" type="file" accept=".jpg, .jpeg, .png"
                    value="<?=$data['poster_url']?>" class="hidden" />
                </label>
                </div>


                <!-- Show current poster -->
                <?php if (!empty($data['poster_url'])): ?>
                    <p class="mb-2">Poster saat ini:</p>
                    <img src="<?= $data['poster_url'] ?>" alt="Poster saat ini" class="font-semibold mb-4 max-w-xs">
                <?php endif; ?>

                <!-- Tombol -->
                <div class="flex flex-wrap justify-center gap-4">
                    <button type="button" onclick="history.back()" class="bg-white text-orange-600 font-semibold px-8 py-4 rounded hover:bg-gray-100 outline outline-3 outline-orange-300">Kembali</button>
                    <button name="submit" type="submit" class="bg-orange-500 text-white font-semibold px-6 py-2 rounded hover:bg-orange-600">Publikasikan</button>
                    <a href="deleteEvent.php?deleteid=<?=$data_to_be_updated;?>"
                    onclick="return confirm('Are you sure you want to delete this event?');"
                    class="bg-red-500 text-white font-semibold px-8 py-4 rounded hover:bg-red-600 outline outline-3 outline-red-500">
                    Delete
                    </a>
                </div>
                
            </form>

        </div>
    </section>


    <!-- FOOTER -->
    <?php include "layout/footer.html" ?>
</body>
</html>