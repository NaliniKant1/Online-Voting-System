<?php
    session_start();
    $msg="";
    if(isset($_POST['btnlogin']))
    { 
       $id = $_POST['txtvoterid'];
       $pwd = $_POST['txtvoterpwd'];
       $link = mysqli_connect("localhost","root","","iitk",);
       $qry = "select * from voter where voter_id = $id and voter_pwd='$pwd'";
       $result = mysqli_query($link,$qry);
       if(mysqli_num_rows($result)>0)
       {
         $r = mysqli_fetch_assoc($result);
         $_SESSION['uname']=$r['voter_name'];
         $_SESSION['utype']=$r['voter_type'];
         $_SESSION['vid']=$r['voter_id'];
         header("location:vote.php");
       }
       else 
           $msg = "<font color='red'>Invalid Username and Password</font>";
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
<style>
     .mylabel
        {
          font-family:cursive;
          margin: 15px 30px 30px 15px;
          padding: 10px 50px 10px 50px;
          width: 100px;
          
}
    td{
       height:20px;
}
 .button{ background-color:blue;
       color="red"
    
}
      

 hover{
      border-color:red;
      padding-left:8px;
      border-radius:5px;
      background-color:yellow;
}
</style>
    </head>
    <body style="background-color:#5f8569;">

        <?php include './header.php';?>
        <marquee behaviour="alternate" style="color: yellow; font-size:30px;">WELCOME TO THE WEBSITE OF e-Voting</marquee>
    <center>
       
            
        
        <table>
            <tr></tr>
            <tr></tr>
            <tr>
                <td><h1 style="color:red; margin-top: 150px; margin-right:300px; padding-left: 0px; text-align: left; font-size: 35px;">Online Voting System</h1> 
                </td>
                        <td> 
                   </td>
            </tr>
            <tr>
                <td>
                   <p style="border-radius:20px; background-color: silver; height: 265px; margin-right:300px;  font-size: 16px; font-family: sans-serify; color:black; padding: 10px 10px 10px 10px;">
                       In "ONLINE VOTING SYSTEM" a voter can use his/her voting<br>
                       right online without any difficulty.He/She has to be registered<br>
                       first for him/her to vote. Registration is mainly done by the <br>
                       system administrator for security reasons. The system <br>
                       Administrator registers the voters on a special site of the system<br>
                       visited by him only by simply filing a registration form to register<br>
                       voter.<br>
                       After registration, the voter is assignment a secret Voter ID with <br>
                       which he/she can use to log into the system and enjoy services <br>
                       provide by the system such as voting. if invalid/wrong details <br>
                       are submitted then the citizen is not registered to vote
                 </td>
                <td>
                    <form action="home.php" method="post">
                    <table cellpacing="20px" style="background-color:silver; height:100px; border-radius:20px; padding:10px 10px 10px 10px; margin: 10px 10px 10px 10px;">
                        <tr>
                            <th class="mylabel">Voter ID</th>
                            </tr>
                            <tr>
                                <td class="mylabel">
                                    <input type="text" required name="txtvoterid" value="" placeholder="Enter Virtual ID  "/>
                                </td>
                            </tr>
                            <tr>
                                <th class="mylabel">Password:</th>
                            </tr>
                            <tr>
                                <td class="mylabel">
                                    <input type="Password" required name="txtvoterpwd" value="" placeholder="Enter your password"/>
                                </td>
                            </tr>
                            <tr>
                                <td class="mylabel">
                                    <input type="checkbox" name="c1" value="remember me" placeholder=""/> <label>Remember me</label>
                                </td>
                            </tr>
                            <tr>
                                <td class="mylabel" "class=button">
                                    <input type="submit" class="btn btn-primary" name="btnlogin" value="Login" placeholder="Login" />
                                    
                                </td>
                                <?php
                                     echo $msg;
                                ?>     
                            </tr>
                    
                    </table>
                    </form>
                </td>
            </tr>
        </table>
       
        </center>
        
    </body>
</html>
