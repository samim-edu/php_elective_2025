<?php

$password = $_POST["password"];
echo "signing up with password $password";

$hashed_password = password_hash($password, PASSWORD_DEFAULT);
echo "hashed password $hashed_password";

if(password_verify($password, $hashed_password)){
    echo "password is correct";
} else {
    echo "password is incorrect";
}

?>