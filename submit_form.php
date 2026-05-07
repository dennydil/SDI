<?php
// if ($_SERVER["REQUEST_METHOD"] == "POST") {

//   $name = $_POST['full_name'];
//   $email = $_POST['email'];
//   $phone = $_POST['phone'];
//   $property = $_POST['property_type'];
//   $location = $_POST['location'];
//   $details = $_POST['details'];

//   $to = "info@yourdomain.com";

//   $subject = "New Property Valuation Request";

//   $message = "
//   Name: $name
//   Email: $email
//   Phone: $phone
//   Property Type: $property
//   Location: $location
//   Details: $details
//   ";

//   $headers = "From: info@yourdomain.com\r\n";
//   $headers .= "Reply-To: $email\r\n";

//   if (mail($to, $subject, $message, $headers)) {
//     header("Location: success.html");
//     exit();
//   } else {
//     header("Location: succession.html?status=error");
//     exit();
//   }
// }



if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $name = $_POST['full_name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $property = $_POST['property_type'];
  $location = $_POST['location'];
  $details = $_POST['details'];

  // DB CONNECTION
  $host = "localhost";
  $dbname = "sdi_db";
  $username = "root";
  $password = "";

  try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // INSERT QUERY
    $stmt = $pdo->prepare("
      INSERT INTO property_requests 
      (full_name, email, phone, property_type, location, details)
      VALUES 
      (:full_name, :email, :phone, :property_type, :location, :details)
    ");

    $stmt->execute([
      ':full_name' => $name,
      ':email' => $email,
      ':phone' => $phone,
      ':property_type' => $property,
      ':location' => $location,
      ':details' => $details
    ]);

    // EMAIL PART
  //   $to = "info@yourdomain.com";
  //   $subject = "New Property Valuation Request";

  //   $message = "
  //   Name: $name
  //   Email: $email
  //   Phone: $phone
  //   Property Type: $property
  //   Location: $location
  //   Details: $details
  //   ";

  //   $headers = "From: info@yourdomain.com\r\n";
  //   $headers .= "Reply-To: $email\r\n";

  //   mail($to, $subject, $message, $headers);

  //   header("Location: success.html");
  //   exit();

   $success = "Message sent successfully!";

   } catch (PDOException $e) {
     die("Database Error: " . $e->getMessage());
  }
}
?>