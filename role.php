<!DOCTYPE html>
<html>
<head>
    <title>Select Role</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            height:100vh;
            background: linear-gradient(135deg,#667eea,#764ba2);
            display:flex;
            align-items:center;
            justify-content:center;
            font-family: 'Segoe UI';
        }

        .container-box {
            text-align:center;
            color:white;
        }

        .role-card {
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            border-radius:20px;
            padding:30px;
            transition:0.3s;
            color:white;
        }

        .role-card:hover {
            transform: translateY(-10px);
            box-shadow:0 15px 30px rgba(0,0,0,0.3);
        }

        .icon {
            font-size:50px;
            margin-bottom:15px;
        }
    </style>
</head>
<body>

<div class="container-box">
    <h1 class="mb-4">Choose Your Role</h1>

    <div class="row g-4">

        <div class="col-md-4">
            <a href="login.php?role=admin" class="text-decoration-none">
                <div class="role-card">
                    <div class="icon"><i class="fa fa-user-shield"></i></div>
                    <h4>Admin</h4>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="login.php?role=teacher" class="text-decoration-none">
                <div class="role-card">
                    <div class="icon"><i class="fa fa-chalkboard-teacher"></i></div>
                    <h4>Teacher</h4>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="login.php?role=student" class="text-decoration-none">
                <div class="role-card">
                    <div class="icon"><i class="fa fa-user-graduate"></i></div>
                    <h4>Student</h4>
                </div>
            </a>
        </div>

    </div>
</div>

</body>
</html>