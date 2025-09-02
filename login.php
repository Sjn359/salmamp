<?php include 'includes/session.php'; ?>
<?php
if (isset($_SESSION['user'])) {
  header('location: cart_view.php');
}
?>
<?php include 'includes/header.php'; ?>

<body class="hold-transition login-page">
  <div class="login-box">
    <?php
    if (isset($_SESSION['error'])) {
      echo "
          <div class='callout callout-danger text-center'>
            <p>" . $_SESSION['error'] . "</p> 
          </div>
        ";
      unset($_SESSION['error']);
    }
    if (isset($_SESSION['success'])) {
      echo "
          <div class='callout callout-success text-center'>
            <p>" . $_SESSION['success'] . "</p> 
          </div>
        ";
      unset($_SESSION['success']);
    }
    ?>
    <style>
      @media screen and (max-width: 650px) {
        .column {
          width: 100%;
          display: block;
        }

      }

      footer {
        margin-top: 150px;
        color: #310E10;
        height: 70px;
        background-color: hsl(0, 69%, 28%, 0.3);
        padding-top: 15px;
        text-align: center;
      }

      .btn {
        background-color: rgb(142, 8, 8);
        border: none;
        /* Remove borders */
        color: white;
        /* White text */
        padding: 12px 16px;
        /* Some padding */
        margin-right: 10vw;
        margin-bottom: 5vw;
        font-size: 16px;
        cursor: pointer;
      }

      .btn:hover {
        background-color: rgb(206, 159, 187);
      }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <body style=" background-image: url('images/about.jpg');
    background-repeat: no-repeat;">
      <a href="index.php"> <button class="btn"><i class="fa fa-home"></i> Home</button></a>
      <div class="login-box-body">
        <p class="login-box-msg">Sign in to start your session</p>

        <form action="verify.php" method="POST">
          <div class="form-group has-feedback">
            <input type="email" class="form-control" name="email" placeholder="Email" required>
            <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
          </div>
          <div class="form-group has-feedback">
            <input type="password" class="form-control" name="password" placeholder="Password" required>
            <span class="glyphicon glyphicon-lock form-control-feedback"></span>
          </div>
          <div class="row">
            <div class="col-xs-4">
              <button type="submit" class="btn btn-primary btn-block btn-flat" name="login"><i class="fa fa-sign-in"></i> Sign In</button>
            </div>
          </div>
        </form>
        <br>
        <a href="password_forgot.php">I forgot my password</a><br>
        <a href="signup.php" class="text-center">Register a new membership</a><br>
        <a href="index.php"><i class="fa fa-home"></i> Home</a>
      </div>
  </div>
  <footer>
    <div>
      <strong>Copyright &copy; 2022 Brought To You By&nbsp;<a href="mailto:salmajn359@gmail.com">Salma Jahan</a></strong>
    </div>
  </footer>

  <?php include 'includes/scripts.php' ?>
</body>

</html>