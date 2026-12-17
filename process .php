<?php
$host = "sql200.infinityfree.com";
$dbname = "ifo_43720543_student";
$username = "ifo_43720543";
$password = "YOUR_INFINTYFREE_PASSWORD";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invalid request.");
}

$full_name = trim($_POST["full_name"] ?? "");
$reg_no = trim($_POST["reg_no"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$course = trim($_POST["course"] ?? "");
$event = trim($_POST["event"] ?? "");

if ($full_name === "" || $reg_no === "" || $email === "" || $phone === "" || $course === "" || $event === "") {
    exit("Error: All required fields must be completed.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Error: Please enter a valid email address.");
}

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

    $sql = "INSERT INTO registrations (full_name, reg_no, email, phone, course, event_name)
            VALUES (:full_name, :reg_no, :email, :phone, :course, :event_name)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":full_name" => $full_name,
        ":reg_no" => $reg_no,
        ":email" => $email,
        ":phone" => $phone,
        ":course" => $course,
        ":event_name" => $event
    ]);

    echo "<h2>Registration Successful</h2>";
    echo "<p>Thank you, " . htmlspecialchars($full_name) . ". Your registration has been stored successfully.</p>";
    echo "<p><a href='index.html'>Register another student</a></p>";

} catch (PDOException $e) {
    echo "<h2>Database Error</h2>";
    echo "<p>Unable to save the registration. Please check your database configuration.</p>";
}
?>
