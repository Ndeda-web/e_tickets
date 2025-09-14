<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
date_default_timezone_set('Africa/Nairobi');
session_start();
include('conf/config.php');

$token = $_GET['token'] ?? '';
if (!$token) {
    die("Invalid feedback link.");
}

$stmt = $mysqli->prepare("SELECT * FROM patient_feedback WHERE token = ? LIMIT 1");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();
$feedback = $result->fetch_assoc();

if (!$feedback) {
    die("Invalid or expired feedback link.");
}

$alreadySubmitted = false;
$success = "";
$imagePath = null;

if ($feedback['submitted_at']) {
    $alreadySubmitted = true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$alreadySubmitted) {
    $rating = (int) ($_POST['rating'] ?? 0);
    $comment = trim($_POST['comment'] ?? '');

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($ext, $allowed)) {
            $filename = uniqid() . "." . $ext;
            $imagePath = $uploadDir . $filename;
            move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);
        }
    }

    if ($rating >= 1 && $rating <= 5 && !empty($comment)) {
        $stmt = $mysqli->prepare("UPDATE patient_feedback SET rating = ?, comment = ?, submitted_at = NOW(), image_path = ? WHERE token = ?");
        $stmt->bind_param("isss", $rating, $comment, $imagePath, $token);
        $stmt->execute();
        $success = "Thank you for your feedback!";
        $alreadySubmitted = true; // to prevent reshowing form
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Patient Feedback - JOOTRH</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      background: #eef3f9;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .container {
      background: white;
      padding: 2rem 1.5rem;
      border-radius: 12px;
      box-shadow: 0 8px 30px rgba(0,0,0,0.05);
      max-width: 700px;
      width: 95%;
    }

    h3 {
      color: #145388;
      margin-bottom: 1rem;
    }

    label {
      display: block;
      margin-bottom: 0.4rem;
      font-weight: 600;
    }

    .star-rating {
      display: flex;
      gap: 0.5rem;
      margin-bottom: 1rem;
    }

    .star-rating i {
      font-size: 2.2rem;
      cursor: pointer;
      color: #ddd;
      transition: color 0.2s ease-in-out;
    }

    .star-rating i.active {
      color: #ffb400;
    }

    textarea.form-control {
      width: 100%;
      border: 1px solid #ccc;
      border-radius: 6px;
      padding: 0.75rem;
      font-size: 1rem;
      resize: vertical;
      min-height: 100px;
    }

    input[type="file"] {
      margin-top: 0.5rem;
      display: block;
    }

    .btn {
      background: #28a745;
      color: white;
      padding: 0.75rem 2rem;
      border: none;
      border-radius: 6px;
      font-size: 1rem;
      cursor: pointer;
      margin-top: 1rem;
    }

    .btn:hover {
      background: #218838;
    }

    .logo-header {
      text-align: center;
      margin-bottom: 1.5rem;
    }

    .logo-header img {
      height: 70px;
    }

    .thank-you-info {
      margin-top: 2rem;
      text-align: center;
    }

    .thank-you-info img {
      max-width: 100%;
      border-radius: 12px;
      margin-top: 1rem;
    }

    @media (max-width: 600px) {
      .container {
        padding: 1rem;
      }

      .star-rating i {
        font-size: 2rem;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <div class="logo-header">
    <img src="files/jootth_logo2.jpg" alt="JOOTRH Logo">
  </div>

  <?php if (!$success && !$alreadySubmitted): ?>
    <h3>Patient Feedback</h3>
    <p>We value your opinion. Kindly rate your experience at our clinic.</p>

    <form method="post" enctype="multipart/form-data" id="feedbackForm" onsubmit="return validateForm();">
      <label><strong>Rate your experience:</strong></label>
      <div class="star-rating" id="ratingStars">
        <?php for ($i = 1; $i <= 5; $i++): ?>
          <i class="fa fa-star" data-value="<?= $i ?>"></i>
        <?php endfor; ?>
      </div>
      <input type="hidden" name="rating" id="ratingInput" required>

      <label for="comment"><strong>Additional Comments:</strong></label>
      <textarea name="comment" class="form-control" rows="4" id="commentInput" placeholder="😊 Share your experience..." required></textarea>

      <label for="image"><strong>Upload Image (optional):</strong></label>
      <input type="file" name="image" id="image" accept="image/*">

      <button type="submit" class="btn">Submit Feedback</button>
    </form>
  <?php endif; ?>
</div>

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

  <?php if ($alreadySubmitted && !$success): ?>
    Swal.fire({
      icon: 'info',
      title: 'Feedback Already Submitted',
      text: 'Thank you, we have already received your feedback.',
      confirmButtonText: 'Okay'
    }).then(() => {
      document.querySelector('.container').innerHTML += `
        <div class="thank-you-info">
          <h3>🎯 Motto:</h3>
          <p><strong>Excellent Clinical Outcomes</strong></p>
          <h3>🔭 Vision:</h3>
          <p>A center of excellence in quality healthcare services.</p>
          <h3>🎓 Mission:</h3>
          <p>To provide accessible, responsible, quality specialized medical services, training and research.</p>
        </div>
      `;
    });
  <?php endif; ?>

  <?php if ($success): ?>
    Swal.fire({
      icon: 'success',
      title: 'Thank you!',
      text: 'Your feedback has been successfully submitted.',
      confirmButtonText: 'View Acknowledgment'
    }).then(() => {
      document.querySelector('.container').innerHTML += `
        <div class="thank-you-info">
          <h3>🎯 Motto:</h3>
          <p><strong>Excellent Clinical Outcomes</strong></p>
          <h3>🔭 Vision:</h3>
          <p>A center of excellence in quality healthcare services.</p>
          <h3>🎓 Mission:</h3>
          <p>To provide accessible, responsible, quality specialized medical services, training and research.</p>
        </div>
      `;
    });
  <?php endif; ?>
});

function validateForm() {
  const rating = document.getElementById('ratingInput').value;
  const comment = document.getElementById('commentInput').value.trim();
  if (!rating) {
    Swal.fire('Missing Rating', 'Please select a star rating.', 'warning');
    return false;
  }
  if (!comment) {
    Swal.fire('Missing Comment', 'Please enter your comment.', 'warning');
    return false;
  }
  return true;
}
</script>

</body>
</html>
