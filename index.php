<!DOCTYPE html>
<html>
<head>
<title>Inventory System - Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
display:flex;
justify-content:center;
align-items:center;
height:100vh;
background:#f4f6f9;
}
.box{
width:350px;
padding:30px;
background:white;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
}
</style>
</head>
<body>

<div class="box">
<h3 class="text-center mb-4" id="formTitle">Login</h3>

<input type="text" id="username" class="form-control mb-3" placeholder="Username">
<input type="password" id="password" class="form-control mb-3" placeholder="Password">

<button class="btn btn-danger w-100 mb-2" onclick="handleUser()" id="mainBtn">Login</button>

<p class="text-center">
<a href="#" onclick="toggleForm()">Don't have an account? Sign Up</a>
</p>

<p id="error" class="text-danger text-center"></p>
</div>

<script>

if(!localStorage.getItem("users")){
localStorage.setItem("users", JSON.stringify([]));
}

let isLogin = true;

function toggleForm(){
isLogin = !isLogin;

document.getElementById("formTitle").innerText = isLogin ? "Login" : "Sign Up";
document.getElementById("mainBtn").innerText = isLogin ? "Login" : "Sign Up";
document.querySelector("a").innerText =
isLogin ? "Don't have an account? Sign Up" : "Already have an account? Login";

document.getElementById("error").innerText = "";
}

function handleUser(){
let username = document.getElementById("username").value.trim();
let password = document.getElementById("password").value.trim();
let users = JSON.parse(localStorage.getItem("users"));

if(username==="" || password===""){
document.getElementById("error").innerText="Please fill all fields";
return;
}

if(isLogin){

let user = users.find(u => u.username === username && u.password === password);

if(user){
localStorage.setItem("isLoggedIn","true");
localStorage.setItem("currentUser", username);
window.location.href="dashboard.php";
}else{
document.getElementById("error").innerText="Invalid username or password";
}

}else{

if(users.find(u => u.username === username)){
document.getElementById("error").innerText="Username already exists";
return;
}

users.push({username,password});
localStorage.setItem("users", JSON.stringify(users));

document.getElementById("error").innerText="Account created! You can login now.";
toggleForm();
}
}

</script>

</body>
</html>