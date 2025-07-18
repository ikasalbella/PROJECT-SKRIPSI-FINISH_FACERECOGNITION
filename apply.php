<?php
ob_start();

require __DIR__ . '/../include/database.php';

if (!isset($_GET['periode'])) {
    header('Location: /');
    exit;
}

// get periode
$id_periode = mysqli_real_escape_string($conn, $_GET['periode']);
$periode = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM periode WHERE id_periode = '$id_periode' "));
if (!$periode) {
    $_SESSION['error'] = 'Period Not Found';
    // header('Location: /');
    header('Location: /');
    exit;
}
$title = $periode['name'];

// get fees
$fees = mysqli_query(mysql: $conn, query: "SELECT * FROM fee WHERE id_periode = $id_periode");

require __DIR__ . '/../include/header_public.php';
require __DIR__ . '/../include/function.php';
require __DIR__ . '/../include/xendit.php';




if (!$periode['is_active']) {
    $_SESSION['error'] = 'Period is not Active';
    // header('Location: /');
    // header('HTTP/1.0 404 Not Found');
    header('Location: /');
    exit;
}

$countries = array("Afghanistan", "Albania", "Algeria", "American Samoa", "Andorra", "Angola", "Anguilla", "Antarctica", "Antigua and Barbuda", "Argentina", "Armenia", "Aruba", "Australia", "Austria", "Azerbaijan", "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize", "Benin", "Bermuda", "Bhutan", "Bolivia", "Bosnia and Herzegowina", "Botswana", "Bouvet Island", "Brazil", "British Indian Ocean Territory", "Brunei Darussalam", "Bulgaria", "Burkina Faso", "Burundi", "Cambodia", "Cameroon", "Canada", "Cape Verde", "Cayman Islands", "Central African Republic", "Chad", "Chile", "China", "Christmas Island", "Cocos (Keeling) Islands", "Colombia", "Comoros", "Congo", "Congo, the Democratic Republic of the", "Cook Islands", "Costa Rica", "Cote d'Ivoire", "Croatia (Hrvatska)", "Cuba", "Cyprus", "Czech Republic", "Denmark", "Djibouti", "Dominica", "Dominican Republic", "East Timor", "Ecuador", "Egypt", "El Salvador", "Equatorial Guinea", "Eritrea", "Estonia", "Ethiopia", "Falkland Islands (Malvinas)", "Faroe Islands", "Fiji", "Finland", "France", "France Metropolitan", "French Guiana", "French Polynesia", "French Southern Territories", "Gabon", "Gambia", "Georgia", "Germany", "Ghana", "Gibraltar", "Greece", "Greenland", "Grenada", "Guadeloupe", "Guam", "Guatemala", "Guinea", "Guinea-Bissau", "Guyana", "Haiti", "Heard and Mc Donald Islands", "Holy See (Vatican City State)", "Honduras", "Hong Kong", "Hungary", "Iceland", "India", "Indonesia", "Iran (Islamic Republic of)", "Iraq", "Ireland", "Israel", "Italy", "Jamaica", "Japan", "Jordan", "Kazakhstan", "Kenya", "Kiribati", "Korea, Democratic People's Republic of", "Korea, Republic of", "Kuwait", "Kyrgyzstan", "Lao, People's Democratic Republic", "Latvia", "Lebanon", "Lesotho", "Liberia", "Libyan Arab Jamahiriya", "Liechtenstein", "Lithuania", "Luxembourg", "Macau", "Macedonia, The Former Yugoslav Republic of", "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta", "Marshall Islands", "Martinique", "Mauritania", "Mauritius", "Mayotte", "Mexico", "Micronesia, Federated States of", "Moldova, Republic of", "Monaco", "Mongolia", "Montserrat", "Morocco", "Mozambique", "Myanmar", "Namibia", "Nauru", "Nepal", "Netherlands", "Netherlands Antilles", "New Caledonia", "New Zealand", "Nicaragua", "Niger", "Nigeria", "Niue", "Norfolk Island", "Northern Mariana Islands", "Norway", "Oman", "Pakistan", "Palau", "Palestine", "Panama", "Papua New Guinea", "Paraguay", "Peru", "Philippines", "Pitcairn", "Poland", "Portugal", "Puerto Rico", "Qatar", "Reunion", "Romania", "Russian Federation", "Rwanda", "Saint Kitts and Nevis", "Saint Lucia", "Saint Vincent and the Grenadines", "Samoa", "San Marino", "Sao Tome and Principe", "Saudi Arabia", "Senegal", "Seychelles", "Sierra Leone", "Singapore", "Slovakia (Slovak Republic)", "Slovenia", "Solomon Islands", "Somalia", "South Africa", "South Georgia and the South Sandwich Islands", "Spain", "Sri Lanka", "St. Helena", "St. Pierre and Miquelon", "Sudan", "South Sudan", "Suriname", "Svalbard and Jan Mayen Islands", "Swaziland", "Sweden", "Switzerland", "Syrian Arab Republic", "Taiwan, Province of China", "Tajikistan", "Tanzania, United Republic of", "Thailand", "Togo", "Tokelau", "Tonga", "Trinidad and Tobago", "Tunisia", "Turkey", "Turkmenistan", "Turks and Caicos Islands", "Tuvalu", "Uganda", "Ukraine", "United Arab Emirates", "United Kingdom", "United States", "United States Minor Outlying Islands", "Uruguay", "Uzbekistan", "Vanuatu", "Venezuela", "Vietnam", "Virgin Islands (British)", "Virgin Islands (U.S.)", "Wallis and Futuna Islands", "Western Sahara", "Yemen", "Yugoslavia", "Zambia", "Zimbabwe");

// print_r($_SESSION['data']);

// google captcha
$public_key = "6LdgnxkpAAAAAHu7myT81bakVo48FGV4eCEiiu0s"; /* Your reCaptcha public key */
$private_key = "6LdgnxkpAAAAAGoWTABDlWn2EG2VmLg2FgqXM7V9"; /* Enter your reCaptcha private key */
$url = "https://www.google.com/recaptcha/api/siteverify"; /* Default end-point, please verify this before using it */

/* Check if the form has been submitted */
if (isset($_POST['submit_form'])) {
    /* The response given by the form being submitted */
    $response_key = $_POST['g-recaptcha-response'];
    /* Send the data to the API for a response */
    $response = file_get_contents($url . '?secret=' . $private_key . '&response=' . $response_key . '&remoteip=' . $_SERVER['REMOTE_ADDR']);
    /* json decode the response to an object */
    $response = json_decode($response);


    /* if success */
    if ($response->success == 1) {

        // prepare  data
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $date_birth = mysqli_real_escape_string($conn, $_POST['date_birth']);
        $country = mysqli_real_escape_string($conn, $_POST['country']);
        $study_program = mysqli_real_escape_string($conn, $_POST['study_program']);
        $gender = mysqli_real_escape_string($conn, $_POST['gender']);
        $phone = mysqli_real_escape_string($conn, $_POST['phone']);
        $password = substr(uniqid(), -4);

        // check data sudah ada
        $stmt = mysqli_prepare($conn, "SELECT * FROM candidate WHERE email = ? AND id_periode = ?");
        mysqli_stmt_bind_param($stmt, "ss", $email, $id_periode);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $candidate = mysqli_fetch_assoc($result);

        if ($candidate) {
            $_SESSION['error'] = 'You already register, please login';
            // header("Location: login.php");
            header('Location: login.php');
            exit;
        }

        // Insert data
        $sql = "INSERT INTO candidate (name, email, date_birth, country,gender, study_program,password,phone,id_periode) VALUES ('$name', '$email', '$date_birth', '$country', '$gender', '$study_program', '$password', '$phone', '$id_periode')";

        // Execute the query
        if (mysqli_query($conn, query: $sql)) {
            $candidate_id = mysqli_insert_id($conn);
            echo "Record inserted successfully";
        } else {
            $_SESSION['error'] = mysqli_error($conn);
            // header("Location: index.php");
            header('Location: login.php');
            exit;
        }

        // check if $candidate_id exist
        if ($candidate_id) {
            if (mysqli_num_rows($fees) > 0) {
                foreach ($fees as $fee) {
                    // create the invoice
                    $id_invoice = createInvoice($candidate_id, $id_periode, $fee['price'], ['description' => $fee['name']]);
                    // generateXenditInvoice($id_invoice);
                }
            }
        }
        // clear the candidate id
        $candidate_id = null;

        // Close the connection
        mysqli_close($conn);

        // email body
        $body = "    
            <!DOCTYPE html>
            <html lang='en'>
            <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Admission Nusa Putra</title>
            </head>
            <body style='font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 20px;'>


            <p>Dear $name,</p>

            <p>Thank you for applying our program! We're excited to have you on board. To complete your application, please login to admission webite and fill in the required information.</p>

            <p>Here are your account details:</p>
            <ul>
                <li><strong>Login:</strong> <a href='https://myadmission.nusaputra.ac.id/login.php'>https://myadmission.nusaputra.ac.id/login.php</a></li>
                <li><strong>Username:</strong> $email</li>
                <li><strong>Password:</strong> $password</li>
            </ul>

            <p>If you encounter any issues or have questions, please contact our support team at Whatsapp Number <a href='https://wa.me/+6285691670756'>+62 856-9167-0756</a></p>

            <p>Thank you for your participation in our program!</p>

            <p>Best regards,</p>
            <p>Admission Nusa Putra</p>

            </body>
            </html>
            ";

        // kirim email
        $status = sendEmail($email, $name, $periode['name'], $body);

        if ($status['status'] == 'error') {
            $_SESSION['error'] = $status['message'];
            header("Location: login.php");
            exit;
        }

        $_SESSION['sukses'] = 'Thank you for your application. Your account detail has been send to your Email.';

        // clear data
        $_SESSION['data'] = '';

        header(header: "Location: login.php");
        exit;
    } else {
        $_SESSION['error'] = "captcha Error";

        // prepare data form
        $data = $_POST;
        unset($data['g-recaptcha-response']);
        $_SESSION['data'] = $data;
        header('Location: apply.php?periode=' . $id_periode);
        exit;
    }
}


?>
<div class="container-fluid p-0">
    <div
        style="background-image: url('/assets/images/slider1.jpg');background-size: cover;background-position: center top 40%;; height:380px">

    </div>
</div>


<div class="container mt-5">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= $periode['name'] ?></li>
        </ol>
    </nav>


</div>

<?php if (!empty($_SESSION['sukses'])) { ?>
    <div class="alert alert-success container">
        <i class="fa fa-check"></i>
        <?php echo htmlspecialchars($_SESSION['sukses']); ?>
        <?php $_SESSION['sukses'] = ''; ?>
    </div>
    <br>
<?php } ?>
<?php if (!empty($_SESSION['error'])) { ?>
    <div class="alert alert-danger container">
        <i class="fa fa-times"></i>
        <?php echo htmlspecialchars($_SESSION['error']); ?>
        <?php $_SESSION['error'] = ''; ?>
    </div>
    <br>
<?php } ?>


<div class="container mt-2" id="apply">
    <div class="row">

        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-body">
                    <h1 class="mb-4"><?= $periode['name'] ?></h1>
                    <div class="mb-2">
                        <button type="button" class="btn btn-outline-danger font-weight-bold btn-sm">Start:
                            <?= $periode['date_start'] ?></button>
                        <button type="button" class="btn btn-outline-success font-weight-bold btn-sm">Deadline:
                            <?= $periode['date_end'] ?></button>
                        <?php if (mysqli_num_rows($fees) > 0): ?>
                            <?php foreach ($fees as $fee): ?>
                                <button type="button" class="btn btn-outline-info font-weight-bold btn-sm">
                                    <?= $fee['name'] ?>: <b>IDR <?= $fee['price'] ?></b>
                                </button>
                            <?php endforeach ?>
                        <?php endif ?>
                    </div>
                    <?= $periode['description'] ?>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h3>Tutorial Video: </h3>
                    <div style="position: relative; width: 100%; padding-bottom: 56.25%; height: 0; overflow: hidden;">
                        <iframe src="https://www.youtube.com/embed/2fZNPy4yFT4" allowfullscreen
                            style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0;">
                        </iframe>
                    </div>
                </div>
            </div>

        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="mb-4">Apply Form</h5>

                    <form action="" method="POST" id="myForm">
                        <div class="form-group">
                            <label for="name">
                                Full Name:<br>
                                <span class="small text-secondary">Must be in alphabet</span>
                            </label>
                            <input type="text" class="form-control" placeholder="Enter Full Name" name="name" id="name"
                                value="<?= $_SESSION['data']['name'] ?? '' ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="email">
                                Email address: <br>
                                <span class="small text-secondary">The email should be valid and never use in this
                                    admission before</span>
                            </label>
                            <input type="email" class="form-control" placeholder="Enter email" id="email" name="email"
                                value="<?= $_SESSION['data']['email'] ?? '' ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="phoneNumber">
                                Mobile Phone (Whatsapp): <br>
                                <span class="small text-secondary">Please enter a valid whatsapp number with your
                                    country code example (+62823829823), we will contact you to this number</span>
                            </label>
                            <input type="text" class="form-control" placeholder="Enter phone" name="phone"
                                value="<?= $_SESSION['data']['phone'] ?? '' ?>" id="phoneNumber"
                                oninput="validatePhoneNumber()" required>
                            <span class="small text-danger" id="error"></span>
                        </div>

                        <div class="form-group">
                            <label for="date">Date Birth: </label>
                            <input type="date" name="date_birth" class="form-control" placeholder="Date Birth"
                                value="<?= $_SESSION['data']['date_birth'] ?? '' ?>" id="date" required>
                        </div>

                        <div class="form-group">
                            <label for="gender">Gender:</label>
                            <select class="form-control" placeholder="Your Gender" name="gender" id="gender" required>
                                <option value="">--Gender--</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="country">Country:</label>
                            <select class="form-control" placeholder="Your Country" name="country" id="country"
                                required>
                                <option value="">--Country--</option>
                                <?php foreach ($countries as $country): ?>
                                    <option value="<?= $country ?>"><?= $country ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>


                        <div class="form-group">
                            <label for="program">
                                Study Program: <br>
                            </label>
                            <select class="form-control" placeholder="Study Program" id="program" name="study_program"
                                required>
                                <option value="">--Study Program--</option>
                                <?php if ($periode['is_postgraduate']): ?>
                                    <option value="Master of Informatic Engineering (Master Degree)">Master of Informatic
                                        Engineering (Master Degree)</option>
                                    <option value="Master of Management (Master Degree)">Master of Management (Master
                                        Degree)</option>
                                    <option value="Master of Pedagogy (Master Degree)">Master of Pedagogy (Master Degree)
                                    </option>
                                <?php else: ?>
                                    <option value="Accounting (Bachelor Degree)">Accounting (Bachelor Degree)</option>
                                    <option value="Law (Bachelor Degree)">Law (Bachelor Degree)</option>
                                    <option value="Management (Bachelor Degree)">Management (Bachelor Degree)</option>
                                    <option value="Civil Engineering (Bachelor Degree)">Civil Engineering (Bachelor Degree)
                                    </option>
                                    <option value="Electrical Engineering (Bachelor Degree)">Electrical Engineering
                                        (Bachelor Degree)</option>
                                    <option value="Elementary School Teacher (Bachelor Degree)">Elementary School Teacher
                                        (Bachelor Degree)</option>
                                    <option value="Informatics Engineering (Bachelor Degree)">Informatics Engineering
                                        (Bachelor Degree)</option>
                                    <option value="System Information (Bachelor Degree)">System Information (Bachelor
                                        Degree)</option>
                                    <option value="Mechanical Engineering (Bachelor Degree)">Mechanical Engineering
                                        (Bachelor Degree)</option>
                                    <option value="Visual Communication Design (Bachelor Degree)">Visual Communication
                                        Design (Bachelor Degree)</option>
                                <?php endif ?>
                            </select>
                        </div>


                        <div class="form-group form-check">
                            <label class="form-check-label">
                                <input class="form-check-input" type="checkbox" required> Accept all Term Conition
                            </label>
                        </div>

                        <div class="g-recaptcha my-4" data-sitekey="<?php print $public_key; ?>"
                            data-callback="enableSubmit"></div>

                        <!-- Button to Open the Modal -->
                        <button type="submit" class="btn btn-primary btn-lg" name="submit_form" id="submitBtn" disabled>
                            <i class="fa fa-edit"></i> SUBMIT APPLICATION
                        </button>
                        <hr class="mt-4">
                        <a href="/" class="btn btn-outline-danger btn-sm">
                            <i class="fa fa-arrow-left"></i> Back to home
                        </a>
                        <a href="/login.php" class="btn btn-outline-info btn-sm">
                            <i class="fa fa-sign-in"></i> Already Register? Login Here
                        </a>

                    </form>

                </div>
            </div>
        </div>

    </div>
</div>

<script src='https://www.google.com/recaptcha/api.js'></script>

<script>
    function enableSubmit() {
        document.getElementById('submitBtn').disabled = false;
    }

    function validatePhoneNumber() {
        var phoneNumberInput = document.getElementById('phoneNumber');
        var errorSpan = document.getElementById('error');
        var phoneNumber = phoneNumberInput.value;

        // Define a regular expression for a phone number with an optional "+" sign and various international formats
        var phoneRegex = /^\+(?:[0-9] ?){6,14}[0-9]$/;

        // Test the input against the regular expression
        if (phoneRegex.test(phoneNumber)) {
            // Valid phone number
            errorSpan.textContent = '';
            document.getElementById('submitBtn').disabled = false;
        } else {
            // Invalid phone number
            errorSpan.textContent = 'Invalid phone number';
            document.getElementById('submitBtn').disabled = true;
        }
    }
</script>

<?php
require __DIR__ . '/../include/footer_public.php';
ob_end_flush();
?>