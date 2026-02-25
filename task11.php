<?php

class Book {
    public $title;
    public $author;
    public $year;
    public $ifAvailable = true;

    public function __construct($title, $author, $year) {
        $this->title = $title;
        $this->author = $author;
        $this->year = $year;
    }

    public function borrowBook() {
        $this->ifAvailable = false;
        echo "{$this->title} has been borrowed.<br>";
    }

    public function returnBook() {
        $this->ifAvailable = true;
        echo "{$this->title} has been returned.<br>";
    }

    public function displayBookInfo() {
        echo "Title: {$this->title}<br>";
        echo "Author: {$this->author}<br>";
        echo "Year: {$this->year}<br>";
        echo "Available: " . ($this->ifAvailable ? "Yes" : "No") . "<br><br>";
    }
}

$book1 = new Book("The Incredible Wyne", "Lyle Zamco", 1869);

$book1->displayBookInfo();
$book1->borrowBook();
$book1->displayBookInfo();
$book1->returnBook();
$book1->displayBookInfo();

?>