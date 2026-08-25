<!DOCTYPE html>
<html>

<head>
    <title>Duterte</title>
    <link rel="stylesheet" href="design.css">
</head>

<body>

<div class="result">

<?php

if (isset($_POST['form_type'])) {

    /* =========================
       FORM 1
       ========================= */
    if ($_POST['form_type'] == 'form1') {

        $first = $_POST['first'];
        $last = $_POST['last'];
        $contact = ucfirst($_POST['contact']);
        $detail = $_POST['detail'];
        $city = $_POST['city'];
        $comment = $_POST['comment'];

        echo '<h1 style="font-size: 30px; text-align: center;">
                Here\'s What Recorded:
              </h1>';

        echo "<strong>First Name: </strong>" . $first . "<br>";
        echo "<strong>Last Name: </strong>" . $last . "<br>";
        echo "<strong>Preferred Contact: </strong>" . $contact . "<br>";
        echo "<strong>Contact Detail: </strong>" . $detail . "<br>";
        echo "<strong>Potential Place: </strong>" . $city . "<br>";
        echo "<strong>Comment: </strong>" . $comment . "<br>";
    }


    /* =========================
       FORM 2
       ========================= */
    elseif ($_POST['form_type'] == 'form2') {

        $amount = $_POST['amount'];
        $rate = $_POST['rate'];

        $interest = $amount * ($rate/100);
        $total = $amount + $interest;

        echo '<h1 style="font-size: 30px; text-align: center;">
                Mortgage Calculator
              </h1>';

        echo "<strong>Amount Financed: </strong>" . $amount . "<br>";
        echo "<strong>Interest Rate: </strong>" . $rate . "%<br>";
        echo "<strong>Total is: </strong>" . $total;
    }

}

?>

</div>

</body>
</html>