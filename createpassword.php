<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <link href="https://unpkg.com/ionicons@4.2.2/dist/css/ionicons.min.css" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Slider Form</title>
</head>

<body>
  <div class="container" id="container">
    <div class="form-container sign-up-container">
      <form action="controller/farmers.php" method="post">
        <h1>Create Password</h1>
        <span>Create Password</span>
        <input type="text" placeholder="Name" name="fname" required>
        <input type="email" placeholder="Email" name="femail" required>
        <input type="text" placeholder="Phone" name="fphone" required>
        <input type="text" placeholder="Address" name="faddress" required>
        <input type="password" placeholder="Password" name="fpassword"
          pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
          title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"
          required>
        <button type="submit" name="submit">Sign Up</button>
      </form>
    </div>

    <div class="form-container sign-in-container">
      <form  action="controller/repassword.php" method="post">
        <h1>Create Password</h1>
        <span>Create Password</span>
        <input type="password" placeholder="Enter Password" name="password"
          pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
          title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"
          required>


          <input type="password" placeholder="Repeat Password" name="cpassword"
          pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
          title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"
          required>
     
        <input type="hidden" name="role" value="farmer">
   
        <button type="submit" name="repass">Send</button>
      </form>
    </div>

    <div class="overlay-container">
      <div class="overlay">
  
        <div class="overlay-panel overlay-right">
          <h1>Hello, Friend</h1>
          <p>Enter the code we just send on your Email</p>
        
        </div>
      </div>
    </div>
  </div>

 

  <!-- JS Scripts -->
  <script src="main.js"></script>
  <script src="https://unpkg.com/ionicons@4.2.2/dist/ionicons.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Panel toggle script -->
  <script>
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
