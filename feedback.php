<?php
ob_start();
?>

<style>
body{
margin:0; 
padding: 0;}
h1{
color:#0f5e3d;
}  

</style>
<h1>Feedback</h1>

<form id="feedbackForm">

<input type="text" id="fname" placeholder="Enter Name" style="padding:10px;width:300px;"><br><br>

<textarea id="fmsg" placeholder="Enter Feedback" style="padding:10px;width:300px;height:100px;"></textarea><br><br>

<button type="submit" style="
background:#22c55e;
border:none;
padding:12px 30px;
color:white;
border-radius:10px;
">Submit</button>

</form>

<script>
$("#feedbackForm").submit(function(e){

if($("#fname").val()==""){
alert("Enter Name");
e.preventDefault();
return;
}

if($("#fmsg").val()==""){
alert("Enter Feedback");
e.preventDefault();
return;
}

});
</script>

<?php
$content = ob_get_clean();
include 'layout.php';
?>
