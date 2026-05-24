<?php
session_start();
if (!isset($_SESSION['logged_in'])) { header("Location: login.php"); exit(); }
include 'db.php';
$total = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM students"))[0];
$cse   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM students WHERE department='CSE'"))[0];
$it    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM students WHERE department='IT'"))[0];
$bca   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM students WHERE department='BCA'"))[0];

$dept_filter = isset($_GET['dept']) ? $_GET['dept'] : '';
$search      = isset($_GET['search']) ? $_GET['search'] : '';

$query = "SELECT * FROM students WHERE 1=1";
if ($dept_filter) $query .= " AND department='$dept_filter'";
if ($search)      $query .= " AND name LIKE '%$search%'";
$query .= " ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Student Management System</title>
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
    .sidebar a {
      display:flex; align-items:center; gap:10px;
      padding:10px 14px; color:rgba(255,255,255,0.6);
      text-decoration:none; border-radius:8px; margin-bottom:4px; font-size:13px;
    }
    .sidebar a:hover, .sidebar a.active { background:rgba(76,175,80,0.2); color:#4CAF50; }
    .dept-label { color:rgba(255,255,255,0.3); font-size:11px; padding:10px 14px 4px; text-transform:uppercase; letter-spacing:1px; }
    .logout { position:absolute; bottom:24px; left:16px; right:16px; }
    .logout a { background:rgba(244,67,54,0.15); color:#ff6b6b; justify-content:center; }
    .main { margin-left:240px; padding:24px; }
    .topbar { display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; }
    .topbar h2 { font-size:22px; color:#333; }
    .user-badge { background:white; padding:8px 18px; border-radius:50px; font-size:13px; color:#555; box-shadow:0 2px 8px rgba(0,0,0,0.08); }
    .cards { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:24px; }
    .card { background:white; border-radius:14px; padding:20px; box-shadow:0 2px 10px rgba(0,0,0,0.06); display:flex; align-items:center; gap:14px; cursor:pointer; transition:transform 0.2s; text-decoration:none; }
    .card:hover { transform:translateY(-3px); }
    .card .icon { width:48px; height:48px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:22px; }
    .card .info h3 { font-size:24px; color:#333; }
    .card .info p { font-size:12px; color:#888; margin-top:2px; }
    .c1 .icon{background:#e8f5e9;} .c2 .icon{background:#e3f2fd;} .c3 .icon{background:#fce4ec;} .c4 .icon{background:#fff8e1;}
    .toolbar { display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; }
    .search-box input {
      padding:10px 16px; border:2px solid #f0f0f0; border-radius:10px;
      font-size:14px; outline:none; width:220px;
    }
    .search-box input:focus { border-color:#4CAF50; }
    .btn-add { background:linear-gradient(135deg,#4CAF50,#45a049); color:white; padding:10px 18px; border-radius:10px; text-decoration:none; font-size:13px; font-weight:600; }
    .table-section { background:white; border-radius:14px; padding:20px; box-shadow:0 2px 10px rgba(0,0,0,0.06); }
    table { width:100%; border-collapse:collapse; }
    th { background:#f8f9fa; padding:10px 14px; text-align:left; font-size:12px; color:#888; font-weight:600; text-transform:uppercase; }
    td { padding:12px 14px; border-bottom:1px solid #f5f5f5; font-size:13px; color:#444; }
    tr:last-child td { border-bottom:none; }
    tr:hover td { background:#fafafa; }
    .avatar { width:34px; height:34px; border-radius:50%; color:white; display:inline-flex; align-items:center; justify-content:center; font-weight:700; font-size:13px; margin-right:8px; }
    .name-cell { display:flex; align-items:center; }
    .name-link { color:#333; text-decoration:none; font-weight:600; }
    .name-link:hover { color:#4CAF50; }
    .badge { padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; }
    .dept-cse{background:#e8f5e9;color:#2e7d32;} .dept-it{background:#e3f2fd;color:#1565c0;}
    .dept-bca{background:#fce4ec;color:#c62828;} .dept-mca{background:#fff8e1;color:#e65100;}
    .dept-ece{background:#f3e5f5;color:#6a1b9a;} .dept-mech{background:#e0f2f1;color:#00695c;}
    .cgpa-good{color:#2e7d32;font-weight:700;} .cgpa-avg{color:#e65100;font-weight:700;} .cgpa-low{color:#c62828;font-weight:700;}
    .backlog-badge { background:#ffebee; color:#c62828; padding:2px 8px; border-radius:10px; font-size:11px; }
    .btn-edit{color:#2196F3;text-decoration:none;font-size:12px;margin-right:8px;font-weight:600;}
    .btn-delete{color:#f44336;text-decoration:none;font-size:12px;font-weight:600;}
    .dept-filter { display:flex; gap:8px; margin-bottom:16px; flex-wrap:wrap; }
    .dept-btn { padding:6px 14px; border-radius:20px; font-size:12px; text-decoration:none; background:#f0f0f0; color:#555; transition:all 0.2s; }
    .dept-btn:hover, .dept-btn.active { background:#4CAF50; color:white; }
  </style>
</head>
<body>
<div class="sidebar">
  <div class="brand">
    <div class="icon">🎓</div>
    <h3>EduManage</h3>
    <p>Student Portal</p>
  </div>
  <a href="index.php" class="active">📊 Dashboard</a>
  <a href="add.php">➕ Add Student</a>
  <div class="dept-label">Departments</div>
  <a href="index.php?dept=CSE">💻 CSE</a>
  <a href="index.php?dept=IT">🖥️ IT</a>
  <a href="index.php?dept=BCA">📚 BCA</a>
  <a href="index.php?dept=MCA">🎯 MCA</a>
  <a href="index.php?dept=ECE">📡 ECE</a>
  <a href="index.php?dept=MECH">⚙️ MECH</a>
  <div class="logout"><a href="logout.php">🚪 Logout</a></div>
</div>

<div class="main">
  <div class="topbar">
    <h2><?php echo $dept_filter ? $dept_filter.' Department' : 'Dashboard'; ?></h2>
    <div class="user-badge">👤 <?php echo $_SESSION['username']; ?></div>
  </div>

  <div class="cards">
    <a href="index.php" class="card c1"><div class="icon">👨‍🎓</div><div class="info"><h3><?php echo $total; ?></h3><p>Total Students</p></div></a>
    <a href="index.php?dept=CSE" class="card c2"><div class="icon">💻</div><div class="info"><h3><?php echo $cse; ?></h3><p>CSE Students</p></div></a>
    <a href="index.php?dept=IT" class="card c3"><div class="icon">🖥️</div><div class="info"><h3><?php echo $it; ?></h3><p>IT Students</p></div></a>
    <a href="index.php?dept=BCA" class="card c4"><div class="icon">📚</div><div class="info"><h3><?php echo $bca; ?></h3><p>BCA Students</p></div></a>
  </div>

  <div class="table-section">
    <div class="toolbar">
      <form method="GET" class="search-box">
        <?php if($dept_filter) echo "<input type='hidden' name='dept' value='$dept_filter'>"; ?>
        <input type="text" name="search" placeholder="🔍 Search student..." value="<?php echo $search; ?>">
      </form>
      <a href="add.php" class="btn-add">+ Add Student</a>
    </div>

    <table>
      <tr>
        <th>Student</th><th>Department</th><th>CGPA</th>
        <th>Backlogs</th><th>Mentor</th><th>Place</th><th>Actions</th>
      </tr>
      <?php
      $colors = ['#4CAF50','#2196F3','#E91E63','#FF9800','#9C27B0','#00BCD4'];
      $i = 0;
      while ($row = mysqli_fetch_assoc($result)) {
        $initial = strtoupper(substr($row['name'], 0, 1));
        $color = $colors[$i % count($colors)];
        $dept = $row['department'];
        $deptClass = 'dept-'.strtolower($dept);
        $cgpa = $row['cgpa'];
        $cgpaClass = $cgpa >= 8.5 ? 'cgpa-good' : ($cgpa >= 7 ? 'cgpa-avg' : 'cgpa-low');
        $i++;
      ?>
      <tr>
        <td>
          <div class="name-cell">
            <div class="avatar" style="background:<?php echo $color; ?>"><?php echo $initial; ?></div>
            <div>
              <a class="name-link" href="profile.php?id=<?php echo $row['id']; ?>"><?php echo $row['name']; ?></a>
              <div style="font-size:11px;color:#aaa;"><?php echo $row['email']; ?></div>
            </div>
          </div>
        </td>
        <td><span class="badge <?php echo $deptClass; ?>"><?php echo $dept; ?></span></td>
        <td><span class="<?php echo $cgpaClass; ?>"><?php echo $cgpa; ?></span></td>
        <td><?php if($row['backlogs'] > 0) echo "<span class='backlog-badge'>⚠️ ".$row['backlogs']."</span>"; else echo "<span style='color:#4CAF50'>✅ 0</span>"; ?></td>
        <td><?php echo $row['mentor']; ?></td>
        <td>📍 <?php echo $row['place']; ?></td>
        <td>
          <a class="btn-edit" href="edit.php?id=<?php echo $row['id']; ?>">✏️ Edit</a>
          <a class="btn-delete" href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete?')">🗑️</a>
        </td>
      </tr>
      <?php $i++; } ?>
    </table>
  </div>
</div>
</body>
</html>
