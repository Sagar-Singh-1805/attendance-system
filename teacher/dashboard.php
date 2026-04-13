<?php
session_start();
include("../config/db.php");

// Fetch students
$students = mysqli_query($conn,"SELECT * FROM students");

// Submit attendance
if(isset($_POST['submit'])){
    $date = date("Y-m-d");

    foreach($_POST['attendance'] as $id => $status){
        mysqli_query($conn,"INSERT INTO attendance(student_id,date,status)
        VALUES('$id','$date','$status')");
    }

    echo "<script>alert('Attendance Saved');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Teacher Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body {
    background:#f5f7fb;
    font-family:'Segoe UI';
}

.sidebar {
    height:100vh;
    background:#343a40;
    color:white;
    padding:20px;
}

.sidebar h4 {
    text-align:center;
    margin-bottom:30px;
}

.sidebar a {
    display:block;
    color:white;
    padding:10px;
    text-decoration:none;
    border-radius:8px;
}

.sidebar a:hover {
    background:#495057;
}

.card {
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.topbar {
    background:white;
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
}
</style>

</head>

<body>

<div class="container-fluid">
<div class="row">

<!-- Sidebar -->
<div class="col-md-2 sidebar">
    <h4>Teacher Panel</h4>

    <a href="#"><i class="fa fa-chalkboard-teacher"></i> Dashboard</a>
    <a href="../logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
</div>

<!-- Main -->
<div class="col-md-10 p-4">

<div class="topbar">
    <h3><i class="fa fa-users"></i> Mark Attendance</h3>
</div>

<div class="card p-4">

<form method="POST">

<table class="table table-hover">
<tr>
    <th>Student Name</th>
    <th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($students)){ ?>
<tr>
    <td><?php echo $row['name']; ?></td>
    <td>
        <select name="attendance[<?php echo $row['id']; ?>]" class="form-select">
            <option value="Present">Present</option>
            <option value="Absent">Absent</option>
        </select>
    </td>
</tr>
<?php } ?>

</table>

<button name="submit" class="btn btn-primary">
    <i class="fa fa-save"></i> Submit Attendance
</button>

</form>

</div>

</div>
</div>
</div>

</body>
</html>