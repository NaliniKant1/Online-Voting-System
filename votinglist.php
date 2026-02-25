<?php
session_start();
  $msg = "";
  if (isset($_POST['b37']))
  {
      $name = $_POST['fv1'];
      $link = mysqli_connect("localhost","root","","iitk");
      $qry = "insert into election(title) values('$name')";
      mysqli_query($link, $qry);
      if(mysqli_affected_rows($link)>0)
        $msg ="Election Added Successfully !!!!";
     else 
        $msg ="Error in Election registration ......";
    
    mysqli_close($link);
         }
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
    
        <table width="100%">
            <tr>
                <td style="padding-left:10px; font-size:40px;color:orange;">
                    Voting Form 
                </td>
               
                <td style="font-size:40px; color:orange;">
                     View Voting
                     
                </td>
            </tr>
            <tr>
                <td>
                    <hr width="95%" align="left">
                </td>
                <td>
                    <hr width="100%" align="right"> 
                </td>
            </tr>
            <tr>
                <td>
                    <form method="post">
                    <table>
                        
                        
                        <tr>
                            <td style="padding-left:75px; color:yellow;">
      
                                
                                    Title
                               
                            </td>
                            <td style="padding-left:15px;">
                             <input type="text" required name="fv1" value="" placeholder=""/>
                            </td>
                        </tr>
                        
                       <tr>
                            <td>
                                
                            </td>
                            <td style="padding-left:15px; padding-top: 10px;"><input type="submit" class="btn btn-danger" name="b37"  value="Save" placeholder=""/></td>
                        </tr>
                      
                        
               
           </table>
                        <?php echo $msg; ?>
                    </form>    
                </td>   
            </tr>
            <tr>   
                            
                          <td></td>
                        <td>
                         <table width="100%" style="text-align: left;">   
                      <?php
             $link = mysqli_connect("localhost","root","","iitk");
             $qry = "select * from election";
             $resultset = mysqli_query($link, $qry);
             if (mysqli_num_rows($resultset)>0)
             {
              echo "<div class='table-responsive'>";
              echo "<table class='table'>";
              echo "<tr style='color:yellow'>";
echo "<th>Election ID</th><th>Name</th><th>Delete</th>";
            echo "</tr>";
            while ($r= mysqli_fetch_array($resultset))
            {
                echo "<tr style='color:white'>";
                echo "<td>$r[0]</td>";
                echo "<td><a style='color:skyblue' href='candidateform.php?id=$r[0]'>$r[1]</td>";
                echo "<td><a class='btn btn-danger' href='votinglistdelete.php?id=$r[0]'>Delete Record</a></td>";
               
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
                         </table>
                        </td>
                        </tr>
        </table>
                    
    </body>
    
        
  
</html>
