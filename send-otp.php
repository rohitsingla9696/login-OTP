
<?php

session_start();
header("Content-Type: application/json");

require "db.php";
require "vendor/autoload.php";

use PHPMailer\PHPMailer\PHPMailer;

$data = json_decode(file_get_contents("php://input"), true);
$email = trim($data["email"] ?? "");

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        "success" => false,
        "message" => "Enter a valid email address!"
    ]);
    exit;
}

// Check resend cooldown
$stmt = mysqli_prepare(
    $conn,
    "SELECT last_sent FROM otp_verifications WHERE email = ?"
);

mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$oldOTP = mysqli_fetch_assoc($result);

if ($oldOTP && time() - strtotime($oldOTP["last_sent"]) < 60) {
    echo json_encode([
        "success" => false,
        "message" => "Please wait 60 seconds before requesting OTP again."
    ]);
    exit;
}

// Generate OTP
$otp = (string) random_int(100000, 999999);
$hash = hash("sha256", $otp);
$expiry = date("Y-m-d H:i:s", time() + 300);
$sent = date("Y-m-d H:i:s");

$mail = new PHPMailer(true);

try {

    $mail->isSMTP();
    $mail->Host = "smtp.gmail.com";
    $mail->SMTPAuth = true;

    $mail->Username = "rohitsingla9696@gmail.com";
    $mail->Password = "qxczbnxdxvrbpbtl";

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom("rohitsingla@gmail.com", "My OTP Login");
    $mail->addAddress($email);

    $mail->isHTML(true);
    $mail->Subject = "Your Login OTP";

    $mail->Body = "
        <div style='font-family:Arial;padding:20px;'>
            <h2>Email Verification</h2>
            <p>Your OTP is:</p>
            <h1 style='color:#2563eb;'>$otp</h1>
            <p>This OTP is valid for 5 minutes.</p>
            <p>Please do not share it with anyone.</p>
        </div>
    ";

    // Save OTP in database
    $sql = "INSERT INTO otp_verifications
            (email, otp_hash, otp_expiry, otp_attempts, last_sent)
            VALUES (?, ?, ?, 0, ?)
            ON DUPLICATE KEY UPDATE
            otp_hash = VALUES(otp_hash),
            otp_expiry = VALUES(otp_expiry),
            otp_attempts = 0,
            last_sent = VALUES(last_sent)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $email,
        $hash,
        $expiry,
        $sent
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Database save failed");
    }

    $mail->send();

    $_SESSION["otp_email"] = $email;
    $_SESSION["otp_sent"] = true;

    echo json_encode([
        "success" => true,
        "message" => "OTP sent successfully to your email!"
    ]);

} catch (Exception $e) {

    error_log($e->getMessage());

    echo json_encode([
        "success" => false,
        "message" => "OTP sending failed. Please check email settings."
    ]);

}

?>
