<?php
$title = 'Reset Passowrd';
require __DIR__ . '/../include/header_public.php';
require __DIR__ . '/../include/function.php';
?>

<?php


// Proses and send mail lupa password
function resetPassword($email)
{
    $name = "";
    global $conn;

    $users = "SELECT * FROM candidate WHERE email = '$email'";

    // Menjalankan query
    $result = $conn->query($users);

    // Memeriksa apakah query berhasil dijalankan
    if ($result) {
        // Memeriksa apakah ada data yang ditemukan
        if ($result->num_rows > 0) {
            // Mendapatkan data pengguna
            while ($row = $result->fetch_assoc()) {
                $name = $row['name'];
            }
        } else {
            echo '<div class="card text-center">';
            echo '<div class="card-body  text-white bg-danger" >';
            echo "There are no users with email : $email";
            echo '</div>';
            echo ' </div>';
        }
    } else {
        echo "Error: " . $conn->error;
    }

    if ($name != "") {
        $defaultPassword =  substr(uniqid(), -4);
        
        $sql = "UPDATE candidate SET password = '$defaultPassword' WHERE email = '$email'";

        if ($conn->query($sql) === TRUE) {
            $subject = 'Reset Password - Admission Nusa Putra University';
            $message =  "<!DOCTYPE html>" .
                "<html lang='en'>" .
                "<head>" .
                "<meta charset='UTF-8'>" .
                "<meta name='viewport' content='width=device-width, initial-scale=1.0'>" .
                "<title>Scholarship Application Details</title>" .
                "</head>" .
                "<body style='font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 20px;'>" .
                "<p>Dear $name,</p>" .
                "<p>You have successfully reset your password to the default password, please log in and make sure the Email and Password you wrote are correct.</p>" .
                "<p>Here are your account details:</p>" .
                "<ul>" .
                "<li><strong>Login:</strong> <a href='https://myadmission.nusaputra.ac.id/login.php'>https://myadmission.nusaputra.ac.id/login.php</a></li>" .
                "<li><strong>Username:</strong> $email</li>" .
                "<li><strong>Password:</strong> $defaultPassword</li>" .
                "</ul>" .
                "<p>If you encounter any issues or have questions, please contact our support team at Whatsapp Number <a href='https://wa.me/+6285691670756'>+62 856-9167-0756</a></p>" .
                "<p>Thank you for your participation in our program!</p>" .
                "<p>Best regards,</p>" .
                "<p>Admission Nusa Putra</p>" .
                "</body>" .
                "</html>";

            if (sendEmailReset($email, $subject, $message)) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
}

// Proses formulir lupa password
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = filter_var($_POST["email"], FILTER_VALIDATE_EMAIL);
    if (!$email) {
        echo '<div class="card text-center">';
        echo '<div class="card-body bg-danger  text-white" >';
        echo 'Email not valid';
        echo '</div>';
        echo ' </div>';
    }

    $email = mysqli_real_escape_string($conn, $_POST["email"]);

    if (resetPassword($email)) {
        echo '<div class="card text-center">';
        echo '<div class="card-body bg-success  text-white">';
        echo 'A password reset email has been sent. Please check your email.';
        echo '</div>';
        echo ' </div>';
    } else {
        echo '<div class="card text-center">';
        echo '<div class="card-body bg-danger text-white">';
        echo 'Failed to send password reset email. Please try again.';
        echo '</div>';
        echo ' </div>';
    }
}
?>

<!-- UI formulir lupa password -->
<div class="row my-5">
    <div class="col-md-4 mx-auto">
        <div class="card">
            <div class="card-body">
                <form method="post" action="">
                    <p class="text-center"><img class="w3-padding" src="/assets/images/logo.png" style="max-height: 70px"></p>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input class="form-control" type="email" id="email" name="email" placeholder="Enter your email" required>
                    </div>
                    <div class="text-center">
                        <button class="btn btn-primary btn-lg" type="submit">Reset Password</button>
                    </div>
                </form>

                <hr class="mt-4">
                <a href="/" class="btn btn-outline-danger btn-sm">
                    <i class="fa fa-arrow-left"></i> Back to home
                </a>
                <a href="/login.php" class="btn btn-outline-info btn-sm">
                    <i class="fa fa-sign-in"></i> Already Register? Login Here
                </a>
            </div>
        </div>
    </div>
</div>