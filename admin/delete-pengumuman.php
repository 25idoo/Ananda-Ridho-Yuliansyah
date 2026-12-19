<?php

$id=$_GET['id'];
if(!empty($id)){
$db->del("pengumuman",['id'=>$id]);
echo "<script>window.location.assign('./?page=pengumuman');</script>";
}