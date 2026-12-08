<?php
session_start();

if (!isset($_SESSION['submissions'])) {
    $_SESSION['submissions'] = [
        [
            'id' => 101,
            'student' => 'Ayesha Khan',
            'lab' => 'Lab 08 - Weather API Dashboard',
            'status' => 'Submitted',
            'score' => '9.5 / 10',
            'updated_at' => date('Y-m-d H:i')
        ],
        [
            'id' => 102,
            'student' => 'Bilal Ahmed',
            'lab' => 'Lab 07 - Student GPA Calculator',
            'status' => 'Reviewed',
            'score' => '9.0 / 10',
            'updated_at' => date('Y-m-d H:i')
        ]
    ];
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'add';

    if ($action === 'add') {
        $student = trim($_POST['student_name'] ?? '');
        $lab = trim($_POST['lab_title'] ?? '');
        $status = $_POST['status'] ?? 'Submitted';
        $score = trim($_POST['score'] ?? 'Pending');

        if ($student === '' || $lab === '') {
            $error = 'Please enter both Student Name and Lab Title.';
        } else {
            $_SESSION['submissions'][] = [
                'id' => rand(200, 999),
                'student' => htmlspecialchars($student, ENT_QUOTES, 'UTF-8'),
                'lab' => htmlspecialchars($lab, ENT_QUOTES, 'UTF-8'),
                'status' => htmlspecialchars($status, ENT_QUOTES, 'UTF-8'),
                'score' => htmlspecialchars($score !== '' ? $score : 'Pending', ENT_QUOTES, 'UTF-8'),
                'updated_at' => date('Y-m-d H:i')
            ];
            $message = 'Lab submission recorded successfully via PHP POST.';
        }
    } elseif ($action === 'clear') {
        $_SESSION['submissions'] = [];
        $message = 'All session submissions cleared.';
    }
}

$filterStatus = $_GET['status'] ?? 'All';
$submissions = $_SESSION['submissions'];

if ($filterStatus !== 'All') {
    $submissions = array_values(array_filter($submissions, function ($item) use ($filterStatus) {
        return strcasecmp($item['status'], $filterStatus) === 0;
    }));
}

$totalCount = count($_SESSION['submissions']);
$reviewedCount = count(array_filter($_SESSION['submissions'], fn($i) => $i['status'] === 'Reviewed'));
$submittedCount = $totalCount - $reviewedCount;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lab 9 | PHP Server-Side Lab Portal</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="app">
    <header class="header">
      <div class="header-top">
        <div>
          <h1>PHP Server-Side Lab Submission Portal</h1>
          <p>Dynamic PHP processing with <code>$_POST</code>, <code>$_GET</code>, <code>$_SESSION</code>, and server-side validation</p>
        </div>
        <span class="badge-php">PHP <?= htmlspecialchars(phpversion(), ENT_QUOTES, 'UTF-8') ?></span>
      </div>
    </header>

    <section class="stats-grid">
      <div class="stat-card">
        <span>Total Records</span>
        <strong><?= $totalCount ?></strong>
      </div>
      <div class="stat-card">
        <span>Submitted</span>
        <strong><?= $submittedCount ?></strong>
      </div>
      <div class="stat-card">
        <span>Reviewed</span>
        <strong><?= $reviewedCount ?></strong>
      </div>
    </section>

    <section class="panel">
      <h2>Log Lab Submission (POST Request)</h2>

      <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= $error ?></div>
      <?php endif; ?>

      <?php if ($message !== ''): ?>
        <div class="alert alert-success"><?= $message ?></div>
      <?php endif; ?>

      <form method="post" action="index.php" class="entry-form">
        <input type="hidden" name="action" value="add">

        <div class="field">
          <label for="student_name">Student Name</label>
          <input id="student_name" name="student_name" type="text" placeholder="e.g. Ahmed Ali">
        </div>

        <div class="field">
          <label for="lab_title">Lab Title</label>
          <input id="lab_title" name="lab_title" type="text" placeholder="e.g. Lab 09 - PHP Portal">
        </div>

        <div class="field">
          <label for="status">Status</label>
          <select id="status" name="status">
            <option value="Submitted">Submitted</option>
            <option value="Reviewed">Reviewed</option>
          </select>
        </div>

        <div class="field">
          <label for="score">Score / Note</label>
          <input id="score" name="score" type="text" placeholder="e.g. 9.5 / 10">
        </div>

        <button type="submit" class="btn btn-primary">+ Save Record</button>
      </form>
    </section>

    <section class="panel">
      <div class="toolbar">
        <h2>Submissions Log (GET Filter)</h2>

        <form method="get" action="index.php" class="filter-form">
          <label for="filterStatus" class="sr-only">Filter Status</label>
          <select id="filterStatus" name="status" onchange="this.form.submit()">
            <option value="All" <?= $filterStatus === 'All' ? 'selected' : '' ?>>All Statuses</option>
            <option value="Submitted" <?= $filterStatus === 'Submitted' ? 'selected' : '' ?>>Submitted</option>
            <option value="Reviewed" <?= $filterStatus === 'Reviewed' ? 'selected' : '' ?>>Reviewed</option>
          </select>
          <noscript><button type="submit" class="btn btn-secondary">Filter</button></noscript>
        </form>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Student</th>
              <th>Lab Module</th>
              <th>Status</th>
              <th>Score</th>
              <th>Timestamp</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($submissions)): ?>
              <tr>
                <td colspan="6" class="empty-row">No records match the selected filter.</td>
              </tr>
            <?php else: ?>
              <?php foreach ($submissions as $row): ?>
                <tr>
                  <td>#<?= $row['id'] ?></td>
                  <td><strong><?= $row['student'] ?></strong></td>
                  <td><?= $row['lab'] ?></td>
                  <td>
                    <span class="pill <?= $row['status'] === 'Reviewed' ? 'pill-green' : 'pill-blue' ?>">
                      <?= $row['status'] ?>
                    </span>
                  </td>
                  <td><?= $row['score'] ?></td>
                  <td class="muted"><?= $row['updated_at'] ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <form method="post" action="index.php" class="footer-actions">
        <input type="hidden" name="action" value="clear">
        <button type="submit" class="btn btn-danger">Reset Session Data</button>
      </form>
    </section>
  </div>
</body>
</html>
