<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit;
}

$user = $_SESSION['data'];
$groups = $_SESSION['groups'] ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard - Voting System</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
   
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(270deg, #c7127f, #7873f5, #fbcf33, #ff4e50, #a770ef);
      background-size: 1000% 1000%;
      animation: gradientBG 30s ease infinite;
      min-height: 100vh;
      margin: 0;
    }

    @keyframes gradientBG {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .navbar {
      background-color: rgba(255, 255, 255, 0.9);
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .navbar .navbar-brand {
      color: #4b0082 !important;
      font-weight: bold;
    }

    .btn-back, .btn-logout {
      border-radius: 30px;
      min-width: 100px;
      font-weight: 600;
      transition: 0.3s ease;
    }

    .btn-back {
      background-color: #4b0082;
      color: #fff;
      border: none;
    }
    .btn-back:hover {
      background-color: #35006a;
    }

    .btn-logout {
      background-color: #ff4e50;
      color: #fff;
      border: none;
    }
    .btn-logout:hover {
      background-color: #d63b3f;
    }

    .container {
      margin-top: 50px;
    }

    .card {
      background-color: rgba(255,255,255,0.95);
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      border-radius: 15px;
    }

    .profile-card {
      padding: 30px;
      text-align: center;
    }

    .profile-card h2 {
      color: #4b0082;
      font-weight: 700;
    }

    .group-list .list-group-item {
      border: none;                                  
      border-radius: 12px;
      margin-bottom: 10px;
      background: #fefefe;
      box-shadow: 0 4px 10px rgba(0,0,0,0.08);
      padding: 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .group-list .badge {
      background-color: #4b0082;
      color: #fff;
      font-size: 0.9rem;
      padding: 8px 16px;
      border-radius: 20px;
    }

    .vote-btn {
      background-color: #28a745;
      border: none;
      color: white;
      padding: 8px 14px;
      border-radius: 30px;
      font-weight: 600;
      transition: 0.3s;
    }

    .vote-btn:hover {
      background-color: #218838;
    }

    .voted {
      background-color: #6c757d;
      cursor: not-allowed;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#">Voting System</a>
    <div>
      <button class="btn btn-back me-2" onclick="window.history.back()">← Back</button>
      <form class="d-inline" method="POST" action="logout.php">
        <button class="btn btn-logout" type="submit">Logout</button>
      </form>
    </div>
  </div>
</nav>

<!-- Main Content -->
<div class="container">
  <div class="row g-4">
    
    <!-- User Profile -->
    <div class="col-md-4">
      <div class="card profile-card">
        <h2><?php echo htmlspecialchars($user['username']); ?></h2>
        <p><strong>Role:</strong> <?php echo htmlspecialchars($user['standard']); ?></p>
        <p><strong>Status:</strong> <?php echo ($user['status'] == 1) ? '✅ Voted' : '❌ Not Voted'; ?></p>
        <p><strong>User ID:</strong> <?php echo $user['id']; ?></p>
      </div>
    </div>

    <!-- Group List -->
    <div class="col-md-8">
      <div class="card p-4 group-list">
        <h4 class="mb-4 text-center text-primary fw-bold">Available Groups</h4>
        <ul class="list-group">
          <?php if (!empty($groups)) : ?>
            <?php foreach ($groups as $group): ?>
              <li class="list-group-item">
                <span>
                  <strong><?php echo htmlspecialchars($group['username']); ?></strong>
                </span>
                <div class="d-flex align-items-center gap-2">
                  <span class="badge"><?php echo $group['votes']; ?> Votes</span>
                  <?php if ($user['status'] == 0): ?>
                    <form method="POST" action="voteing.php">
                      <input type="hidden" name="group_id" value="<?php echo $group['id']; ?>">
                      <button type="submit" class="vote-btn">Vote</button>
                    </form>
                  <?php else: ?>
                    <button class="vote-btn voted" disabled>Voted</button>
                  <?php endif; ?>
                </div>
              </li>
            <?php endforeach; ?>
          <?php else: ?>
            <li class="list-group-item text-center">No groups available.</li>
          <?php endif; ?>
        </ul>
      </div>
    </div>

  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
