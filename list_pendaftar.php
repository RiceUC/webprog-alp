<?php
    require_once("backend/controller.php");
    session_start();

    $event_id = $_GET['event_id'];

    if(!isset($_SESSION['user_id'])) {
        header ("location: masuk.php");
    }

    $event = getEventWithID($event_id);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UC Collab | List Pendaftar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <!-- Navigation Bar -->
    <?php include "layout/navAdmin.php"?>

    <!-- Section : List Pendaftar -->
    <section class="bg-[#FFFEF8] py-10">
        <div class="w-3/4 md:max-w-4xl mx-auto bg-[#FFF3E9] p-8 rounded-lg shadow text-[#273F4F]">
            <h1 class="text-3xl font-bold mb-6">List Pendaftar <?=$event["event_name"];?></h1>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <?php
                    $result = readApplications($event_id);
                    foreach ($result as $barisdata) {
                ?>
                <!-- Registrant Card -->
                <div class="border-b border-gray-200 pb-4 mb-4 flex justify-between items-center">
                    <div>
                        <h3 class="text-xl font-semibold text-orange-600"><?=$barisdata["nama_lengkap"]?></h3>
                        <p class="text-gray-600"><?=$barisdata["pilihan_divisi_1"]?></p>
                    </div>
                    <a href="info_pendaftar.php?event_id=<?=$event_id?>&application_id=<?=$barisdata["event_application_id"]?>" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-1 rounded-full text-sm font-medium transition shadow hover:shadow-md">
                        Lihat Informasi
                    </a>
                </div>
                <?php
                    }
                ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include "layout/footer.html"?>
</body>
</html>