<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../vendor/autoload.php';
// Load .env file
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();
function check_requirement_profile($candidate)
{
    $data = [
        'name',
        'email',
        'gender',
        'date_birth',
        'place_birth',
        'country',
        'city',
        'address',
        'phone',
        'file_certificate_diploma',
        'file_academic_transcript',
        'file_certificate_english',
        'file_cv',
        'phone_alternative',
        'high_school_name',
        'high_school_city',
        'high_school_graduated_year',
    ];

    foreach ($data as $d) {
        if (!isset($candidate[$d])) {
            return false;
        }
    }

    return true;
}

function sendEmail($to, $name, $subject, $body)
{
    try {
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host = $_ENV['SMTP_SERVER'];
        $mail->SMTPAuth = true;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = $_ENV['SMTP_PORT'];;
        $mail->Username = $_ENV['SMTP_USERNAME'];;
        $mail->Password = $_ENV['SMTP_PASSWORD'];;
        $mail->setFrom($_ENV['SMTP_SENDER_EMAIL'], $_ENV['SMTP_SENDER_NAME']);
        $mail->addReplyTo($_ENV['SMTP_SENDER_EMAIL'], $_ENV['SMTP_SENDER_NAME']);
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true,
            ],
        ];

        // Set subject and body
        $mail->Subject = $subject;
        $mail->msgHTML($body);

        // Add recipient
        $mail->addAddress($to, $name);

        // Send email
        $mail->send();

        // Clear all addresses and attachments for the next iteration
        $mail->clearAddresses();
        $mail->clearAttachments();

        return ['status' => 'success', 'message' => 'Message sent successfully'];
    } catch (Exception $e) {
        // Log the error or handle it appropriately
        $error_message = 'Mailer Error: ' . $e->getMessage();

        // Reset the connection to abort sending this message
        $mail->getSMTPInstance()->reset();

        // Clear all addresses and attachments for the next iteration
        $mail->clearAddresses();
        $mail->clearAttachments();

        return ['status' => 'error', 'message' => $error_message];
    }
}

// mail sender untuk lupa password
function sendEmailReset($to, $subject, $message)
{
    try {
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host = $_ENV['SMTP_SERVER'];
        $mail->SMTPAuth = true;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = $_ENV['SMTP_PORT'];;
        $mail->Username = $_ENV['SMTP_USERNAME'];;
        $mail->Password = $_ENV['SMTP_PASSWORD'];;
        $mail->setFrom($_ENV['SMTP_SENDER_EMAIL'], $_ENV['SMTP_SENDER_NAME']);
        $mail->addReplyTo($_ENV['SMTP_SENDER_EMAIL'], $_ENV['SMTP_SENDER_NAME']);
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true,
            ],
        ];

        // Set subject and body
        $mail->Subject = $subject;
        $mail->msgHTML($message);

        // Add recipient
        $mail->addAddress($to);

        // Send email
        $mail->send();

        // Clear all addresses and attachments for the next iteration
        $mail->clearAddresses();
        $mail->clearAttachments();

        return ['status' => 'success', 'message' => 'Message sent successfully'];
    } catch (Exception $e) {
        // Log the error or handle it appropriately
        $error_message = 'Mailer Error: ' . $e->getMessage();

        // Reset the connection to abort sending this message
        $mail->getSMTPInstance()->reset();

        // Clear all addresses and attachments for the next iteration
        $mail->clearAddresses();
        $mail->clearAttachments();

        return ['status' => 'error', 'message' => $error_message];
    }
}
function createInvoice($id_candidate, $id_periode, $amount, $data = [])
{
    require('database.php');

    // Start a transaction
    mysqli_begin_transaction($conn);

    // Sanitize id_candidate
    $id_candidate = mysqli_real_escape_string($conn, $id_candidate);

    // Get candidate details
    $candidate_query = "SELECT * FROM candidate WHERE id_candidate = '$id_candidate'";
    $candidate_result = mysqli_query($conn, $candidate_query);

    if (!$candidate_result || mysqli_num_rows($candidate_result) < 1) {
        mysqli_rollback($conn);  // Rollback in case of error
        return ['error' => 'Candidate not found'];
    }

    $candidate = mysqli_fetch_assoc($candidate_result);

    // Sanitize id_periode
    $id_periode = mysqli_real_escape_string($conn, $id_periode);

    // Get periode details
    $periode_query = "SELECT * FROM periode WHERE id_periode = '$id_periode'";
    $periode_result = mysqli_query($conn, $periode_query);

    if (!$periode_result || mysqli_num_rows($periode_result) < 1) {
        mysqli_rollback($conn);  // Rollback in case of error
        return ['error' => 'Periode not found'];
    }

    $periode = mysqli_fetch_assoc($periode_result);

    // Generate new invoice ID
    $id_invoice = generateInvoiceId();

    // Default values for the invoice
    $status = 'unpaid';
    $description = strip_tags(string: $periode['name']) . ' - ' . $candidate['name'] . ' (' . $candidate['email'] . ')';

    // If custom description exists in $data, use that
    if (isset($data['description'])) {
        $description = mysqli_real_escape_string($conn, $data['description']);
    }else{
        $description = $data['description'] . ' - ' . $description;
    }

    // Prepare and execute the query to insert the invoice
    $query = "INSERT INTO invoice (id_invoice, id_candidate, id_periode, amount, status, description) 
              VALUES ('$id_invoice', '$id_candidate', '$id_periode', '$amount', '$status', '$description')";
    $result = mysqli_query($conn, $query);

    // Check if the insertion was successful
    if (!$result) {
        mysqli_rollback($conn);  // Rollback in case of error
        return ['error' => 'Failed to create invoice: ' . mysqli_error($conn)];
    }

    // Commit the transaction
    mysqli_commit($conn);

    // Return the generated invoice ID
    return $id_invoice;
}

function generateInvoiceId($prefix = 'ADM')
{
    require('database.php');

    // Fetch the last invoice ID from the database
    $query = "SELECT id_invoice FROM invoice ORDER BY id_invoice DESC LIMIT 1";
    $result = mysqli_query($conn, $query);

    // Extract the last invoice ID, defaulting to 0 if no invoice exists
    $lastInvoiceId = mysqli_fetch_assoc($result)['id_invoice'] ?? null;

    // Extract the numeric part of the last invoice ID and increment it
    if ($lastInvoiceId) {
        preg_match('/(\d+)$/', $lastInvoiceId, $matches);
        $lastNumber = isset($matches[1]) ? (int) $matches[1] : 0;
    } else {
        $lastNumber = 0;
    }

    // Increment the last number for the new invoice ID
    $newNumber = $lastNumber + 1;

    // Generate the new invoice ID
    $invoiceId = $prefix . '-' . str_pad($newNumber, 5, '0', STR_PAD_LEFT);

    return $invoiceId;
}
