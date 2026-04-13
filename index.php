<!DOCTYPE html>
<html>
<head>
    <title>Loading...</title>

    <!-- 3 sec baad role page pe redirect -->
    <meta http-equiv="refresh" content="3;url=role.php">

    <style>
        body {
            margin:0;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background: linear-gradient(135deg,#667eea,#764ba2);
            color:white;
            font-family: Arial;
        }

        .spinner {
            border: 5px solid #fff;
            border-top: 5px solid transparent;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin:auto;
        }

        @keyframes spin {
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

<div>
    <div class="spinner"></div>
    <h2>Loading Attendance System...</h2>
</div>

</body>
</html>