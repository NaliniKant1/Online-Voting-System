<?php
session_start();
  $msg = "";
  if (isset($_POST['b3']))
  {
      $name = $_POST['nwt1'];
      $pwd = $_POST['pwd1'];
      $aadhar = $_POST['uid1'];
      $gen = $_POST['rd1'];
      $type = $_POST['ut1'];
      $link = mysqli_connect("localhost","root","","iitk");
      $qry = "insert into voter(voter_name,voter_pwd,voter_aadhar,voter_gender,voter_type) values('$name','$pwd',$aadhar,'$gen','$type')";
      mysqli_query($link, $qry);
      if(mysqli_affected_rows($link)>0)
        $msg ="Voter Registered Successfully !!!!";
     else 
        $msg ="Error in voter registration ......";
    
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
<script>
 function ValidateForm()
 {
     flag=true;
     pwd = document.getElementById("q1").value;
     if(pwd.length<8){
         flag= false;
       document.getElementById("a1").innerHTML = "Password contain atleast 8 character";  
         
     }
     else if(pwd.length>=8)
     {
         alph=0;
         digit=0;
         symbol=0;
       for(i=0; i<pwd.length; i++)
       {
        ch = pwd.charAt(i);
        if((ch>='A' && ch<='Z') || (ch>='a' && ch<='z'))
            alph++;
        else if(ch>='0' && ch<='9')
            digit++;
        else
          symbol++;  
       }
       if(digit>=1 && alph>=1 && symbol>=1)
       {
           document.getElementById("a1").innerHTML ="";
       }
       else
       {
       document.getElementById("a1").innerHTML = "Password contain atleast 1 character 1 digit and 1 symbol";    
      flag= false;
    }
       
      
     }
     else
          document.getElementById("a1").innerHTML = "";
      aadhar = document.getElementById("q2").value;
     if(aadhar.length!=12){
        document.getElementById("a2").innerHTML = "Invalid Aadhar Number !!!!";
        flag= false; 
    }
    else
        document.getElementById("a2").innerHTML = "";
    return flag;
 }
    function validateaadhar()
    {
        id = document.getElementById("q2").value;
        obj = new XMLHttpRequest();
        obj.open("get","validateaadhar.php?aid="+id,true);
        obj.send();
        obj.onreadystatechange=function(){
            if(obj.readyState==4 && obj.status==200)
            {
                document.getElementById("a2").innerHTML=obj.responseText;
            }
            }
        
    } 
</script>
    </head>
    <body style="background-color:#5f8569; color:white;">
        <?php include './header.php';?>
    <center>
      <table width="100%" cellspacing="50px">
            <tr>
                <td align="center" style="padding-left:0px; font-size:40px; color:orange;">
                    New Voter Registration
                </td>
            </tr>
             <tr>
                <td>
                    <hr width="50%" align="center">
                </td>
             </tr>    
            </table>
        <form method="post" onsubmit="return ValidateForm()">
            <?php
             echo $msg;
            ?>
        <table>
            <tr>
                <td style="padding-left:0px; font-size:30px; color:yellow;">
                   Name 
                </td>
                <td colspan="4" style="padding-left:30px; color: black;">
                    <input type="text" required name="nwt1" value="" placeholder=""/>
                </td>
            </tr>
            <tr>
               <td style="padding-right:15px; font-size:30px; color:yellow;">
                   Password
                </td>
                <td colspan="4" style="padding-left:30px; color:black;">
                    <input id="q1" type="password" required name="pwd1" value="" placeholder=""/>
                    <label id="a1" style="color:red"></label>
                </td>  
            </tr>
            <tr>
                 <td style="padding-right:30px; font-size:30px; color:yellow;">
                   Aadhar Number
                </td>
                <td colspan="4" style="padding-left:30px; color:black;">
                    <input id="q2" onchange="validateaadhar()" type="number" required  name="uid1" value="" placeholder=""/>
                    <label id="a2" style="color:red"></label>
                </td>  
            </tr> 
            <tr>
                <td style="padding-left:0px; font-size:30px; color:yellow;">
                   Gender
                </td>
                <td colspan="4" style="padding-left:30px; color:yellow;">
                    <input type="radio" required  name="rd1" value="Male" placeholder=""/><label>Male</label>
                    <input type="radio" required  name="rd1" value="female" placeholder=""/><label>Female</label>
                </td>  
            </tr> 
            <tr>
                 <td style="padding-left:0px; font-size:30px; color:yellow;">
                   User Type 
                </td>
                <td colspan="4" style="padding-left:30px; color:black;">
                    <input type="text" required name="ut1" value="" placeholder=""/>
                </td>
            </tr> 
            <tr>
                <td>
                    
                </td>
                <td colspan="4" style="padding-left:30px; padding-top: 5px;">
                    <input type="submit" class="btn btn-danger" name="b3"  value="Register" placeholder=""/>
                </td>
                
            </tr>
            
        </table>
        </form>
    </center>
    </body>
</html>
