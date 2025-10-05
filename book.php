<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fitness_booking";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$success = false;
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $class_id = $_POST['class_id'];
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    if ($name && $email && $class_id) {
        $stmt = $conn->prepare("INSERT INTO bookings (class_id, name, email) VALUES (?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("iss", $class_id, $name, $email);
            if ($stmt->execute()) {
                $success = true;
                // Redirect after 2 seconds
                header("refresh:2;url=classes.php");
            } else {
                $error = "Error booking class.";
            }
            $stmt->close();
        } else {
            $error = "Database error.";
        }
    } else {
        $error = "Please fill all fields.";
    }
} elseif (isset($_GET['class_id'])) {
    $class_id = $_GET['class_id'];
    $class_sql = "SELECT * FROM classes WHERE id = $class_id";
    $class_result = $conn->query($class_sql);
    if ($class_result->num_rows == 1) {
        $class = $class_result->fetch_assoc();
    } else {
        die("Class not found.");
    }
} else {
    die("Invalid request.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book a Class</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-brand">Fitness Booking</div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="classes.php">Classes</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="container">
        <?php if ($success): ?>
            <div class="success-message">🎉 Successfully booked! Redirecting...</div>
        <?php else: ?>
            <h2>Book a Class</h2>
            <div class="class-card">
                <h3><?= htmlspecialchars($class['name']) ?></h3>
                <p><?= htmlspecialchars($class['description']) ?></p>
                <p><strong>Date:</strong> <?= $class['date'] ?> | <strong>Time:</strong> <?= $class['time'] ?></p>

                <form action="book.php" method="post">
                    <input type="hidden" name="class_id" value="<?= $class['id'] ?>" />

                    <label for="name">Your Name:</label>
                    <input type="text" name="name" id="name" required />

                    <label for="email">Your Email:</label>
                    <input type="email" name="email" id="email" required />

                    <button type="submit">Book Class</button>
                </form>

                <?php if ($error): ?>
                    <p class="error-message"><?= $error ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        </div>
    </main>
</body>
</html>

<?php $conn->close(); ?>
