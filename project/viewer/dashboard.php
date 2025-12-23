<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BookVerse | Login</title>

  <style>
    /** BEGIN TEMPLATE SECTION */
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
      background-color: #fff6deff;
    }
    /** END TEMPLATE SECTION */
  

  </style>
</head>

<body>
  <?php include('header2.php'); ?>

  <main>
     <h1>Welcome, <?php echo htmlspecialchars($_SESSION["user"]['user_email']); ?>!</h1>
     <p>This is your dashboard.</p>
  </main>

  <?php include('footer.php'); ?>
</body>

</html>