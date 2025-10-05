<?php
// classes.php
$conn = new mysqli('localhost', 'root', '', 'fitness_booking');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM classes ORDER BY date, time";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Available Fitness Classes</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
<header>
  <nav class="navbar">
    <div class="nav-brand">Fitness Booking</div>
    <ul class="nav-links">
      <li><a href="index.php">Home</a></li>
      <li><a href="classes.php" class="active">Classes</a></li>
      <li><a href="bookings.php">Bookings</a></li>
      <li><a href="contact.php">Contact</a></li>
    </ul>
  </nav>
</header>

<main>
  <h1 style="text-align:center; color:#4CAF50; margin-bottom:30px;">Available Fitness Classes</h1>

  <?php if ($result->num_rows > 0): ?>
    <div class="class-container">
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="class-card">
          <div>
            <h2><?php echo htmlspecialchars($row['name']); ?></h2>
            <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
            <p><strong>Date:</strong> <?php echo htmlspecialchars($row['date']); ?></p>
            <p><strong>Time:</strong> <?php echo htmlspecialchars($row['time']); ?></p>
            <p><strong>Capacity:</strong> <?php echo htmlspecialchars($row['capacity']); ?></p>
          </div>
          <a href="book.php?class_id=<?php echo $row['id']; ?>" class="book-button">Book Now</a>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <p style="text-align:center;">No fitness classes found.</p>
  <?php endif; ?>
</main>

<footer>
  <p>&copy; 2025 Fitness Booking. All rights reserved.</p>
</footer>
</body>
</html>

<?php
$conn->close();
?>
