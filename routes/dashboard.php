<?php  
   session_start();
   if(!isset($_SESSION['userdata'])){
    header("location: ../");
   }
   $userdata= $_SESSION['userdata'];
   $groupsdata = $_SESSION['groupsdata'];
  
         if($_SESSION['userdata']['status']==0){
             $status = '<b style="color:red">Not voted</b>';
            }
         else{
       $status = '<b style="color:green">Voted</b>';
         }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>online voting system_dashboard</title>
    <link rel="stylesheet" href="dash.css">
</head>
<body>
    <div id=mainsection>
    <div id="headsection">
     <center>
   <a href="../" > <button id="b1">Back</button></a>
   <a href="logout.php"> <button id="b2">Logout</button> </a>   
    
    <h3>wellcome to online voting portal </h3>
    <p>vote for democracy</p></center></div>
    <hr>
    <div id="profile">
        <div id="photo">
            <center>
     <img src="../uploads/<?php echo $userdata['photo'] ?> " height="100px" width="100px"></center></div><br><br>
     <b>name:</b><?php echo $userdata['name'] ?><br><br>
     <b>Adhar:</b><?php echo $userdata['adhar'] ?><br><br>
     <b>Address:</b><?php echo $userdata['address'] ?><br><br>
     <b>Status:</b><?php echo $status ?><br><br>

    </div>
    <div id="group">
    <?php      
     if($_SESSION['groupsdata']){
       for($i=0;$i<count($groupsdata);$i++){
            ?>
         <div>
           <img id="gp" src="../uploads/<?php echo $groupsdata[$i]['photo']?>" height="100px" width="100px"><br>
        <b>Group Name:  <?php echo $groupsdata[$i]['name']  ?></b><br><br>
        <b>Votes:<?php echo $groupsdata[$i]['votes'] ?></b><br><br>
        <form action="../api/vote.php" method="post">
        <input type="hidden" name="gvotes" value="<?php echo $groupsdata[$i]['votes'] ?>">
        <input type="hidden" name="gid" value="<?php echo $groupsdata[$i]['id'] ?>">
        <?php 
          if($_SESSION['userdata']['status']==0){
             ?>
              <input type="submit" name="votebtn" value="vote" id="votebtn"><br><br><hr>
           <?php 
          }
        else{

             ?>
             <button disabled type="button" value="vote" id="voted">Voted</button>
           <?php
        }


        ?>
        </form>
         </div>
          

       <?php

       }


     }
    else{




    }
    ?>
    </div>
    </div>
</body>
</html>