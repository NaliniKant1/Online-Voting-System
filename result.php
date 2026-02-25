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
                    View Result
                </td>
            </tr>
             <tr>
                <td>
                    <hr width="100%" align="left">
                </td>
             </tr>
             
             <tr>
                 <td>
                <div class="row">
                <div clas="col-sm-12" style=" color:yellow; margin-left:650px; margin-top: 10px; font-family: sans-serif font-size:40px;">
                   
            </div>
                <div class="row">
                    <div class="col-sm-3"></div>
                    <div class="col-sm-6">
                        <form method="post" class="form-horizontal">
                            <div class="form-group">
                                <label class="col-sm-3 control-label">Choose Election</label>
                                <div class="col-sm-6">
                                    <select class="form-control" name="etype">
                                    <option>Choose Election Type</option>
                                    <?php
                                    $link = mysqli_connect("localhost","root","","iitk");
                                    $qry = "select * from election";
                                    $resultset = mysqli_query($link, $qry);
                                    if(mysqli_num_rows($resultset)>0)
                                    { 
                                       while($r= mysqli_fetch_array($resultset))
                                       { 
                                          echo "<option value='$r[0]'>$r[1]</option>";
                                       }
                                    }
                                       
                                       mysqli_close($link);
                                    ?>
                                  
                                    </select>
                                </div>
                                <div class-="col-sm-3" style="margin-top: 5px;">
                                    <input type="submit" name="btnshow" value="Show" class="btn-danger"/>
                                </div>
                              </div>
                            
                            <div class="row">
                                <div class="col-sm-4"></div>
                                <div class="col-sm-4">
                                    <?php
                                    if(isset($_POST['btnshow']))
                        {
                         $link=mysqli_connect("localhost","root","","iitk");
                         $qry = "select x,y, cname from (Select count(voting_result.c_id) as x,(select c_name from candidate where c_id=voting_result.c_id) as y, (select cid from candidate where c_id=voting_result.c_id) as z from voting_result where pid=$_POST[etype] GROUP BY c_id) xy join category on category.cid=xy.z  ;";
                            
                           $result = mysqli_query($link, $qry);
                           echo "<table class='table table-hover' style='background-color:white'>";
                           echo "<tr><th>Candidate Name</th><th>Total Votes</th><th>Category</th></tr>";
                           while($r = mysqli_fetch_array($result))
                            {
                               echo "<tr>";
                               echo "<td>$r[1]</td>";
                               echo "<td>$r[0]</td>";
                               echo "<td>$r[2]</td>";
                               echo "</tr>";
                            }
                            echo "</table>";
                            mysqli_close($link);
                        }
                           ?>
                                </div>
                                <div class="col-sm-4"></div>
                                
                            </div>
                        </form>
                    </div>  
                </td>
             </tr>
             
    </table>
    </body>
</html>
       
       