<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BookVerse</title>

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
    
    .search-bar
    {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 5px;
      margin-bottom: 15px;
      margin-top: 10px;
      text-align: center;
    }

    .search-bar input[type="text"]
    {
      flex: 1;
      height: 30px;
      border: 0px;
      border-radius: 15px;
      padding: 15px;
    }

    input[name="search_button"]
    {
      flex: 0 0 70px;
      height: 30px;
      border: 0;
      border-radius: 15px;
      background-color: #AD8759
    }
  </style>
</head>

<body>
  <?php 
    if($_SESSION["user"]["logged_in"])
    {
        include('header2.php'); 
    }
    else
    {
        include('header.php'); 
    }
  ?>

  <main>
    <div class = "search_bar">
        <input type="text" id="search" placeholder="Search for a book...">
        <input class="search_button" type = "submit" value = "Search">
    </div>

    <div class = "results">

      <?php if (empty($results)): ?>
          <p>No books found.</p>
      <?php else: ?>
          <ul>
              <?php foreach ($results as $book): ?>
                  <li>
                      <strong><?= htmlspecialchars($book['title']) ?></strong>
                      by <?= htmlspecialchars($book['author']) ?>
                  </li>
              <?php endforeach; ?>
          </ul>
      <?php endif; ?>

    </div>
  </main>

  <?php include('footer.php'); ?>
</body>

</html>