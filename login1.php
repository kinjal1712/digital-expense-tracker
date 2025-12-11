<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
 <?php include("main.html"); ?> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <style>
.main-content {
  grid-template-columns: 1fr 1fr;
  align-items: center;
  gap: 5rem;
  padding: 5rem 5rem;
  background: linear-gradient(to right, #ffe0b2, #ffccbc);
}
.text-content { text-align: center; }
.text-content h2 { font-size: 2rem; margin-bottom: 1rem; }
.text-content p { font-size: 1.1rem; line-height: 1.6; max-width: 600px; }
#b1:hover { transform: scale(1.1); box-shadow: 0 8px 16px rgba(0,0,0,0.3); cursor: pointer; }
    </style>
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
</head>
<body>
 <section class="main-content">
  <div class="text-content">
    <h1 style="margin-top:2px;">Login Page</h1><br>
    <form method="post" id="loginForm"> 
        <label for="username" style="margin-right: 39%; font-weight: bolder;">
            <i class="fa-solid fa-user"></i> Username:
        </label>
        <input type="text" name="username" id="username" placeholder="Enter Your Username" class="form-control" style="width: 45%; margin-left: 27%; height: 45px;">
        <br><br>
        <label for="password" style="margin-right: 39%; font-weight: bolder;">
            <i class="fa-solid fa-lock"></i> Password:
        </label>
        <input type="password" name="password" id="password" placeholder="4 Digit Number Only" class="form-control" style="width: 45%; margin-left: 27%; height: 45px;">
        <br><br>
        <label for="cpassword" style="margin-right: 35%; font-weight: bolder;">
            <i class="fa-solid fa-key"></i> Confirm Password:
        </label>
        <input type="password" name="cpassword" id="cpassword" placeholder="Check Your Password Again" class="form-control" style="width: 45%; margin-left: 27%; height: 45px;">
        <br><br>
        <button type="submit" name="submit" id="b1" class="btn" style="background-color: #3e2723; color: wheat; width: 20%; height: 45px; font-weight: bolder;">
            <i class="fa-solid fa-right-to-bracket"></i> Login
        </button>
    </form>
 <br>
</section>
<?php include("main2.html"); ?>                              

<?php
  
if(isset($_POST['submit']))
{
  $uname = trim($_POST['username']);
  $password = trim($_POST['password']);
  $cpassword = trim($_POST['cpassword']);

  if($password !== $cpassword)
  {
    echo "<script>
             Swal.fire({
                icon: 'error',
                title: 'Password Mismatch',
                text: 'Passwords do not match! Try again.',
                confirmButtonColor: '#d33'
            }).then(() => {
                window.location.href = 'login1.php';
            });
          </script>";
  }
  else
  {
    // ✅ Store user in session
    $_SESSION['isLoggedIn'] = true;
    $_SESSION['user_name'] = $uname;

    echo "<script>
            Swal.fire({
              icon:'success',
              title: 'Login Successful',
              text: 'Welcome, $uname!',   
              confirmButtonColor: 'green'
            }).then(() => {
              window.location.href = 'record.php';
            });
        </script>";
  }
}
?>
<script>
// Frontend validation
document.getElementById("loginForm").addEventListener("submit", function(e) {
    let uname = document.getElementById("username").value.trim();
    let pass = document.getElementById("password").value.trim();
    let cpass = document.getElementById("cpassword").value.trim();

    if (!uname || !pass || !cpass) {
        e.preventDefault();
        Swal.fire({ icon: 'error', title: 'Empty Fields', text: 'All fields are required!' });
        return;
    }

    if (!/^\d{4}$/.test(pass) || !/^\d{4}$/.test(cpass)) {
        e.preventDefault();
        Swal.fire({ icon: 'error', title: 'Invalid Password', text: 'Password must be exactly 4 digits!' });
        return;
    }

    if (pass !== cpass) {
        e.preventDefault();
        Swal.fire({ icon: 'error', title: 'Password Mismatch', text: 'Passwords do not match!' });
        return;
    }
});
</script>
</body>
</html>
