
<?php

session_start();
header("Content-Type: application/json");

require "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$email = trim($data["email"] ?? "");
$otp = trim($data["otp"] ?? "");

if (
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !preg_match('/^\d{6}$/', $otp)
) {
    echo json_encode([
        "success" => false,
        "message" => "Enter valid email and 6 digit OTP!"
    ]);
    exit;
}

if (
    !isset($_SESSION["otp_email"]) ||
    $_SESSION["otp_email"] !== $email
) {
    echo json_encode([
        "success" => false,
        "message" => "Please request OTP again!"
    ]);
    exit;
}

// Get OTP
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM otp_verifications WHERE email = ?"
);

mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$record = mysqli_fetch_assoc($result);

if (!$record) {
    echo json_encode([
        "success" => false,
        "message" => "OTP not found. Please request a new OTP!"
    ]);
    exit;
}

// Check attempts
if ($record["otp_attempts"] >= 5) {
    echo json_encode([
        "success" => false,
        "message" => "Too many wrong attempts. Request a new OTP!"
    ]);
    exit;
}

// Check expiry
if (strtotime($record["otp_expiry"]) < time()) {
    echo json_encode([
        "success" => false,
        "message" => "OTP expired. Please request a new OTP!"
    ]);
    exit;
}

// Verify OTP
$hash = hash("sha256", $otp);

if (!hash_equals($record["otp_hash"], $hash)) {

    $update = mysqli_prepare(
        $conn,
        "UPDATE otp_verifications
         SET otp_attempts = otp_attempts + 1
         WHERE email = ?"
    );

    mysqli_stmt_bind_param($update, "s", $email);
    mysqli_stmt_execute($update);

    echo json_encode([
        "success" => false,
        "message" => "Incorrect OTP!"
    ]);
    exit;
}

// Create new account OR update existing account
$sql = "INSERT INTO users (email, verified, last_login)
        VALUES (?, 1, NOW())
        ON DUPLICATE KEY UPDATE
        verified = 1,
        last_login = NOW()";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $email);

if (!mysqli_stmt_execute($stmt)) {
    echo json_encode([
        "success" => false,
        "message" => "Account could not be saved!"
    ]);
    exit;
}

// Delete used OTP
$delete = mysqli_prepare(
    $conn,
    "DELETE FROM otp_verifications WHERE email = ?"
);

mysqli_stmt_bind_param($delete, "s", $email);
mysqli_stmt_execute($delete);

// Login session
session_regenerate_id(true);

$_SESSION["logged_in"] = true;
$_SESSION["user_email"] = $email;

unset($_SESSION["otp_email"]);

echo json_encode([
    "success" => true,
    "message" => "Login successful!"
]);

?>
