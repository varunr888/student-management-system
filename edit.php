<?php
session_start();
if (!isset($_SESSION['logged_in'])) { header("Location: login.php"); exit(); }
include 'db.php';
$id = $_GET['id'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name=$_POST['name']; $email=$_POST['email']; $phone=$_POST['phone'];
    $dept=$_POST['department']; $place=$_POST['place']; $mentor=$_POST['mentor'];
    $cgpa=$_POST['cgpa']; $backlogs=$_POST['backlogs']; $sports=$_POST['sports'];
    mysqli_query($conn, "UPDATE students SET name='$name',email='$email',phone='$phone',department='$dept',place='$place',mentor='$mentor',cgpa='$cgpa',backlogs='$backlogs',sports='$sports' WHERE id=$id");
    mysqli_query($conn, "DELETE FROM semester_marks WHERE student_id=$id");
    for ($i=1;$i<=8;$i++) {
        $key="sgpa_$i";
        if (!empty($_POST[$key])) {
            $sgpa=$_POST[$key];
            mysqli_query($conn, "INSERT INTO semester_marks (student_id,semester,sgpa) VALUES ($id,$i,$sgpa)");
        }
    }
    header("Location: profile.php?id=$id"); exit();
}
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE id=$id"));
$sems_result = mysqli_query($conn, "SELECT * FROM semester_marks WHERE student_id=$id ORDER BY semester");
$sems = [];
while ($s = mysqli_fetch_assoc($sems_result)) { $sems[$s['semester']] = $s['sgpa']; }
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Student</title>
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
    input:focus, select:focus { border-color:#2196F3; }
    .sgpa-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:12px; }
    .btn-update { background:linear-gradient(135deg,#2196F3,#1976D2); color:white; padding:12px 28px; border:none; border-radius:10px; font-size:14px; font-weight:600; cursor:pointer; margin-top:20px; }
    .btn-cancel { color:#888; text-decoration:none; font-size:13px; margin-left:16px; }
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
  <h2>✏️ Edit Student</h2>
  <div class="form-card">
    <form method="POST">
      <div class="section-title">Personal Information</div>
      <div class="form-grid">
        <div class="form-group"><label>Full Name</label><input type="text" name="name" value="<?php echo $row['name']; ?>" required></div>
        <div class="form-group"><label>Email</label><input type="email" name="email" value="<?php echo $row['email']; ?>"></div>
        <div class="form-group"><label>Phone</label><input type="text" name="phone" value="<?php echo $row['phone']; ?>"></div>
        <div class="form-group"><label>Place / City</label><input type="text" name="place" value="<?php echo $row['place']; ?>"></div>
        <div class="form-group"><label>Sports</label><input type="text" name="sports" value="<?php echo $row['sports']; ?>"></div>
      </div>
      <div class="section-title">Academic Information</div>
      <div class="form-grid">
        <div class="form-group"><label>Department</label>
          <select name="department">
            <?php foreach(['CSE','IT','BCA','MCA','ECE','MECH','MBA'] as $d): ?>
            <option <?php echo $row['department']==$d?'selected':''; ?>><?php echo $d; ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group"><label>Mentor Name</label><input type="text" name="mentor" value="<?php echo $row['mentor']; ?>"></div>
        <div class="form-group"><label>CGPA</label><input type="number" name="cgpa" step="0.01" min="0" max="10" value="<?php echo $row['cgpa']; ?>"></div>
        <div class="form-group"><label>Backlogs</label><input type="number" name="backlogs" min="0" value="<?php echo $row['backlogs']; ?>"></div>
      </div>
      <div class="section-title">Semester SGPA</div>
      <div class="sgpa-grid">
        <?php for($i=1;$i<=8;$i++): ?>
        <div class="form-group"><label>Semester <?php echo $i; ?></label>
          <input type="number" name="sgpa_<?php echo $i; ?>" step="0.01" min="0" max="10" placeholder="SGPA" value="<?php echo isset($sems[$i])?$sems[$i]:''; ?>">
        </div>
        <?php endfor; ?>
      </div>
      <button type="submit" class="btn-update">💾 Update Student</button>
      <a href="profile.php?id=<?php echo $id; ?>" class="btn-cancel">Cancel</a>
    </form>
  </div>
</div>
</body>
</html>
