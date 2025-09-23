<?php
ini_set('display_errors', 0);
// The database is local to this service
// Get users from the database
// Associative array
// Multi-dimensional array [[], [], []]

// json encode converts an object to text
// json decode converts text into an object
// json decode takes a second argument to treat data as an associative array
$users = [
    [
        "user_pk" => 1,
        "user_name" => "A"
    ]
];
echo "<div>".json_encode($users)."</div>";

// echo json_encode($users);

// Read the data.txt file
// $dataFromFile = file_get_contents("data.txt");
// $dataFromFileAsJSON = json_decode($dataFromFile, true);
// echo $dataFromFile
// echo $dataFromFileAsJSON[0]["post_pk"];
// echo $dataFromFileAsJSON[0]["post_title"];
// echo $dataFromFileAsJSON[0]["post_message"];

$textFromAPI = file_get_contents("https://tech2art.com/api-get-post.php");
$textFromAPIAsObj = json_decode($textFromAPI, true);
echo $textFromAPIAsObj[0]["post_pk"];
echo $textFromAPIAsObj[0]["post_title"];
echo $textFromAPIAsObj[0]["post_message"];

echo "<div>Trending posts</div>";
?>