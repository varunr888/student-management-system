<?php
session_start();
if (!isset($_SESSION['logged_in'])) { header("Location: login.php"); exit(); }
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];
    $dept     = $_POST['department'];
    $place    = $_POST['place'];
    $mentor   = $_POST['mentor'];
    $cgpa     = $_POST['cgpa'];
    $backlogs = $_POST['backlogs'];
    $sports   = $_POST['sports'];
    mysqli_query($conn, "INSERT INTO students (name,email,phone,department,place,mentor,cgpa,backlogs,sports) VALUES ('$name','$email','$phone','$dept','$place','$mentor','$cgpa','$backlogs','$sports')");
    $sid = mysqli_insert_id($conn);
    for ($i = 1; $i <= 8; $i++) {
        $key = "sgpa_$i";
        if (!empty($_POST[$key])) {
            $sgpa = $_POST[$key];
            mysqli_query($conn, "INSERT INTO semester_marks (student_id,semester,sgpa) VALUES ($sid,$i,$sgpa)");
        }
    }
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Student</title>
  <style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family:'Segoe UI',Arial,sans-serif; background:#f0f2f5; }
    .sidebar { width:240px; background:linear-gradient(180deg,#1a1a2e,#16213e); height:100vh; position:fixed; left:0; top:0; padding:24px 16px; color:white; }
    .brand { text-align:center; margin-bottom:30px; }
    .brand .icon { font-size:36px; }
    .brand h3 { font-size:15px; color:#4CAF50; margin-top:6px; }
    .brand p { font-size:11px; color:rgba(255,255,255,0.4); }
    .sidebar a { display:flex; align-items:center; gap:10px; padding:10px 14px; color:rgba(255,255,255,0.6); text-decoration:none; border-radius:8px; margin-bottom:4px; font-size:13px; }
    .sidebar a:hover { background:rgba(76,175,80,0.2); color:#4CAF50; }
    .logout { position:absolute; bottom:24px; left:16px; right:16px; }
    .logout a { background:rgba(244,67,54,0.15); color:#ff6b6b; justify-content:center; }
    .main { margin-left:240px; padding:24px; }
    h2 { font-size:22px; color:#333; margin-bottom:20px; }
    .form-card { background:white; border-radius:14px; padding:28px; box-shadow:0 2px 10px rgba(0,0,0,0.06); }
    .section-title { font-size:13px; color:#888; font-weight:600; text-transform:uppercase; letter-spacing:0.5px; margin:20px 0 12px; border-bottom:2px solid #f0f0f0; padding-bottom:8px; }
    .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
    .form-group { margin-bottom:4px; }
    label { display:block; font-size:12px; color:#555; font-weight:600; margin-bottom:6px; }
    input, select { width:100%; padding:10px 14px; border:2px solid #f0f0f0; border-radius:8px; font-size:13px; color:#333; outline:none; transition:border 0.2s; }
    input:focus, select:focus { border-color:#4CAF50; }
    .sgpa-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:12px; }
    .btn-save { background:linear-gradient(135deg,#4CAF50,#45a049); color:white; padding:12px 28px; border:none; border-radius:10px; font-size:14px; font-weight:600; cursor:pointer; margin-top:20px; }
    .btn-cancel { color:#888; text-decoration:none; font-size:13px; margin-left:16px; }
  </style>
</head>
<body>
<div class="sidebar">
  <div class="brand"><div class="icon">🎓</div><h3>EduManage</h3><p>Student Portal</p></div>
  <a href="index.php">📊 Dashboard</a>
  <a href="add.php" style="background:rgba(76,175,80,0.2);color:#4CAF50;">➕ Add Student</a>
  <div class="logout"><a href="logout.php">🚪 Logout</a></div>
</div>
<div class="main">
  <h2>➕ Add New Student</h2>
  <div class="form-card">
    <form method="POST">
      <div class="section-title">Personal Information</div>
      <div class="form-grid">
        <div class="form-group"><label>Full Name</label><input type="text" name="name" placeholder="e.g. Rahul Kumar" required></div>
        <div class="form-group"><label>Email</label><input type="email" name="email" placeholder="e.g. rahul@gmail.com"></div>
        <div class="form-group"><label>Phone</label><input type="text" name="phone" placeholder="e.g. 9876543210"></div>
        <div class="form-group"><label>Place / City</label><input type="text" name="place" placeholder="e.g. Bangalore"></div>
        <div class="form-group"><label>Sports</label><input type="text" name="sports" placeholder="e.g. Cricket"></div>
      </div>

      <div class="section-title">Academic Information</div>
      <div class="form-grid">
        <div class="form-group"><label>Department</label>
          <select name="department">
            <option>CSE</option><option>IT</option><option>BCA</option>
            <option>MCA</option><option>ECE</option><option>MECH</option><option>MBA</option>
          </select>
        </div>
        <div class="form-group"><label>Mentor Name</label><input type="text" name="mentor" placeholder="e.g. Dr. Sharma"></div>
        <div class="form-group"><label>CGPA</label><input type="number" name="cgpa" step="0.01" min="0" max="10" placeholder="e.g. 8.50"></div>
        <div class="form-group"><label>Backlogs</label><input type="number" name="backlogs" min="0" value="0"></div>
      </div>

      <div class="section-title">Semester SGPA (fill completed semesters)</div>
      <div class="sgpa-grid">
        <?php for($i=1;$i<=8;$i++): ?>
        <div class="form-group"><label>Semester <?php echo $i; ?></label><input type="number" name="sgpa_<?php echo $i; ?>" step="0.01" min="0" max="10" placeholder="SGPA"></div>
        <?php endfor; ?>
      </div>

      <button type="submit" class="btn-save">💾 Save Student</button>
      <a href="index.php" class="btn-cancel">Cancel</a>
    </form>
  </div>
</div>
</body>
</html>
