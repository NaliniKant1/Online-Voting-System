<?php
$aadhar = $_GET['aid'];
$link = mysqli_connect("localhost","root","","iitk");
$qry = "select * from voter where voter_aadhar=$aadhar";
$resultset = mysqli_query($link,$qry);
if(mysqli_num_rows($resultset)==0)
    echo "<font color='white'>Available</font>";
else 
    echo "<font color='Red'>Already Exist !!!</font>";
mysqli_close($link);
?>