<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "visionvault"
);

if(!$conn){
    die("Connection Failed");
}

$number = $_POST['number'];

$query = "INSERT INTO eye_test_results
(selected_number)
VALUES('$number')";

$result = mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Result Saved</title>

    <link rel="stylesheet" href="css/style.css">

</head>
<body>

<div class="home-container">

<?php

if($result){
    echo "<h1>Result Saved Successfully</h1>";
}else{
    echo "<h1>Error Saving Result</h1>";
}

?>

<br><br>

<a href="index.php">
    <button>
        Go Home
    </button>
</a>

</div>

</body>
</html>