<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
date_default_timezone_set('Africa/Nairobi');
include('conf/config.php');

// Handle token from URL
$token = $_GET['token'] ?? '';
if (!$token) {
    die("Invalid feedback link.");
}

// Fetch from DB
$stmt = $mysqli->prepare("SELECT * FROM patient_feedback WHERE token = ? LIMIT 1");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();
$feedback = $result->fetch_assoc();

if (!$feedback) {
    die("Invalid or expired feedback link.");
}

if ($feedback['submitted_at']) {
    echo "<script>
        alert('Thank you, you already submitted your feedback.');
        window.location.href = '/';
    </script>";
    exit;
}

$success = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating = (int) ($_POST['rating'] ?? 0);
    $comment = $_POST['comment'] ?? '';

    if ($rating >= 1 && $rating <= 5) {
        $stmt = $mysqli->prepare("UPDATE patient_feedback SET rating = ?, comment = ?, submitted_at = NOW() WHERE token = ?");
        $stmt->bind_param("iss", $rating, $comment, $token);
        $stmt->execute();

        $success = "Thank you for your feedback!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Patient Feedback</title>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="assets/vendor/css/core.css">
  <link rel="stylesheet" href="assets/vendor/css/theme-default.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    body { font-family: Arial, sans-serif; margin: 2rem auto; max-width: 600px; padding: 2rem; background: #f4f8fc; border-radius: 8px; }
    .star-rating i { font-size: 2rem; cursor: pointer; color: #ccc; }
    .star-rating i.active { color: #fbc02d; }
  </style>
</head>
<body>

<h3 class="text-primary">Patient Feedback</h3>
<p>We’d appreciate your feedback about your clinic experience.</p>

<form method="post" id="feedbackForm">
  <div class="mb-3">
    <label>Rating</label><br>
    <div class="star-rating" id="ratingStars">
      <?php for ($i = 1; $i <= 5; $i++): ?>
        <i class="fa fa-star" data-value="<?= $i ?>"></i>
      <?php endfor; ?>
    </div>
    <input type="hidden" name="rating" id="ratingInput" required>
  </div>

  <div class="mb-3">
    <label for="comment">Comments</label>
    <textarea name="comment" class="form-control" rows="4" placeholder="Write something..."></textarea>
  </div>

  <button type="submit" class="btn btn-success mt-3">Submit Feedback</button>
</form>

<?php if ($success): ?>
<script>
  Swal.fire({
    icon: 'success',
    title: 'Thank You!',
    text: '<?php echo $success; ?>',
    timer: 3000,
    timerProgressBar: true,
    confirmButtonColor: '#3085d6'
  }).then(() => {
    window.location.href = '/';
  });
</script>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const stars = document.querySelectorAll('.star-rating i');
  const ratingInput = document.getElementById('ratingInput');

  stars.forEach(star => {
    star.addEventListener('click', () => {
      const val = star.getAttribute('data-value');
      ratingInput.value = val;
      stars.forEach(s => s.classList.remove('active'));
      for (let i = 0; i < val; i++) stars[i].classList.add('active');
    });
  });
});
</script>

</body>
</html>
