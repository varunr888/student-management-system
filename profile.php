<?php
session_start();
if (!isset($_SESSION['logged_in'])) { header("Location: login.php"); exit(); }
include 'db.php';
$id = $_GET['id'];
$student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE id=$id"));
$sems = mysqli_query($conn, "SELECT * FROM semester_marks WHERE student_id=$id ORDER BY semester");
$sem_data = [];
while ($s = mysqli_fetch_assoc($sems)) { $sem_data[] = $s; }
?>
<!DOCTYPE html>
<html>
<head>
  <title><?php echo $student['name']; ?> - Profile</title>
  <style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family:'Segoe UI',Arial,sans-serif; background:#f0f2f5; }
    .sidebar {
      width:240px; background:linear-gradient(180deg,#1a1a2e,#16213e);
      height:100vh; position:fixed; left:0; top:0; padding:24px 16px; color:white;
    }
    .brand { text-align:center; margin-bottom:30px; }
    .brand .icon { font-size:36px; }
    .brand h3 { font-size:15px; color:#4CAF50; margin-top:6px; }
    .brand p { font-size:11px; color:rgba(255,255,255,0.4); }
    .sidebar a { display:flex; align-items:center; gap:10px; padding:10px 14px; color:rgba(255,255,255,0.6); text-decoration:none; border-radius:8px; margin-bottom:4px; font-size:13px; }
    .sidebar a:hover { background:rgba(76,175,80,0.2); color:#4CAF50; }
    .logout { position:absolute; bottom:24px; left:16px; right:16px; }
    .logout a { background:rgba(244,67,54,0.15); color:#ff6b6b; justify-content:center; }
    .main { margin-left:240px; padding:24px; }
    .back-btn { display:inline-flex; align-items:center; gap:6px; color:#555; text-decoration:none; font-size:13px; margin-bottom:20px; }
    .back-btn:hover { color:#4CAF50; }

    /* Profile card */
    .profile-top { background:white; border-radius:16px; padding:30px; box-shadow:0 2px 10px rgba(0,0,0,0.06); display:flex; gap:30px; align-items:center; margin-bottom:20px; }
    .avatar-big {
      width:90px; height:90px; border-radius:50%;
      background:linear-gradient(135deg,#4CAF50,#45a049);
      color:white; display:flex; align-items:center; justify-content:center;
      font-size:36px; font-weight:700; flex-shrink:0;
    }
    .profile-info h2 { font-size:22px; color:#333; }
    .profile-info p { font-size:13px; color:#888; margin-top:4px; }
    .tags { display:flex; gap:8px; margin-top:12px; flex-wrap:wrap; }
    .tag { padding:4px 12px; border-radius:20px; font-size:12px; font-weight:600; }
    .tag-dept { background:#e8f5e9; color:#2e7d32; }
    .tag-place { background:#e3f2fd; color:#1565c0; }
    .tag-sports { background:#fff8e1; color:#e65100; }
    .tag-backlog { background:#ffebee; color:#c62828; }
    .tag-nobacklog { background:#e8f5e9; color:#2e7d32; }

    /* Stats row */
    .stats-row { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-bottom:20px; }
    .stat-card { background:white; border-radius:14px; padding:20px; box-shadow:0 2px 10px rgba(0,0,0,0.06); text-align:center; }
    .stat-card .val { font-size:28px; font-weight:700; color:#4CAF50; }
    .stat-card .lbl { font-size:12px; color:#888; margin-top:4px; }

    /* Semester chart */
    .sem-section { background:white; border-radius:14px; padding:24px; box-shadow:0 2px 10px rgba(0,0,0,0.06); margin-bottom:20px; }
    .sem-section h3 { font-size:16px; color:#333; margin-bottom:20px; }
    .sem-bars { display:flex; align-items:flex-end; gap:16px; height:150px; }
    .sem-bar-wrap { display:flex; flex-direction:column; align-items:center; gap:6px; flex:1; height:100%; justify-content:flex-end; }
    .sem-bar { width:100%; border-radius:6px 6px 0 0; background:linear-gradient(180deg,#4CAF50,#45a049); transition:height 0.5s; min-height:10px; }
    .sem-bar.low { background:linear-gradient(180deg,#f44336,#d32f2f); }
    .sem-bar.mid { background:linear-gradient(180deg,#FF9800,#F57C00); }
    .sem-label { font-size:11px; color:#888; }
    .sem-val { font-size:12px; font-weight:700; color:#333; }

    /* Info grid */
    .info-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
    .info-card { background:white; border-radius:14px; padding:20px; box-shadow:0 2px 10px rgba(0,0,0,0.06); }
    .info-card h3 { font-size:14px; color:#888; margin-bottom:14px; text-transform:uppercase; letter-spacing:0.5px; }
    .info-row { display:flex; justify-content:space-between; padding:8px 0; border-bottom:1px solid #f5f5f5; font-size:13px; }
    .info-row:last-child { border-bottom:none; }
    .info-row .key { color:#888; }
    .info-row .val { color:#333; font-weight:600; }
  </style>
</head>
<body>
<div class="sidebar">
  <div class="brand"><div class="icon">🎓</div><h3>EduManage</h3><p>Student Portal</p></div>
  <a href="index.php">📊 Dashboard</a>
  <a href="add.php">➕ Add Student</a>
  <div class="logout"><a href="logout.php">🚪 Logout</a></div>
</div>

<div class="main">
  <a href="index.php" class="back-btn">← Back to Dashboard</a>

  <!-- Profile top -->
  <div class="profile-top">
    <div class="avatar-big"><?php echo strtoupper(substr($student['name'],0,1)); ?></div>
    <div class="profile-info">
      <h2><?php echo $student['name']; ?></h2>
      <p>📧 <?php echo $student['email']; ?> &nbsp;|&nbsp; 📞 <?php echo $student['phone']; ?></p>
      <div class="tags">
        <span class="tag tag-dept">🏛️ <?php echo $student['department']; ?></span>
        <span class="tag tag-place">📍 <?php echo $student['place']; ?></span>
        <span class="tag tag-sports">🏅 <?php echo $student['sports']; ?></span>
        <?php if($student['backlogs'] > 0): ?>
        <span class="tag tag-backlog">⚠️ <?php echo $student['backlogs']; ?> Backlog(s)</span>
        <?php else: ?>
        <span class="tag tag-nobacklog">✅ No Backlogs</span>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Stats -->
  <div class="stats-row">
    <div class="stat-card">
      <div class="val"><?php echo $student['cgpa']; ?></div>
      <div class="lbl">CGPA</div>
    </div>
    <div class="stat-card">
      <div class="val" style="color:<?php echo $student['backlogs']>0?'#f44336':'#4CAF50'; ?>"><?php echo $student['backlogs']; ?></div>
      <div class="lbl">Backlogs</div>
    </div>
    <div class="stat-card">
      <div class="val" style="color:#2196F3;"><?php echo count($sem_data); ?></div>
      <div class="lbl">Semesters Done</div>
    </div>
  </div>

  <!-- Semester chart -->
  <?php if(count($sem_data) > 0): ?>
  <div class="sem-section">
    <h3>📊 Semester Performance (SGPA)</h3>
    <div class="sem-bars">
      <?php foreach($sem_data as $s):
        $pct = ($s['sgpa'] / 10) * 100;
        $barClass = $s['sgpa'] >= 8.5 ? '' : ($s['sgpa'] >= 7 ? 'mid' : 'low');
      ?>
      <div class="sem-bar-wrap">
        <div class="sem-val"><?php echo $s['sgpa']; ?></div>
        <div class="sem-bar <?php echo $barClass; ?>" style="height:<?php echo $pct; ?>%"></div>
        <div class="sem-label">Sem <?php echo $s['semester']; ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

  <!-- Info cards -->
  <div class="info-grid">
    <div class="info-card">
      <h3>Personal Info</h3>
      <div class="info-row"><span class="key">Full Name</span><span class="val"><?php echo $student['name']; ?></span></div>
      <div class="info-row"><span class="key">Email</span><span class="val"><?php echo $student['email']; ?></span></div>
      <div class="info-row"><span class="key">Phone</span><span class="val"><?php echo $student['phone']; ?></span></div>
      <div class="info-row"><span class="key">Place</span><span class="val">📍 <?php echo $student['place']; ?></span></div>
      <div class="info-row"><span class="key">Sports</span><span class="val">🏅 <?php echo $student['sports']; ?></span></div>
    </div>
    <div class="info-card">
      <h3>Academic Info</h3>
      <div class="info-row"><span class="key">Department</span><span class="val"><?php echo $student['department']; ?></span></div>
      <div class="info-row"><span class="key">CGPA</span><span class="val"><?php echo $student['cgpa']; ?></span></div>
      <div class="info-row"><span class="key">Backlogs</span><span class="val"><?php echo $student['backlogs']; ?></span></div>
      <div class="info-row"><span class="key">Mentor</span><span class="val">👨‍🏫 <?php echo $student['mentor']; ?></span></div>
      <div class="info-row"><span class="key">Joined</span><span class="val"><?php echo date('d M Y', strtotime($student['created_at'])); ?></span></div>
    </div>
  </div>
</div>
</body>
</html>
