<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="https://cdn.tailwindcss.com"></script>

<style>

@media (min-width:1024px){

body{
background:#eef0f6;
display:flex;
justify-content:center;
}

.mobile-frame{
width:480px;
min-height:100vh;
margin:40px 0;
border-radius:28px;
overflow:hidden;
background:#FAFAFF;
box-shadow:
0 40px 100px rgba(0,0,0,0.25),
0 15px 40px rgba(0,0,0,0.15);
}

}

</style>

</head>

<body>

<div class="mobile-frame">

<?php echo $__env->yieldContent('content'); ?>

</div>

</body>
</html><?php /**PATH /home/aujcshxx/instapadi.farmersmarketads.com/resources/views/layouts/app.blade.php ENDPATH**/ ?>