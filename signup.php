<?php
include "connect.php";
session_start();

function sanitizeInput($input)
{
    $input = trim($input);
    $input = stripslashes($input);
    $input = htmlspecialchars($input);
    return $input;
}

function verifyLogin($conn, $login_email, $login_password)
{
    $id = '';
    $hashed_password = '';
    $fname = '';
    $lname = '';
    $phone = '';
    $dob = '';
    $gender = '';
    $address = '';

    $login_email = sanitizeInput($login_email);

    $stmt = $conn->prepare("SELECT id, registration_password, registration_fname, registration_lname, registration_phone, registration_birth, registration_gender, registration_address FROM registration WHERE registration_email = ?");
    $stmt->bind_param("s", $login_email);
    $stmt->execute();
    $stmt->bind_result($id, $hashed_password, $fname, $lname, $phone, $dob, $gender, $address);
    $stmt->fetch();
    $stmt->close();

    if ($hashed_password && password_verify($login_password, $hashed_password)) {
        return ['id' => $id, 'email' => $login_email, 'fname' => $fname, 'lname' => $lname, 'phone' => $phone, 'dob' => $dob, 'gender' => ucfirst($gender), 'address' => $address];
    } else {
        return false;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    $fname = sanitizeInput($_POST['fname']);
    $lname = sanitizeInput($_POST['lname']);
    $dob = sanitizeInput($_POST['dob']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = sanitizeInput($_POST['password']);
    $phone = sanitizeInput($_POST['phone']);
    $gender = sanitizeInput($_POST['gender']);
    $address = sanitizeInput($_POST['address']);

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO registration (registration_fname, registration_lname, registration_email, registration_password, registration_phone, registration_birth, registration_gender, registration_address) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $fname, $lname, $email, $hashed_password, $phone, $dob, $gender, $address);

    if ($stmt->execute()) {
        echo "<script>alert('Registration Successful');</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login-submit'])) {
    $login_email = filter_var($_POST['login-email'], FILTER_SANITIZE_EMAIL);
    $login_password = sanitizeInput($_POST['login-password']);

    if($login_email == "admin@increment.admin.com" && $login_password == "admin123") {
        $user = ['id' => 0, 'email' => $login_email, 'fname' => "Administrator", 'lname' => "Account", 'phone' => "123456", 'dob' => "2000-01-01", 'gender' => "Male", 'address' => "Test address"];
        $_SESSION['user'] = $user;
        header("Location: admin_dashboard.php");
        exit();
    }
    else if (!empty($login_email) && !empty($login_password)) {
        $user = verifyLogin($conn, $login_email, $login_password);
        if ($user) {
            $_SESSION['user'] = $user;
            if (strpos($login_email, '@increment.com') !== false) {
                header("Location: emp_dashboard.php");
                exit();
            }
            header("Location: cus_dashboard.php");
            exit();
        } else {
            echo "<script>alert('Login failed. Please check your credentials.');</script>";
        }
    } else {
        echo "<script>alert('Please provide both email and password.');</script>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>

<head>
    <title>SignUp and Login</title>
    <link rel="stylesheet" href="style_signup.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
    <div class="container" id="container">
        <div class="form-container sign-in-container">
            <form action="" method="post">
                <h1 style="padding-bottom: 15px; color: #5E18EA">Login Now</h1>
                <input type="email" name="login-email" placeholder="Email" required>
                <input type="password" name="login-password" placeholder="Password" required>
                <button type="submit" name="login-submit" style="margin-top: 10px">Sign In</button>
                <h5>New here? <a class="ghost" id="signUp" style="color:#5E18EA;"><u>Sign Up</u></a></h5>
            </form>
        </div>
        <form method="post">
            <div class="form-container sign-up-container" style="background-color: white;">
                <input type="text" name="address" placeholder="Address" value="" required>
                <input type="password" name="password" placeholder="Password" value="" required>
                <input type="password" name="confirm_password" placeholder="Confirm Password" value="" required>
                <button type="submit" name="submit" style="margin-top:10px">Create Account</button>
                <h5>Already have an account! <a class="ghost" id="signIn" style="color:#5E18EA;"><u>Sign In</u></a>
                </h5>
            </div>

            <div class="overlay-container">
                <div class="overlay">
                    <div class="form-container sign-in-container overlay-left" style="width: 45%">
                        <h1 style="padding-top: 15px; color: #5E18EA">Create Account</h1>
                        <input type="text" name="fname" placeholder="First Name" value="" required>
                        <input type="text" name="lname" placeholder="Last Name" value="" required>
                        <input type="date" name="dob" placeholder="Date of Birth" value="" required>
                        <input type="email" name="email" placeholder="Email Address" value="" required>
                        <input type="text" name="phone" placeholder="Phone Number" value="" required>
                        <h5 style="margin-right: 160px; color: black">Gender: <select name="gender" required>
                                <option value="" disabled selected>Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                        </h5>
                        </select>
                    </div>
                    <div class="overlay-panel overlay-right">
                        <img src="./img/increment.jpg" height="400" width="450" />
                    </div>
                </div>
            </div>
        </form>
    </div>
    <script type="text/javascript">
        const signUpButton = document.getElementById('signUp');
        const signInButton = document.getElementById('signIn');
        const container = document.getElementById('container');

        signUpButton.addEventListener('click', () => {
            container.classList.add("right-panel-active");
        });
        signInButton.addEventListener('click', () => {
            container.classList.remove("right-panel-active");
        });
    </script>
</body>

</html>