<?php
include "../config/db.php";

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM properties WHERE property_id=$id");

header("Location: index.php");
