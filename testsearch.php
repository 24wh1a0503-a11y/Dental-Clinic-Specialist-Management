<?php
// Database connection
$servername = "localhost";
$username = "root"; // Your database username
$password = "root"; // Your database password
$dbname = "valuation"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the search query from the GET request
$query = isset($_GET['query']) ? $_GET['query'] : '';

// SQL query to search the database
//$sql = "SELECT name FROM products WHERE name LIKE ? LIMIT 10";
$sql = "SELECT fileNumber from inward_register where fileNumber LIKE ? LIMIT 20"; 
$stmt = $conn->prepare($sql);
$searchTerm = "%" . $query . "%";
$stmt->bind_param("s", $searchTerm);
$stmt->execute();
$result = $stmt->get_result();

// Output the matching results
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        // Return each result as an HTML link
        echo "<div onclick='selectSuggestion(\"" . $row['fileNumber'] . "\")' style='padding: 8px; cursor: pointer;'>" . $row['fileNumber'] . "</div>";
    }
} else {
    echo "<div>No results found.</div>";
}

$stmt->close();
$conn->close();
?>
