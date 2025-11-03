<?php
// Penggunaan jQuery di:
// 1. Animasi pada halaman: ..., ..., ...,
// 2. Validasi password saat register as Organizer
// 3. Hamburger menu

$host = 'localhost';
$use = 'root';
$pwd = "";
$db = "uc-collab";

$conn = mysqli_connect($host, $use, $pwd, $db);

if($conn->connect_error) {
    echo "<script type='text/javascript'>alert('Connection Failed!');</script>";
    die("Connection failed: " . $conn->connect_error);
}

return $conn;

// function untuk buka connection
// untuk login sudah terlanjur di halaman php mereka masing-masing
function my_ConnectDB() {
    $host = 'localhost';
    $use = 'root';
    $pwd = "";
    $db = "uc-collab";

    $conn = mysqli_connect($host, $use, $pwd, $db);

    if($conn->connect_error) {
        echo "<script type='text/javascript'>alert('Connection Failed!');</script>";
        die("Connection failed: " . $conn->connect_error);
    }

    return $conn;
}

//  function untuk close connection
function my_closeDB($conn) {
    mysqli_close($conn);
}

// Organizer CRUD
// 1. Create Organizer account is handled in daftar.php

// 2. Read Organizer(s)
function getOrganizerWithID($organizer_id) {
    $data = array();

    if ($organizer_id>0) {
        $conn = my_connectDB();
        $sql_query = "SELECT * from `organizers` WHERE organizer_id=".$organizer_id;
        
        $result = mysqli_query($conn,$sql_query) or die(mysqli_error($conn));

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                // simpan data dari database ke dalam array
                $data["organizer_id"] = $row["organizer_id"];
                $data["name"] = $row["name"];
                $data["email"] = $row["email"];
                $data["password"] = $row["password"];
            }
        }

        my_closeDB($conn);
        return $data;
    }
}

function readAllOrganizers() {
    $allData = array();
    $conn = my_connectDB();

    if($conn != NULL) {
        $sql_query = "SELECT name, email FROM Organizers";
        $result = mysqli_query($conn,$sql_query) or die(mysqli_error($conn));

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $data["name"] = $row["name"];
                $data["email"] = $row["email"];

                array_push($allData, $data);
            }
        }
    }
    return $allData;
}

// 3. Update Organizer
function updateOrganizer($organizer_id, $name, $email, $password) {
    if ($organizer_id != "" && $name != "" && $email != "" && $password != "") {
        $conn = my_connectDB();
        
        $sql_query = "UPDATE `organizers`
                        SET `name` = '$name',
                            `email` = '$email',
                            `password` = '$password'
                        WHERE `organizer_id` = '$organizer_id'";
        $result = mysqli_query($conn, $sql_query) or die(mysqli_error($conn));
        my_closeDB($conn);
    }
}

// 4. Delete Organizer is handled in profile.php

// Event CRUD
// 1. Create Event is handled in createEvent.php

// 2. Read Event(s)
function getEventWithID($event_id) {
    $data = array();

    if ($event_id>0) {
        $conn = my_connectDB();
        $sql_query = "SELECT * from `events` WHERE event_id=".$event_id;
        
        $result = mysqli_query($conn,$sql_query) or die(mysqli_error($conn));

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                // simpan data dari database ke dalam array
                $data["event_id"] = $row["event_id"];
                $data["event_name"] = $row["event_name"];
                $data["description"] = $row["description"];
                $data["location"] = $row["location"];
                $data["application_deadline"] = $row["application_deadline"];
                $data["poster_url"] = $row["poster_url"];
                $data["organizer_id"] = $row["organizer_id"];
                $data["category_id"] = $row["category_id"];
            }
        }

        my_closeDB($conn);
        return $data;
    }
}

function readEvent($user_id) {
    $allData = array();
    $conn = my_ConnectDB();

    if($conn!=NULL) {
        $sql_query = "SELECT events.*, organizers.name AS organizer_name FROM events
                    JOIN organizers ON events.organizer_id = organizers.organizer_id
                    WHERE organizers.organizer_id = $user_id;"; 
        $result = mysqli_query($conn,$sql_query) or die(mysqli_error($conn));

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                // simpan data dari database ke dalam array
                $data["event_id"] = $row["event_id"];
                $data["event_name"] = $row["event_name"];
                $data["description"] = $row["description"];
                $data["location"] = $row["location"];
                $data["application_deadline"] = $row["application_deadline"];
                $data["poster_url"] = $row["poster_url"];
                $data["organizer_id"] = $row["organizer_id"];
                $data["organizer_name"] = $row["organizer_name"];
                
                array_push($allData, $data);
            }
        }
    }
    return $allData;
}

function readAllEvents() {
    $allData = array();
    $conn = my_ConnectDB();

    if($conn!=NULL) {
        $sql_query = "SELECT events.*, organizers.name AS organizer_name FROM events
                    JOIN organizers ON events.organizer_id = organizers.organizer_id;";
        $result = mysqli_query($conn,$sql_query) or die(mysqli_error($conn));

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                // reset after each iteration
                $data = [];
                
                // simpan data dari database ke dalam array
                $data["event_id"] = $row["event_id"];
                $data["event_name"] = $row["event_name"];
                $data["description"] = $row["description"];
                $data["location"] = $row["location"];
                $data["application_deadline"] = $row["application_deadline"];
                $data["poster_url"] = $row["poster_url"];
                $data["organizer_id"] = $row["organizer_id"];
                $data["organizer_name"] = $row["organizer_name"];
                
                array_push($allData, $data);
            }
        }
    }
    return $allData;
}

// 3. Update Event
function updateEvent($event_id, $event_name, $description, $location, $application_deadline, $poster_url,  $category_id) {
    if ($event_id != "" && $event_name != "" && $description != "" && $location != "" && $application_deadline != "" && $poster_url != "" && $category_id != "") {
        $conn = my_connectDB();
        
        $sql_query = "UPDATE `events`
                        SET `event_name` = '$event_name',
                            `description` = '$description',
                            `location` = '$location',
                            `application_deadline` = '$application_deadline',
                            `poster_url` = '$poster_url',
                            `category_id` = '$category_id' 
                        WHERE `event_id` = $event_id";
        $result = mysqli_query($conn, $sql_query) or die(mysqli_error($conn));
        my_closeDB($conn);
        return $result;
    }
}

// 4. Delete Event is handled in deleteEvent.php

// CRUD Applications (list pendaftar kepanitiaan)
// 1. Create Applications is handled in createApplication.php

// 2. Read Applications
function getApplicationWithID($event_application_id) {
    $data = array();

    if($event_application_id > 0) {
        $conn = my_connectDB();
        $sql_query = "SELECT event_applications.*, events.event_name 
                        FROM event_applications 
                        LEFT JOIN events ON event_applications.event_id = events.event_id
                        WHERE event_application_id=".$event_application_id;

        $result = mysqli_query($conn, $sql_query) or die(mysqli_error($conn));

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $data["event_application_id"] = $row["event_application_id"];
                $data["event_id"] = $row["event_id"];
                $data["event_name"] = $row["event_name"];
                $data["nama_lengkap"] = $row["nama_lengkap"];
                $data["nim"] = $row["nim"];
                $data["email"] = $row["email"];
                $data["kontak"] = $row["kontak"];
                $data["jurusan"] = $row["jurusan"];
                $data["angkatan"] = $row["angkatan"];
                $data["pilihan_divisi_1"] = $row["pilihan_divisi_1"];
                $data["pilihan_divisi_2"] = $row["pilihan_divisi_2"];
                $data["berkas_url"] = $row["berkas_url"];
            }
        }
        my_closeDB($conn);
        return $data;
    }
}

function readApplications($event_id) {
    $allData = array();
    $conn = my_ConnectDB();

    if (empty($event_id)) {
        die("Error: event_id is required.");
    }

    if ($conn != NULL) {
        $sql_query = "SELECT 
                        event_applications.*, 
                        events.event_name
                        -- sets event_applications as the main (base) table we're querying from
                        FROM event_applications
                        JOIN events ON event_applications.event_id = events.event_id
                        WHERE events.event_id = $event_id;";
        $result = mysqli_query($conn, $sql_query) or die(mysqli_error($conn));
    
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                // reset after each iteration
                $data = [];

                // simpan data dari database ke dalam array
                $data["event_application_id"] = $row["event_application_id"];
                $data["event_id"] = $row["event_id"];
                $data["event_name"] = $row["event_name"];
                $data["nama_lengkap"] = $row["nama_lengkap"];
                $data["nim"] = $row["nim"];
                $data["email"] = $row["email"];
                $data["kontak"] = $row["kontak"];
                $data["jurusan"] = $row["jurusan"];
                $data["angkatan"] = $row["angkatan"];
                $data["pilihan_divisi_1"] = $row["pilihan_divisi_1"];
                $data["pilihan_divisi_2"] = $row["pilihan_divisi_2"];
                $data["berkas_url"] = $row["berkas_url"];

                array_push($allData, $data);
            }
        }
        return $allData;
    }
}

// 3. Update Applications
function updateApplication($data_to_be_updated, $nama, $email, $nim, $kontak, $jurusan, $angkatan, $divisi1, $divisi2, $berkas_url) {
    if ($data_to_be_updated != "" && $nama != "" && $email != "" && $nim != "" && $kontak != "" && $jurusan != "" && $angkatan != "" && $divisi1 != "" && $divisi2 != "") {
        $conn = my_connectDB();

         // Debug: Check connection
        if (!$conn) {
            echo "<script>alert('Database connection failed!');</script>";
            return false;
        }

        $sql_query = "UPDATE `event_applications`
        SET `nama_lengkap` = '$nama', 
            `email` = '$email', 
            `nim` = '$nim', 
            `kontak` = '$kontak', 
            `jurusan` = '$jurusan', 
            `angkatan` = '$angkatan', 
            `pilihan_divisi_1` = '$divisi1', 
            `pilihan_divisi_2` = '$divisi2',
            `berkas_url` = '$berkas_url'
        WHERE `event_application_id` = '$data_to_be_updated';";

        // execute the query
        $result = mysqli_query($conn, $sql_query);

        mysqli_close($conn);
        return $result;
    } else {
        // Debug: Show validation failure
        echo "<script>alert('Validation failed - some required fields are empty');</script>";
        return false;
    }
}

// 4. Delete Applications is handled by deleteApplication.php
?>