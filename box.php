<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Box</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' media='screen' href='main.css'>
    <script src='main.js'></script>
<link rel="stylesheet" href="css/style.css">
<style>
    
.b::before{
    content:'';
    background-color: red;
    color:red;
}
/* .b ::after
{
    content:'';
    background-color: lime;
    color:lime;
} */
.b
{
    z-index: -1;
    content:"";
    height: 500px;
    width: 500px;
    position: absolute;
    top: 50%;
    left:50%;
    transform: translate(-50%,-50%);
    background-color: black;
    overflow: hidden;
}
.b::before{
    z-index: -1;
    position: absolute;
    top: 50%;
    left:50%;
    transform: translate(-50%,-50%);
    height: 450px;
    width: 450px;
    background-color: red;
}
.b::after{
    z-index:-5;
    
    animation: nikul 2s infinite ease alternate;
    position: absolute;
    top: 50%;
    left:50%;
    transform: translate(-50%,-50%);
    height: 700px;
    width: 100px;
    background-color: lime;
}
@keyframes nikul
{
from
{
    transform: rotate(0deg);
}
to
{
    transform: rotate(180deg);
}
}

</style>

</head>
<body>
    <div class="a row" >
        <div class="b col-12"> Hirani</div>
         </div>
</body>
</html>