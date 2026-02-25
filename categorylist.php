
<?php
session_start();
  $msg = "";
  if (isset($_POST['b44']))
  {
      $cat = $_POST['F1'];
      $link = mysqli_connect("localhost","root","","iitk");
      $qry = "insert into category(cname) values('$cat')";
      mysqli_query($link, $qry);
      if(mysqli_affected_rows($link)>0)
        $msg ="Category Added  Successfully !!!!";
     else 
        $msg ="Error in Category registration ......";
    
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
        <table width="100%" cellspacing="50px">
            <tr>
                <td style="padding-left:10px; font-size:40px; color:orange;">
                    Add New Category 
                </td>
               
                <td style="font-size:40px; color:orange;">
                    Category Lists 
                    
                    
                     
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
                            <td style="padding-left:10px; color:yellow;">
      
                                
                                    Category Name
                               
                            </td>
                            <td style="padding-left:10px; color:black;">
                             <input type="text" required name="F1" value="" placeholder=""/>
                            </td>
                        </tr>
                        
                        <tr>
                            <td>
                                
                            </td>
                            <td style="padding-left:10px; padding-top: 10px;"><input type="submit" class="btn btn-danger" name="b44"  value="Add Category" placeholder=""/></td>
                        </tr>
                       
                    </table>
                          <?php echo $msg; ?>
                      </form>
                </td>
            </tr>
             </tr>
                        <tr>
                            <td></td>
                            <td>
                                <table width="100%" style="text-align: left;">
                        <tr>
                <td>
                    <tr>
                        <td></td>
                        <td>
                            
                      <?php
             $link = mysqli_connect("localhost","root","","iitk");
             $qry = "select * from category";
             $resultset = mysqli_query($link, $qry);
             if (mysqli_num_rows($resultset)>0)
             {
              echo "<div class='table-responsive'>";
              echo "<table class='table'>";
              echo "<tr style='color:yellow'>";
echo "<th>Category ID</th><th>Category Lists</th><th>Delete</th>";
            echo "</tr>";
            while ($r= mysqli_fetch_array($resultset))
            {
                echo "<tr style='color:white'>";
                echo "<td>$r[0]</td>";
                echo "<td>$r[1]</td>";
                echo "<td><a class='btn btn-danger' href='categorylistdelete.php?id=$r[0]'>Delete Record</a></td>";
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
                </td>
            </tr>
                    </table>
                            </td>
                        </tr>
        </table>
    </body>
</html>
