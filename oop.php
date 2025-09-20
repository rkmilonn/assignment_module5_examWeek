<?php

class Movie {
    private $title;
    private $availableCopies;

    
    public function __construct($title, $availableCopies) {
        $this->title = $title;
        $this->availableCopies = $availableCopies;
    }

    
   public function getTitle() {
        return $this->title;
    }

  
    public function getAvailableCopies() {
        return $this->availableCopies;
    }

    
    public function rentMovie() {
        if ($this->availableCopies > 0) {
            $this->availableCopies--;
            return true;
        } else {
            echo "No copies of '{$this->title}' available.\n";
            return false;
        }
    }

    
    public function returnMovie() {
        $this->availableCopies++;
    } 
}

class Customer {
    private $name;


    public function __construct($name) {
        $this->name = $name;
    }

    
    public function getName() {
        return $this->name;
    }

  
    public function rentMovie(Movie $movie) {
        if ($movie->rentMovie()) {
            echo "{$this->name} rented '{$movie->getTitle()}'\n";
        }
    }

  
    public function returnMovie(Movie $movie) {
        $movie->returnMovie();
        echo "{$this->name} returned '{$movie->getTitle()}'\n";
    }
}



// Create 2 movies
$movie1 = new Movie("Inception", 4);
$movie2 = new Movie("Interstellar", 2);

// Create 2 customers
$customer1 = new Customer("Alice");
$customer2 = new Customer("Bob");

// Customers rent movies
$customer1->rentMovie($movie1); 
$customer2->rentMovie($movie2); 

// Print available copies
echo "Available Copies of 'Inception': " . $movie1->getAvailableCopies() . "\n";
echo "Available Copies of 'Interstellar': " . $movie2->getAvailableCopies() . "\n";

?>
