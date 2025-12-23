<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Emilys+Candy&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <style>
    
    *{ 
      /*all the objects have no margins, so the header has no marging around it and it is full length*/
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    header
    {
      background-color: #DFD3AD;
      color: #473821;
      padding: 15px;
      text-align: center;

      /*make the header have elements on each end*/
      display: flex;
      justify-content: space-between;
      align-items: center;

      /*make it not selectable*/
      user-select: none;       /* Standard */
    }

    div[name="logo"]
    {
      padding-left: 20px;
      font-size: 15px;
    }

    .logo h1
    {
      font-family: 'Emilys Candy', cursive;
    }
    
    .motto
    {
      font-size: 15px;
    }

    div[name="options"]
    {
      padding-right: 20px;
      display: flex;
      justify-content: space-between;
    }

    .sub_options
    {
      padding-right: 10px;
    }

    .logout_button
    {
      background-color: #AD8759;
      width: 100px;
      height: 30px;
      border: 0;
      border-radius: 20px;
      font-size: 15px;
    }

    .account, .inbox, .notifications
    {
      border-radius: 50%;
      border: 0;
      width: 30px;
      height: 30px;
      font-size: 16px;
      background-color: #AD8759;
    }

  </style>
</head>

<body>
  <header>

    <div name = "logo">
        <h1>BookVerse</h1>
        <p class = "motto">Where Stories Live</p>
    </div>

    <div name = "options">
      <div class = "sub_options">
        <button class = "notifications"><i class="bi bi-bell"></i></button>
        <button class = "inbox"><i class="bi bi-envelope"></i></button>
        <button class = "account"><i class="bi bi-person"></i></button>
      </div>
      <button class = "logout_button" onclick="window.location.href='index.php?controller=Login&action=logOut'">Log out</button>
    </div>
    
  </header>
</body>