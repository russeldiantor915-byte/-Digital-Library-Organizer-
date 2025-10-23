<?php
/**
 * Project: Digital Library Organizer
 * Demonstrates: Recursion, Hash Tables (Associative Arrays), and Binary Search Tree (BST)
 * Uses Bootstrap 5 for styling and improved layout.
 */

// --- Data Structures Definitions (Unchanged) ---

// Library Hierarchy (for Part I)
$library = [
    "Fiction" => [
        "Fantasy" => ["Harry Potter", "The Hobbit"],
        "Mystery" => ["Sherlock Holmes", "Gone Girl"]
    ],
    "Non-Fiction" => [
        "Science" => ["A Brief History of Time", "The Selfish Gene"],
        "Biography" => ["Steve Jobs", "Becoming"]
    ]
];

// Book Hash Table (for Part II)
$bookInfo = [
    "Harry Potter" => ["author" => "J.K. Rowling", "year" => 1997, "genre" => "Fantasy"],
    "The Hobbit" => ["author" => "J.R.R. Tolkien", "year" => 1937, "genre" => "Fantasy"],
    "Sherlock Holmes" => ["author" => "Arthur Conan Doyle", "year" => 1887, "genre" => "Mystery"],
    "Gone Girl" => ["author" => "Gillian Flynn", "year" => 2012, "genre" => "Mystery"],
    "A Brief History of Time" => ["author" => "Stephen Hawking", "year" => 1988, "genre" => "Science"],
    "The Selfish Gene" => ["author" => "Richard Dawkins", "year" => 1976, "genre" => "Science"],
    "Steve Jobs" => ["author" => "Walter Isaacson", "year" => 2011, "genre" => "Biography"],
    "Becoming" => ["author" => "Michelle Obama", "year" => 2018, "genre" => "Biography"]
];

// Node Class (for Part III)
class Node {
    public $data;
    public $left;
    public $right;
    public function __construct($data) {
        $this->data = $data;
        $this->left = null;
        $this->right = null;
    }
}

// BinarySearchTree Class (for Part III)
class BinarySearchTree {
    public $root = null;

    public function insert($data) {
        $newNode = new Node($data);
        if ($this->root === null) {
            $this->root = $newNode;
            return;
        }

        $current = $this->root;
        while (true) {
            if ($data < $current->data) {
                if ($current->left === null) {
                    $current->left = $newNode;
                    return;
                }
                $current = $current->left;
            } else if ($data > $current->data) {
                if ($current->right === null) {
                    $current->right = $newNode;
                    return;
                }
                $current = $current->right;
            } else {
                return; 
            }
        }
    }

    public function search($data): bool {
        $current = $this->root;
        while ($current !== null) {
            if ($data === $current->data) {
                return true;
            } elseif ($data < $current->data) {
                $current = $current->left;
            } else {
                $current = $current->right;
            }
        }
        return false;
    }

    // This method is now unused, as getInorderTraversal handles the output string
    public function inorderTraversal(?Node $node): void {
        if ($node !== null) {
            $this->inorderTraversal($node->left);
            echo $node->data . "\n";
            $this->inorderTraversal($node->right);
        }
    }
}

// Helper function to extract all titles for BST
function extractTitles(array $library): array {
    $titles = [];
    foreach ($library as $key => $value) {
        if (is_array($value)) {
            $titles = array_merge($titles, extractTitles($value));
        } else {
            $titles[] = $key;
        }
    }
    return $titles;
}

// --- PHP Output Functions ---

/**
 * Part I: Recursively traverses and generates a plain text string of the library structure.
 *
 * @param array $library The current level of the library structure.
 * @param int $indent The current indentation level.
 * @return string The formatted, indented library structure.
 */
function displayLibrary(array $library, int $indent = 0): string
{
    $output = "";
    // Use four spaces for clear indentation
    $indentStr = str_repeat("    ", $indent); 

    foreach ($library as $key => $value) {
        if (is_array($value)) {
            // This is a folder/category (e.g., "Fiction", "Fantasy")
            // We check for numeric key to avoid printing indices of the book array
            if (!is_numeric($key)) { 
                $output .= $indentStr . $key . "\n";
            }
            // Recurse into the sub-array
            $output .= displayLibrary($value, $indent + 1);
        } else {
            // This is a book title (leaf node)
            $output .= $indentStr . $value . "\n";
        }
    }
    return $output;
}

/**
 * Part II: Retrieves book details from the hash table.
 */
function getBookInfo(string $title, array $bookInfo): string
{
    $output = "<h6>Searching for: \"" . htmlspecialchars($title) . "\"</h6>";
    if (isset($bookInfo[$title])) {
        $details = $bookInfo[$title];
        $output .= "<ul class='list-unstyled'>";
        $output .= "<li><strong>Title:</strong> " . htmlspecialchars($title) . "</li>";
        $output .= "<li><strong>Author:</strong> " . htmlspecialchars($details["author"]) . "</li>";
        $output .= "<li><strong>Year:</strong> " . htmlspecialchars($details["year"]) . "</li>";
        $output .= "<li><strong>Genre:</strong> " . htmlspecialchars($details["genre"]) . "</li>";
        $output .= "</ul>";
    } else {
        $output .= "<p class='text-danger'>Book not found.</p>";
    }
    return $output;
}

/**
 * Part III: Performs an Inorder Traversal to get titles alphabetically.
 * Returns the output as a string.
 */
function getInorderTraversal(?Node $node, &$output = ""): string {
    if ($node !== null) {
        getInorderTraversal($node->left, $output);
        $output .= htmlspecialchars($node->data) . "\n";
        getInorderTraversal($node->right, $output);
    }
    return $output;
}

// --- BST Setup ---
$bst = new BinarySearchTree();
$allTitles = extractTitles($library);
foreach ($allTitles as $title) {
    $bst->insert($title);
}

// --- HTML & Bootstrap Structure ---
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Library Organizer</title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body { background-color: #f8f9fa; }
        .card { border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,.05); }
        .code-output { 
            background-color: #f4f6f9; 
            border: 1px solid #dee2e6; 
            padding: 15px; 
            border-radius: 6px; 
            /* Ensure pre tag respects whitespace */
            white-space: pre-wrap; 
            word-break: break-all;
        }
    </style>
</head>
<body>
    <div class="container my-5">
        <h1 class="text-center mb-4 text-primary">Digital Library Organizer</h1>
        <p class="text-center mb-5 lead">Demonstrating Recursion, Hash Tables, and Binary Search Trees in PHP.</p>

        <div class="row g-4">
            
            <!-- Part I: Recursive Directory Display (Plain Text Output) -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-primary text-white fw-bold">
                        Part I: Recursive Directory Display
                    </div>
                    <div class="card-body">
                        <h6 class="card-title text-primary">Library Structure:</h6>
                        <pre class="code-output small mb-0">
<?php 
    // Start the recursive display and print the plain text output inside <pre>
    echo displayLibrary($library); 
?>
                        </pre>
                    </div>
                </div>
            </div>

            <!-- Part II: Hash Table for Book Details -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-success text-white fw-bold">
                        Part II: Hash Table for Book Details
                    </div>
                    <div class="card-body">
                        <p class="card-text text-muted">Demonstrating O(1) average time complexity lookup.</p>
                        <div class="code-output mb-3">
                            <?php echo getBookInfo("Harry Potter", $bookInfo); ?>
                        </div>
                        <div class="code-output">
                            <?php echo getBookInfo("Inferno", $bookInfo); ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Part III: Binary Search Tree (BST) -->
            <div class="col-lg-4 col-md-12">
                <div class="card h-100">
                    <div class="card-header bg-info text-white fw-bold">
                        Part III: Binary Search Tree (BST) for Book Titles
                    </div>
                    <div class="card-body">
                        <h6 class="card-title text-info">Inorder Traversal (Alphabetical):</h6>
                        <pre class="code-output small">
<?php 
    // Get the alphabetically sorted titles
    echo getInorderTraversal($bst->root); 
?>
                        </pre>

                        <hr>
                        <h6 class="card-title text-info mt-3">Searching Demonstration:</h6>
                        <div class="code-output">
                            <?php
                                $searchTitle1 = "The Hobbit";
                                $searchTitle2 = "Inferno";
                                echo "Searching for \"$searchTitle1\": <strong>" . ($bst->search($searchTitle1) ? "<span class='text-success'>Found!</span>" : "<span class='text-danger'>Not Found.</span>") . "</strong><br>";
                                echo "Searching for \"$searchTitle2\": <strong>" . ($bst->search($searchTitle2) ? "<span class='text-success'>Found!</span>" : "<span class='text-danger'>Not Found.</span>") . "</strong>";
                            ?>
                        </div>
                    </div>
                </div>
            </div>

        </div> <!-- /.row -->
    </div> <!-- /.container -->
    
    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" xintegrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
