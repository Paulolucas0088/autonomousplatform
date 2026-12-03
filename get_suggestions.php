<?php
header('Content-Type: application/json');

if (isset($_GET['q']) && !empty($_GET['q'])) {
    $conn = new mysqli('localhost', 'root', '', 'propaganda_site');
    
    $search_term = $conn->real_escape_string($_GET['q']);
    $query = "SELECT DISTINCT content FROM ads WHERE content LIKE '%$search_term%' LIMIT 5";
    $result = $conn->query($query);
    
    $suggestions = array();
    while ($row = $result->fetch_assoc()) {
        $suggestions[] = $row['content'];
    }
    
    echo json_encode($suggestions);
} else {
    echo json_encode(array());
}
?>