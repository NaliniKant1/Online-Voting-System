<?php
session_start();
?>

<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title>e-voting</title>
        <meta name="viewport" content="width=device-width, initial-scale=1"/>
        <link rel="stylesheet" href="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>

<script src="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>  
<style>
   
</style>
    </head>
    <body style="background-color:#5f8569;">
        <?php include './header.php';?>
    <table width="100%" cellspacing="50px">
            <tr>
                <td style="padding-left:10px; font-size:40px; color:orange;">
                    View Register Voters
                </td>
            </tr>
             <tr>
                <td>
                    <hr width="100%" align="left"><br>
                    <?php
             $link = mysqli_connect("localhost","root","","iitk");
             $qry = "select * from voter";
             $resultset = mysqli_query($link, $qry);
             if (mysqli_num_rows($resultset)>0)
             {
              echo "<div class='table-responsive'>";
              echo "<table class='table'>";
              echo "<tr style='color:yellow'>";
echo "<th>voter Id</th><th>Name</th><th>Password</th><th>Aadhar No.</th><th>Gender</th><th>Type</th><th>Delete</th>";
            echo "</tr>";
            while ($r= mysqli_fetch_array($resultset))
            {
                echo "<tr style='color:white'>";
                echo "<td>$r[0]</td>";
                echo "<td>$r[1]</td>";
                echo "<td>$r[2]</td>";
                echo "<td>$r[3]</td>";
                echo "<td>$r[4]</td>";
                echo "<td>$r[5]</td>";
                echo "<td><a class='btn btn-danger' href='deletevoter.php?id=$r[0]'>Delete Record</a></td>";
               
                echo "</tr>";
            }
            echo "<table>";
            echo "</div>";
              }
              else
              {
                  echo "<h3 style='color:white; text-align:center'>No record found</h3>";
              }
            mysqli_close($link);
             ?>
                </td>
              
             </tr>
             
    </table>
    </body>
</html>
