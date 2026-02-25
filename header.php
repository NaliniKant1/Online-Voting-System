<div class="row">
    
    <nav class="navbar navbar-inverse">
        <div class="container-fluid">
     
            <div class="navbar-header">
                   
                <a class="navbar-brand" style="margin-left : 150px; font-size : 24px;  font-family:Jokerman; color :yellow;">e-Voting</a>
                <label style="padding-left:30px; padding-top:15px; color:tomato; font-family:cursive">
               <?php
               if(isset($_SESSION['uname']))
               {
                   echo "Welcome ".$_SESSION['uname'];
                  
               }
               ?>
               
                </label>
        </div>
            <ul class="nav navbar-nav navbar-right">
                <li class="active"><a href="home.php">Home</a></li>
                <li class="active"><a href="vote.php">Vote</a></li>
                <?php
                if(isset($_SESSION['utype']))
                { 
                if($_SESSION['utype']=='Admin')
                
                  {
                   
              echo "<li class='active' class='dropdown'>";
              echo "<a class='dropdowwn-toggle' data-toggle='dropdown' href='#'>Admin";
               echo "<span class='caret'></span></a>";
                echo "<ul class='dropdown-menu'>";
                echo "<li><a href='categorylist.php'>Category List</a></li>";
                 echo "<li><a href='votinglist.php'>Voting List</a></li>";
                  echo "<li><a href='viewvoters.php'> View Voters</a></li>";     
                  echo "<li><a href='addnewvoter.php'>Add New Voter</a></li>";  
                            
                  echo "</ul>";
               echo "</li>";
                  }
                }
                ?>
                <li class="active"><a href="result.php">View Result</a></li>
                <?php
                   if(isset($_SESSION['uname']))
                   {
                       echo "<li class-='active'><a href='logout.php'>logout</a></li>";
                   }
                       ?>
                <li>&nbsp;&nbsp;&nbsp; </li>
                <li>&nbsp;&nbsp;&nbsp;</li>
                <li>&nbsp;&nbsp;&nbsp;</li>
            </ul>
        
        
</nav>
</div>