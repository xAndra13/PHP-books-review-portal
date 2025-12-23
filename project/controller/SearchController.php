<?php

class SearchController 
{
    public function index()
    {
        require __DIR__ . "/../viewer/search.php";
    }

    //send only specific variables to a view
    function render($view, $data = []) 
    { 
        extract($data); // turns array keys into variables 
        require $view; // loads the view with ONLY those variables 
    }

    public function search_books() 
    {
        $search_input = $_GET['search_input'] ?? '';

        //if no input is provided
        if(!$search_input)
        {
            header("Location: index.php?controller=Home&action=index");
            exit();
        }

        require_once __DIR__ . '/../model/BookModel.php';

        // check for books
        $bookModel = new BookModel();

        $results = $bookModel->search($search_input);

        // pass results to the view 
        $this->render(__DIR__ . "/../viewer/search.php", ['results' => $results]);

        exit();
    }
}

?>