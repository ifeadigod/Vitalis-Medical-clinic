<?php

// error_reporting(E_ALL);
// ini_set('display_errors', 1);
// 

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once '../google/config.php';
require_once '../google/create_meeting.php';
require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';


$host = "localhost";
$user = "root";
$password = "";
$database = "clinic_db";
$port = 3307;

// Connect to MySQL
$conn = new mysqli($host, $user, $password, $database, $port);

// Check connection
if ($conn->connect_error) {
    http_response_code(500);
    die("Database connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {


    // Generate Appointment ID
    $year = date("Y");

    // Get the latest appointment
    $result = $conn->query("SELECT id FROM appointments ORDER BY id DESC LIMIT 1");

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $nextNumber = $row['id'] + 1;
    } else {
        $nextNumber = 1;
    }

    $appointmentID = "VMC-" . $year . "-" . str_pad($nextNumber, 4, "0", STR_PAD_LEFT);
        $name = $_POST["name"];
        $email = $_POST["email"];
        $phone = $_POST["phone"];
        $department = $_POST["department"];
        $doctor = $_POST["doctor"];
        $date = $_POST["date"];
        $appointmentType = $_POST["appointment_type"];
        $meetingPlatform = $_POST["meeting_platform"];
        $message = $_POST["message"];

        $googleEventId = null;
        $meetingLink = null;

        $stmt = $conn->prepare("INSERT INTO appointments ( appointment_id, name,email,phone,department,doctor,appointment_date,message,appointment_type,google_event_id,meeting_link) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param(
        "sssssssssss",
        $appointmentID,
        $name,
        $email,
        $phone,
        $department,
        $doctor,
        $date,
        $message,
        $appointmentType,
        $googleEventId,
        $meetingLink
    );

        if ($stmt->execute()) {

         if ($appointmentType === "Virtual" && $meetingPlatform === "Google Meet") {

            $meeting = createGoogleMeeting(
                "Virtual Appointment - $name",
                "Appointment ID: $appointmentID",
                date('c', strtotime($date . ' 10:00:00')),
                date('c', strtotime($date . ' 10:30:00'))
            );

            $googleEventId = $meeting['event_id'];
            $meetingLink = $meeting['meeting_link'];

            $update = $conn->prepare("
                UPDATE appointments
                SET google_event_id = ?, meeting_link = ?
                WHERE appointment_id = ?
            ");

            $update->bind_param(
                "sss",
                $googleEventId,
                $meetingLink,
                $appointmentID
            );

            $update->execute();
        }

        $meetingDetails = "";

    if ($appointmentType === "Virtual" && !empty($meetingLink)) {
        $meetingDetails = "
            <hr>
            <h3>Google Meet Details</h3>

            <p>Your virtual appointment will take place on Google Meet.</p>

            <p>
                <strong>Meeting Link:</strong><br>
                <a href='$meetingLink'>$meetingLink</a>
            </p>
        ";
    }


    // =========================
    // EMAIL TO THE CLINIC
    // =========================
    $clinicMail = new PHPMailer(true);

    try {

        $clinicMail->isSMTP();
        $clinicMail->Host = SMTP_HOST;
        $clinicMail->SMTPAuth = true;
        $clinicMail->Username = SMTP_USERNAME;
        $clinicMail->Password = SMTP_PASSWORD;
        $clinicMail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $clinicMail->Port = SMTP_PORT;

        $clinicMail->setFrom('ifeadigod69@gmail.com', 'Vitalis Medical Clinic');
        $clinicMail->addAddress('ifeadigod69@gmail.com');

        $clinicMail->isHTML(true);
        $clinicMail->Subject = "New Appointment - $appointmentID";

        $clinicMail->Body = "

        <p><strong>Appointment ID:</strong> $appointmentID</p>
        <p><strong>Name:</strong> $name</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Phone:</strong> $phone</p>
        <p><strong>Department:</strong> $department</p>
        <p><strong>Doctor:</strong> $doctor</p>
        <p><strong>Date:</strong> $date</p>
        <p><strong>Message:</strong><br>$message</p>

        $meetingDetails
        ";

        $clinicMail->send();

        // =========================
        // EMAIL TO THE PATIENT
        // =========================
        $patientMail = new PHPMailer(true);

        $patientMail->isSMTP();
        $patientMail->Host = SMTP_HOST;
        $patientMail->SMTPAuth = true;
        $patientMail->Username = SMTP_USERNAME;
        $patientMail->Password = SMTP_PASSWORD;
        $patientMail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $patientMail->Port = SMTP_PORT;

        $patientMail->setFrom('ifeadigod69@gmail.com', 'Vitalis Medical Clinic');
        $patientMail->addAddress($email);

        $patientMail->isHTML(true);
        $patientMail->Subject = "Appointment Confirmation";

        $patientMail->Body = "

        <p>Hello <strong>$name</strong>,</p>

        <p>Thank you for booking an appointment with <strong>Vitalis Medical Clinic</strong>.</p>

        <p>Your Appointment ID is:</p>

        <h1 style='color:blue;'>$appointmentID</h1>

        <p>Please present this Appointment ID when you arrive at the clinic.</p>

        <hr>

        <p><strong>Department:</strong> $department</p>
        <p><strong>Doctor:</strong> $doctor</p>
        <p><strong>Date:</strong> $date</p>

        $meetingDetails

        <br>

        <p>We look forward to seeing you.</p>

        <p><strong>Vitalis Medical Clinic</strong></p>
        ";

        $patientMail->send();

        echo "OK<br>";

    } catch (Exception $e) {
        echo "<pre>";
        echo "Message: " . $e->getMessage() . "\n";
        echo "File: " . $e->getFile() . "\n";
        echo "Line: " . $e->getLine() . "\n\n";
        echo $e->getTraceAsString();
        echo "</pre>";
        exit;
    }

} else {
    http_response_code(500);
    echo "Failed to save appointment.";
}}


$conn->close();

?>