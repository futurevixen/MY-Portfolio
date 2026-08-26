<?php

// ================================
// DATABASE CONNECTION
// ================================

$host = "localhost";
$username = "root";
$password = "";
$database = "vtech";

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);


// Check connection
if ($conn->connect_error) {

    die("Database connection failed: " . $conn->connect_error);

}


// ================================
// CHECK FORM SUBMISSION
// ================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {


    // Get form data
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $service = trim($_POST["service"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");


    // ================================
    // VALIDATION
    // ================================

    if (
        empty($name) ||
        empty($email) ||
        empty($service) ||
        empty($subject) ||
        empty($message)
    ) {

        die("Please fill in all fields.");

    }


    // Check email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        die("Please enter a valid email address.");

    }


    // ================================
    // PREPARED STATEMENT
    // ================================

    $sql = "INSERT INTO contacts
            (name, email, service, subject, message)
            VALUES (?, ?, ?, ?, ?)";


    $stmt = $conn->prepare($sql);


    if (!$stmt) {

        die("Could not prepare the database query.");

    }


    // Bind the values
    $stmt->bind_param(
        "sssss",
        $name,
        $email,
        $service,
        $subject,
        $message
    );


    // ================================
    // SAVE MESSAGE
    // ================================

    if ($stmt->execute()) {

        echo "
        <!DOCTYPE html>

        <html lang='en'>

        <head>

            <meta charset='UTF-8'>

            <meta name='viewport'
                  content='width=device-width, initial-scale=1.0'>

            <title>Message Sent | V-Tech Solutions</title>

            <style>

                * {
                    box-sizing: border-box;
                }

                body {
                    margin: 0;

                    min-height: 100vh;

                    display: flex;

                    justify-content: center;

                    align-items: center;

                    padding: 20px;

                    font-family: Arial, sans-serif;

                    background: #03060c;

                    color: white;

                    text-align: center;
                }

                .box {
                    max-width: 550px;

                    padding: 45px 30px;

                    border-radius: 20px;

                    background: #07101d;

                    border:
                        1px solid
                        rgba(0, 140, 255, 0.3);

                    box-shadow:
                        0 20px 60px
                        rgba(0, 0, 0, 0.4);
                }

                .icon {
                    font-size: 55px;

                    margin-bottom: 20px;
                }

                h1 {
                    margin-bottom: 15px;
                }

                p {
                    color: #8d9bad;

                    line-height: 1.8;
                }

                a {
                    display: inline-block;

                    margin-top: 20px;

                    padding: 14px 25px;

                    border-radius: 8px;

                    background:
                        linear-gradient(
                            135deg,
                            #008cff,
                            #00d9ff
                        );

                    color: white;

                    text-decoration: none;

                    font-weight: bold;
                }

            </style>

        </head>


        <body>

            <div class='box'>

                <div class='icon'>
                    ✅
                </div>

                <h1>
                    Message Sent!
                </h1>

                <p>
                    Thank you for contacting
                    V-Tech Solutions.
                    Your message has been received
                    successfully.
                </p>

                <a href='index.html'>
                    Back to Website
                </a>

            </div>

        </body>

        </html>
        ";

    } else {

        echo "Something went wrong while sending your message.";

    }


    // Close statement
    $stmt->close();

}


// Close database connection
$conn->close();

?>