<?php
$conn = new mysqli("localhost", "root", "", "test");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $rating = $_POST['rating'] ?? null;
    
    $feedback = $_POST['feedback'] ?? null;

    // Optional: Check if both fields are provided
    if ($rating !== null && $feedback !== null) {
        $conn->query("INSERT INTO testimonials (reviewstar, feedback, status) VALUES ('$rating', '$feedback', '1')");
        echo "<script>
        alert('Thank you for your feedback!');
        window.location.href = 'dommy.php'; // Redirect to dummy.php after alert
      </script>";
exit;
    } else {
        echo "Rating and feedback are required.";

    }
}
?>
