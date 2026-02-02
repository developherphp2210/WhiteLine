<?php
$target =$_SERVER['DOCUMENT_ROOT'].'/whiteline/storage/app/public';
$link = $_SERVER['DOCUMENT_ROOT'].'/storage';
symlink($target, $link);
echo "Done";
?>