<?php
$insert=false;

if ($_SERVER["REQUEST_METHOD"] == "POST")
{

    $server="localhost";
    $username="root";
    $password="";
     $database="reg";

    $con = mysqli_connect($server,$username,$password,$database);

        if (!$con) {
            die ("connection failed due to" .mysqli_connect_error());
        }
        //echo "connection success";

$firstname=$_POST['firstname'];
$lastname=$_POST['lastname'];
$phone=$_POST['phone'];
$member=$_POST['member']; 
$tableno=$_POST['tableno'];
// $tableno1=$_POST['tableno1'];
// $tableno2=$_POST['tableno2'];
// $tableno3=$_POST['tableno3'];
$time=$_POST['time'];
$date=$_POST['date'];

$sql="INSERT INTO `hotel`(`firstname`, `lastname`, `phone`, `member`, `tableno`, `time`, `date`) VALUES ('$firstname','$lastname','$phone','$member','$tableno','$time','$date')";
//$sql="INSERT INTO `hotel`(`firstname`, `lastname`, `phone`, `member`, `tableno1`,`tableno2`,`tableno3`, `time`, `date`) VALUES ('$firstname','$lastname','$phone','$member','$tableno1','$tableno2','$tableno3','$time','$date')";

if ($con->query($sql)===true) {
    echo "inserted success";
    $insert=true;
}
else {
    echo "ERROR: $sql <br> $con->error";
}
}
   


?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="hotel.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <script src="hotel.js"></script>
</head>
<body>
    <form action="hotel.php" method="Post">
        <i class="fas fa-utensils"></i>
        <h3>Book the table</h3>
        Firstname:<input type="text" name="firstname"><br>
        Lastname:<input type="text" name="lastname"><br>
        Phone:<input type="text" name="phone"><br>
        <!-- email:<input type="email" name="email"><br> -->
        Member: <input type="number" name="member"><br>
        Table No:
        <br>
        <br>
        1.<i class="fas fa-chair"></i><input type="radio" name="tableno" value="1"><br>
        2.<i class="fas fa-chair"></i><input type="radio" name="tableno" value="2"><br>
        3.<i class="fas fa-chair"></i><input type="radio" name="tableno" value="3"> 
        <br>
        <br>
        Time:<select name="time">
            <option value="11.00 To 12.00" name="va1">11.00 To 12.00</option>
            <option value="12.00 To 1.00" name="va2">12.00 To 1.00</option>
            <option value="1.00 To 2.00" name="va3">1.00 To 2.00</option>
            <option value="2.00 To 3.00" name="va4">2.00 To 3.00</option>
            <option value="3.00 To 4.00" name="va5">3.00 To 4.00</option>
            <option value="4.00 To 5.00" name="va6">4.00 To 5.00</option>
            <option value="5.00 To 6.00" name="va7">5.00 To 6.00</option>
            <option value="6.00 To 7.00" name="va8">6.00 To 7.00</option>
            <option value="7.00 To 8.00" name="va9">7.00 To 8.00</option>
        </select><br>
        <br>
        Date: <input type="date" name="date"><br>
        <input type="submit" onclick="abc()"> <input type="reset">
    </form>

</body>
</html>