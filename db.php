<?php

// Detect if environment is local or live
$host = $_SERVER['HTTP_HOST'];
$isLocal = ($host === 'localhost' || strpos($host, '127.0.0.1') !== false);


if ($isLocal) {

    $mysqli = new mysqli("localhost", "root", "", "pulsar",);

    if ($mysqli->connect_error) {
        die("Connection failed: " . $mysqli->connect_error);
    }
} else {
    // for server
    $mysqli = new mysqli("162.241.85.70", "a1623fal_pulsarcoating_user", "PSqkXfT+Iog^", "a1623fal_pulsarcoating",);

    if ($mysqli->connect_error) {
        die("Connection failed: ");
    }
}
