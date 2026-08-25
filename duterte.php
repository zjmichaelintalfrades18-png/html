<!DOCTYPE html>
<html>

<head>
<title>Duterte</title>
<link rel="stylesheet" href="design.css">
</head>

<body>

  <div class="result">
    

    <h1 style="font-size: 30px; text-align: center">Here's What Recorded:</h1>
    <?php
    $first = $_POST['first'];
    $last = $_POST['last'];
    $contact = ucfirst($_POST['contact']);
    $detail = $_POST['detail'];
    $city = $_POST['city'];
    $comment = $_POST['comment'];

    echo "<strong>First Name: </strong>" . $first . "<br>";
    echo "<strong>Last Name: </strong>" . $last . "<br>";
    echo "<strong>Preffered Contact: </strong>" . $contact . "<br>";
    echo "<strong>Contact Detail: </strong>" . $detail . "<br>";
    echo "<strong>Potential Place: </strong>" . $city . "<br>";
    echo "<strong>Comment: </strong>" . $comment . "<br>";
    
    ?>
    
  </div>

  <?php
    $amount = $_POST['amount'];
    $rate = $_POST['rate'];
  ?>
</body>
</html>