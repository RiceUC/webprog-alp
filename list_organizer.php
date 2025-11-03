<?php
    require_once("backend/controller.php");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UC Collab | Daftar Penyelenggara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <!-- Navigation Bar -->
    <?php include "layout/nav.html"?>

    <!-- Section : List Pendaftar -->
    <section class="bg-[#FFFEF8] py-10">
        <div class="w-3/4 md:max-w-4xl mx-auto bg-[#FFF3E9] p-8 rounded-lg shadow text-[#273F4F]">
            <h1 class="text-3xl font-bold mb-6">Daftar Penyelenggara</h1>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <?php
                    $result = readAllOrganizers();
                    foreach ($result as $barisdata) {
                ?>
                <!-- Registrant Card -->
                <div class="border-b border-gray-200 pb-4 mb-4 flex justify-between items-center">
                    <div>
                        <h3 class="text-xl font-semibold text-orange-600"><?=$barisdata["name"]?></h3>
                        <p class="text-gray-600"><?=$barisdata["email"]?></p>
                    </div>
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