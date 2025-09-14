<?php
// Enable error reporting for debugging (remove in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include('conf/config.php'); // adjust path if needed

$token = $_GET['token'] ?? '';
$statusInfo = null;

if (!empty($token)) {
    $stmt = $mysqli->prepare("
        SELECT surname, first_name, training_institution, program_name, status, created_at 
        FROM attachment_applications 
        WHERE tracking_token = ?
        LIMIT 1
    ");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();
    $statusInfo = $result->fetch_assoc();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Status - JOOTRH Hospital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
    body {
        background: linear-gradient(to bottom right, #e9f2ff, #f8f9fa);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 20px;
    }
    .fade-in {
        animation: fadeIn 1.5s ease-in-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .header-title {
        font-family: 'Georgia', serif;
        font-size: 2.2rem;
        font-weight: bold;
        color: #0d6efd;
        text-align: center;
        margin-bottom: 5px;
    }

    /* Motto shimmer */
    .motto-wrapper {
        display: inline-block;
        margin-bottom: 25px;
    }
    .motto {
        font-style: italic;
        font-size: 1rem;
        text-align: center;
        font-weight: 500;
        background: linear-gradient(90deg, #555, #0d6efd, #555);
        background-size: 200% auto;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: shine 3s linear infinite;
    }
    @keyframes shine {
        0% { background-position: 200% center; }
        100% { background-position: -200% center; }
    }

    /* Star container */
    .stars {
        position: relative;
        width: 100%;
        height: 35px;
        margin: 8px 0;
        pointer-events: none;
    }

    /* Each star */
    .star {
        position: absolute;
        width: 14px;
        height: 14px;
        background: gold;
        border-radius: 50%;
        box-shadow: 0 0 10px gold;
        animation: bounceTwinkle 1.2s infinite ease-in-out;
    }

    /* Bouncing & twinkling effect */
    @keyframes bounceTwinkle {
        0%, 100% {
            transform: scale(1) translateY(0);
            opacity: 0.8;
        }
        25% {
            transform: scale(1.2) translateY(-3px);
            opacity: 1;
        }
        50% {
            transform: scale(0.9) translateY(2px);
            opacity: 0.9;
        }
        75% {
            transform: scale(1.1) translateY(-2px);
            opacity: 1;
        }
    }
    </style>
</head>
<body>

<!-- Hospital Name, Stars & Motto -->
<div class="fade-in text-center">
    <div class="header-title">JOOTRH Hospital</div>

    <!-- 3 Stars -->
    <div class="stars">
        <div class="star" style="left: 40%; animation-delay: 0s;"></div>
        <div class="star" style="left: 50%; animation-delay: 0.3s;"></div>
        <div class="star" style="left: 60%; animation-delay: 0.6s;"></div>
    </div>

    <!-- Motto -->
    <div class="motto-wrapper">
        <div class="motto">Excellent Clinical Outcomes</div>
    </div>
</div>

<?php if ($statusInfo): ?>
    <div class="status-card mt-3 fade-in" style="max-width:550px;width:100%;background:#fff;border-radius:15px;overflow:hidden;box-shadow:0 8px 20px rgba(0,0,0,0.08);">
        <div class="card-header bg-primary text-white text-center">
            <i class="bi bi-info-circle"></i> Application Status
        </div>
        <div class="card-body" style="padding-left:25px;padding-right:25px;">
            <div class="status-item d-flex align-items-center mb-2">
                <i class="bi bi-person-fill text-primary me-2"></i> 
                <strong>Name:</strong>&nbsp; <?= htmlspecialchars($statusInfo['first_name'] . ' ' . $statusInfo['surname']) ?>
            </div>
            <div class="status-item d-flex align-items-center mb-2">
                <i class="bi bi-building text-primary me-2"></i> 
                <strong>Training Institution:</strong>&nbsp; <?= htmlspecialchars($statusInfo['training_institution']) ?>
            </div>
            <div class="status-item d-flex align-items-center mb-2">
                <i class="bi bi-journal-text text-primary me-2"></i> 
                <strong>Program Name:</strong>&nbsp; <?= htmlspecialchars($statusInfo['program_name']) ?>
            </div>
            <div class="status-item d-flex align-items-center mb-2">
                <i class="bi bi-calendar-event text-primary me-2"></i> 
                <strong>Submitted on:</strong>&nbsp; <?= htmlspecialchars(date("F j, Y, g:i a", strtotime($statusInfo['created_at']))) ?>
            </div>
            <div class="status-item d-flex align-items-center">
                <i class="bi bi-flag-fill text-primary me-2"></i> 
                <strong>Status:</strong>&nbsp; 
                <?php
                    $status = strtolower(trim($statusInfo['status']));
                    $badgeClass = match ($status) {
                        'approved' => 'bg-success',
                        'pending'  => 'bg-warning text-dark',
                        'rejected' => 'bg-danger',
                        default    => 'bg-secondary'
                    };
                ?>
                <span class="badge <?= $badgeClass ?>"><?= ucfirst($statusInfo['status']) ?></span>
            </div>
        </div>
    </div>
    <script>
        Swal.fire({
            icon: 'info',
            title: 'Status Retrieved',
            text: 'Application status loaded successfully.',
            confirmButtonColor: '#3085d6'
        });
    </script>
<?php else: ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Invalid Link',
            text: 'The tracking link you used is invalid or expired.',
            confirmButtonColor: '#3085d6'
        }).then(() => {
            window.location.href = '/';
        });
    </script>
<?php endif; ?>

</body>
</html>
