<?php
session_start();
    $msg="";
    if(isset($_POST['btnreg']))
    {
      $name = $_POST['cname'];
      $path="";
      if($_FILES['cimage']['error']==0)
      {
         $from = $_FILES['cimage']['tmp_name'];
         $to = $_SERVER['DOCUMENT_ROOT']."/projectstp/pics/".$_FILES['cimage']['name'];
         move_uploaded_file($from, $to);
         $path = "pics/".$_FILES['cimage']['name'];
      }
      $catg = $_POST['category'];
      $pid = $_POST['pid'];
      $link=mysqli_connect("localhost","root","","iitk");
      $qry = "insert into candidate(c_name,c_image,cid,pid) values('$name','$path',$catg,$pid)";
      mysqli_query($link, $qry);
      if(mysqli_affected_rows($link)>0)
          $msg="Candidate register successfully";
      else
          $msg ="Error in registration";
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
        <title>e-Voting</title>
        <meta name="viewport" content="width=device-width, initial-scale=1"/>
        
        <link rel="stylesheet" href="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>

<script src="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

    </head>
    <body style="background-color:#5f8569;">
        <?php include './header.php';?>
          <table width="100%">
            <tr>
                <td style="padding-left:10px; font-size:40px;color:orange;">
                    Candidate Form 
                </td>
               
                <td style="font-size:40px; color:orange;">
                     View Candidates
                     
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
                    <form method="post" enctype="multipart/form-data">
                      <input type="hidden" required name="pid" value="<?php echo $_GET['id']; ?>"/>    
                    <table>
                      
                        
                        <tr>
                            <td style="padding-left:30px; color:yellow;">
      
                                
                                    Candidate Name
                               
                            </td>
                            <td style="padding-left:15px;">
                             <input type="text" required name="cname" value="" placeholder=""/>
                            </td>
                        </tr>
                         <tr>
                            <td style="padding-left:30px; padding-top: 10px; color:yellow;">Candidate Image</td>
                            <td style="padding-left:15px; padding-top: 10px; color:yellow;"><input type="file" name="cimage" value=""/></td>
                        </tr>    
                        
                        <tr>
                            <td style="padding-left:30px; padding-top: 10px; color:yellow;">
      
                                
                                    Select Category
                               
                            </td>
                            <td style="padding-left:15px;padding-top: 10px;">
                                <select required  name="category">
                                    <option>---------------------------</option>
                                    <?php
                                    $link = mysqli_connect("localhost","root","","iitk");
                                    $qry = "select * from category";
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
                            </td>
                        </tr>
                        
                        
                         <tr>
                            <td>
                                
                            </td>
                            <td style="padding-left:15px; padding-top: 10px;"><input type="submit" class="btn btn-danger" name="btnreg"  value="Save" placeholder=""/></td>
                        </tr>
                        
                        
                </td>
           </table>
                <?php echo $msg; ?>
                    </form>    
                </td>  
                <td>
                      <tr>   
                          <td></td>
                          
                        <td>
                         <table width="100%" style="text-align: left;">   
                      <?php
             $link = mysqli_connect("localhost","root","","iitk");
             $qry = "select * from candidate";
             $resultset = mysqli_query($link, $qry);
             if (mysqli_num_rows($resultset)>0)
             {
              echo "<div class='table-responsive'>";
              echo "<table class='table'>";
              echo "<tr style='color:yellow'>";
echo "<th>Candidate ID</th><th>Candidate Name</th><th>Candidate Image</th><th>Category ID</th><th>Election ID</th><th>Delete</th>";
            echo "</tr>";
            while ($r= mysqli_fetch_array($resultset))
            {
                echo "<tr style='color:white'>";
                echo "<td>$r[0]</td>";
                echo "<td>$r[1]</td>";
                echo "<td>$r[2]</td>";
                echo "<td>$r[3]</td>";
                echo "<td>$r[4]</td>";
                echo "<td><a class='btn btn-danger' href='candidateformdelete.php?id=$r[0]'>Delete Record</a></td>";
               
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
                        
                </td>
            </tr>
          
               
        </table>
       </body>
</html>
