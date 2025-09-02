<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Monoton&display=swap" rel="stylesheet">
<?php include 'contact.php'; ?>
<html>

<head>
  <title>Contact Us Form</title>
  <link rel="stylesheet" type="text/css" href="contact.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
  <a href="index.php"> <button class="btn"><i class="fa fa-home"></i> Home</button></a>
  <h1 style="font-family:'Monoton',cursive; font-size: 60px;text-shadow: 0px 5px 5px rgba(0, 0, 0, 0.4); margin-left: 560px;">CONTACT &nbsp; US</h1>
  <div class="form-container">
    <form name="frmContact" id="" frmContact"" method="post" action="" enctype="multipart/form-data" onsubmit="return validateContactForm()">

      <div class="input-row">
        <label style="padding-top: 20px;">Name</label> <span id="userName-info" class="info"></span><br /> <input type="text" class="input-field" name="userName" id="userName" />
      </div>
      <div class="input-row">
        <label>Email</label> <span id="userEmail-info" class="info"></span><br /> <input type="text" class="input-field" name="userEmail" id="userEmail" />
      </div>
      <div class="input-row">
        <label>Subject</label> <span id="subject-info" class="info"></span><br /> <input type="text" class="input-field" name="subject" id="subject" />
      </div>
      <div class="input-row">
        <label>Message</label> <span id="userMessage-info" class="info"></span><br />
        <textarea name="content" id="content" class="input-field" cols="60" rows="6"></textarea>
      </div>
      <div>
        <input type="submit" name="send" class="btn-submit" value="Send" />

        <div id="statusMessage">
          <?php
          if (!empty($message)) {
          ?>
            <p class='<?php echo $type; ?>Message'><?php echo $message; ?></p>
          <?php
          }
          ?>
        </div>
      </div>
    </form>
  </div>

  <script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>
  <script type="text/javascript">
    function validateContactForm() {
      var valid = true;

      $(".info").html("");
      $(".input-field").css('border', '#e0dfdf 1px solid');
      var userName = $("#userName").val();
      var userEmail = $("#userEmail").val();
      var subject = $("#subject").val();
      var content = $("#content").val();

      if (userName == "") {
        $("#userName-info").html("Required.");
        $("#userName").css('border', '#e66262 1px solid');
        valid = false;
      }
      if (userEmail == "") {
        $("#userEmail-info").html("Required.");
        $("#userEmail").css('border', '#e66262 1px solid');
        valid = false;
      }
      if (!userEmail.match(/^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/)) {
        $("#userEmail-info").html("Invalid Email Address.");
        $("#userEmail").css('border', '#e66262 1px solid');
        valid = false;
      }

      if (subject == "") {
        $("#subject-info").html("Required.");
        $("#subject").css('border', '#e66262 1px solid');
        valid = false;
      }
      if (content == "") {
        $("#userMessage-info").html("Required.");
        $("#content").css('border', '#e66262 1px solid');
        valid = false;
      }
      return valid;
    }
  </script>
</body>
<footer>
  <div>
    <strong>Copyright &copy; 2022 Brought To You By&nbsp;<a href="mailto:salmajn359@gmail.com">Salma Jahan</a></strong>
  </div>
</footer>

</html>