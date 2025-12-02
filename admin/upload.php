<?php


$resId = $_GET['res'];
echo'
<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
    <h4 class="modal-title" id="myModalLabel">Upload</h4> 
</div>
<div class="modal-body">
    <form  method="POST" action="reservationEdit.php" enctype="multipart/form-data">
        <div class="form-group">
            <label for="fileToUpload" class="control-label"><h4>Select File:</h4></label>
                <input type="file" class="form-control" id="fileToUpload" name="fileToUpload"> 
        </div>
        <div class="modal-footer">
        
                <input type="hidden" name="resId" value='.$resId .'>
                <button type="submit" class="btn btn-success btn-outline btn-rounded m-r-20" name="upload">Upload</button> 
        </form> 
</div>
</div>
';


?>