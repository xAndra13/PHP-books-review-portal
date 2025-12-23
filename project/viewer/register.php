<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BookVerse | Register</title>

  <style>
    /** BEGIN TEMPLATE SECTION - EDIT CAREFULLY */
    body, html
    {
      /* This makes the header and the footer stick to top and bottom correctly */
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      /* This makes the space in between footer and header to be high enough to cover the entire page*/
      height: 100%;
    }

    main
    {
      flex: 1; /*Makes main to take up all the space left between footer and header */
    }
    /** END TEMPLATE SECTION */
    
    main
    {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;

      background-image: url("../images/books.jpeg");
      background-size: cover;       /* cover the entire main area */
      background-position: center;  /* center the image */
      background-repeat: no-repeat; /* don’t tile */
    }

    .container
    {
      background: linear-gradient(to bottom right, rgba(255,255,255,0.95), rgba(255, 246, 222, 0.95));
      height: 100%;
      width: 30%;
      border-radius: 20px;
      color: #473821;
      text-align: center;
      padding-top: 40px;
    }

    .register_data{
      margin: 30px;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"],
    input[type="date"]
    {
      width: 75%;
      height: 40px;
      padding: 5px;
      padding-left: 15px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 10px;
      font-size: 1rem;
    }

    input[type="submit"]
    {
      width: 200px;
      height: 40px;
      border: 0;
      border-radius: 20px;
      font-size: 17px;
      background-color: #AD8759;
      margin-top: 50px;
    }

    label
    {
      font-size: 17px;
    }

    .error-message 
    {
      color: #e74c3c;
      padding: 0px;
      margin-bottom: 0px;
    }

  </style>
</head>

<body>
  <?php include('/var/www/html/viewer/header.php'); ?>

  <main>
    <div class = "container">
      <h2>Start your journey with us! <br> Only on BookVerse!</h2>
      <form class = "register_data" action = "index.php?controller=Register&action=registerReader" method = "POST">

        <label for = "first_name">First name:</label><br>
        <input type = "text" id = "first_name" name = "first_name" required><br>

        <label for = "last_name">Last name:</label><br>
        <input type = "text" id = "last_name" name = "last_name" required><br>

        <label for = "email">Email:</label><br>
        <input type = "email" id = "email" name = "email" required><br>

        <label for="password">Password:</label><br>
        <input type="password" id="password1" name="password1" required><br>

        <label for="password">Password:</label><br>
        <input type="password" id="password2" name="password2" required><br>

        <?php
          if (isset($_SESSION['error'])) 
          {
              echo "<div class='error-message'>" . htmlspecialchars($_SESSION['error']) . "</div>";
              unset($_SESSION['error']);
          }
        ?>

        <input type="submit" value = "Create account">
      </form>
    </div>
  </main>

  <?php include('/var/www/html/viewer/footer.php'); ?>
</body>

</html>