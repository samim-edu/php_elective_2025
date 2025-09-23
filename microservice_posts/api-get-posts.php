<?php
// Multi-dimensional array [[], [], []]
// Associative array in it
$posts = [
    [
        "post_pk" => 1,
        "post_title" => "Title 1",
        "post_message" => "Message 1",
        "user_id" => 1
    ],
];

echo json_encode($posts);
?>