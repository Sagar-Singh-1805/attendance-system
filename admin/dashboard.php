<?php
session_start();
include("../config/db.php");

/* ================= ADD STUDENT ================= */
if(isset($_POST['add_student'])){
    $name = $_POST['name'];
    $class = $_POST['class'];
    $email = $_POST['email'];

    mysqli_query($conn,"INSERT INTO students(name,class,email)
    VALUES('$name','$class','$email')");

    mysqli_query($conn,"INSERT INTO users(name,email,password,role)
    VALUES('$name','$email','123','student')");
}

/* ================= ADD TEACHER ================= */
if(isset($_POST['add_teacher'])){
    $name = $_POST['tname'];
    $email = $_POST['temail'];

    mysqli_query($conn,"INSERT INTO users(name,email,password,role)
    VALUES('$name','$email','123','teacher')");
}

/* ================= DELETE STUDENT ================= */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    $res = mysqli_fetch_assoc(mysqli_query($conn,"SELECT email FROM students WHERE id=$id"));
    $email = $res['email'];

    mysqli_query($conn,"DELETE FROM students WHERE id=$id");
    mysqli_query($conn,"DELETE FROM users WHERE email='$email'");
}

$students = mysqli_query($conn,"SELECT * FROM students");
$teachers = mysqli_query($conn,"SELECT * FROM users WHERE role='teacher'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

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
    <h4>Admin Panel</h4>

    <a href="#"><i class="fa fa-chart-line"></i> Dashboard</a>
    <a href="#"><i class="fa fa-users"></i> Students</a>
    <a href="#"><i class="fa fa-chalkboard-teacher"></i> Teachers</a>
    <a href="../logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
</div>

<!-- Main -->
<div class="col-md-10 p-4">

<!-- Top -->
<div class="topbar">
    <h3><i class="fa fa-user-shield"></i> Admin Dashboard</h3>
</div>

<!-- ADD STUDENT -->
<div class="card p-4 mb-4">
    <h5><i class="fa fa-user-plus"></i> Add Student</h5>

    <form method="POST" class="row g-2 mt-2">
        <div class="col-md-3">
            <input type="text" name="name" class="form-control" placeholder="Name" required>
        </div>

        <div class="col-md-3">
            <input type="text" name="class" class="form-control" placeholder="Class" required>
        </div>

        <div class="col-md-3">
            <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>

        <div class="col-md-3">
            <button name="add_student" class="btn btn-success w-100">
                <i class="fa fa-plus"></i> Add Student
            </button>
        </div>
    </form>
</div>

<!-- ADD TEACHER -->
<div class="card p-4 mb-4">
    <h5><i class="fa fa-chalkboard-teacher"></i> Add Teacher</h5>

    <form method="POST" class="row g-2 mt-2">
        <div class="col-md-5">
            <input type="text" name="tname" class="form-control" placeholder="Teacher Name" required>
        </div>

        <div class="col-md-5">
            <input type="email" name="temail" class="form-control" placeholder="Teacher Email" required>
        </div>

        <div class="col-md-2">
            <button name="add_teacher" class="btn btn-primary w-100">
                <i class="fa fa-plus"></i>
            </button>
        </div>
    </form>
</div>

<!-- STUDENTS LIST -->
<div class="card p-4 mb-4">
    <h5><i class="fa fa-users"></i> Students</h5>

    <table class="table table-hover mt-3">
        <tr>
            <th>Name</th>
            <th>Class</th>
            <th>Email</th>
            <th>Action</th>
        </tr>

        <?php while($row=mysqli_fetch_assoc($students)){ ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['class']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td>
                <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">
                    <i class="fa fa-trash"></i>
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

<!-- TEACHERS LIST -->
<div class="card p-4">
    <h5><i class="fa fa-chalkboard-teacher"></i> Teachers</h5>

    <table class="table mt-3">
        <tr>
            <th>Name</th>
            <th>Email</th>
        </tr>

        <?php while($row=mysqli_fetch_assoc($teachers)){ ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['email']; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

</div>
</div>
</div>

</body>
</html>