<?php

if($_SESSION['usrRole'] == 'ADMIN')
{
    include('sideBarAdmin.php');
}
elseif($_SESSION['usrRole'] == 'ORGANIZER')
{
    include('sideBarOrganizer.php');
}

elseif($_SESSION['usrRole'] == 'DIRECTOR')
{
     include('sideBarDirector.php');
}

else
{

}


?>