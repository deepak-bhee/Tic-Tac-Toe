<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .reg-form {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        .mb-3 {
            margin-bottom: 15px;
        }
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .btn-primary {
            background-color: #007bff;
            color: white;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }
    </style>
</head>
<body>
    <h2>User Registration</h2>
    <form class="reg-form" action="register.php" method="POST">
        <input required type="text" placeholder="Full Name" class="mb-3 form-control" name="fullname">
        <input required type="text" placeholder="User Name" class="mb-3 form-control" name="username">
        <input required type="email" placeholder="Email" class="mb-3 form-control" name="email">
        <input required type="tel" placeholder="Mobile" class="mb-3 form-control" name="mobile">
        <input required type="password" placeholder="Password" class="mb-3 form-control" name="password">
        <input type="submit" id="register" class="btn btn-primary" value="Register" name="apply">
    </form>
</body>
</html>