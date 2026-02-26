<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inventory Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{margin:0;background:#f4f6f9;}
.sidebar{
width:250px;height:100vh;position:fixed;
background:#ff4757;padding-top:20px;
}
.sidebar h3{color:white;text-align:center;margin-bottom:30px;}
.sidebar a{
display:block;padding:12px 20px;
color:white;text-decoration:none;transition:.3s;
}
.sidebar a:hover{background:#e84118;padding-left:25px;}
.sidebar .active{background:#c23616;}
.topbar{
margin-left:250px;background:white;
padding:15px 20px;display:flex;
justify-content:space-between;
box-shadow:0 2px 5px rgba(0,0,0,0.1);
}
.main-content{margin-left:250px;padding:30px;}
.card-box{border:none;border-radius:10px;
box-shadow:0 4px 10px rgba(0,0,0,0.1);}
.good-badge{background:#2ed573;}
.damaged-badge{background:#ff4757;}
.repair-badge{background:#ffa502;}
</style>
</head>

<body>

<script>
if(localStorage.getItem("isLoggedIn")!=="true"){
window.location.href="index.html";
}
</script>

<div class="sidebar">
<h3>Inventory System</h3>
<a href="#" class="active" onclick="filterCategory('All',this)">ALL</a>
<a href="#" onclick="filterCategory('Monitor',this)">MONITOR</a>
<a href="#" onclick="filterCategory('CPU',this)">CPU</a>
<a href="#" onclick="filterCategory('Mouse',this)">MOUSE</a>
<a href="#" onclick="filterCategory('Keyboard',this)">KEYBOARD</a>
</div>

<div class="topbar">
<input type="text" id="searchInput" class="form-control w-25" placeholder="Search..." onkeyup="searchTable()">
<div>

<span class="me-3 fw-bold" id="welcomeUser"></span>

</div>
</div>

<div class="main-content">

<div class="row g-4">

<div class="col-md-3">
<div class="card card-box p-3">
<h4 id="totalCount">0</h4>
<p id="categoryTitle">ALL ITEMS</p>
</div>
</div>

<div class="col-md-3">
<div class="card card-box p-3">
<h4 id="goodCount">0</h4>
<p>GOOD</p>
</div>
</div>

<div class="col-md-3">
<div class="card card-box p-3">
<h4 id="damagedCount">0</h4>
<p>DAMAGED COUNT</p>
</div>
</div>

<div class="col-md-3">
<div class="card card-box p-3">
<h4 id="repairCount">0</h4>
<p>UNDER REPAIR</p>
</div>
</div>

</div>

<div class="card shadow mt-5">
<div class="card-header"><h5>Status</h5></div>
<div class="card-body">

<table class="table table-bordered" id="statusTable">
<thead>
<tr>
<th><input type="checkbox" onclick="toggleAll(this)"></th>
<th>#</th>
<th>Name</th>
<th>Brand</th>
<th>Asset ID</th>
<th>Status</th>
<th>Category</th>
</tr>
</thead>
<tbody></tbody>
</table>

<button class="btn btn-dark mt-3" onclick="deleteSelected()">Delete Selected</button>
<button class="btn btn-danger mt-3 ms-2" data-bs-toggle="modal" data-bs-target="#addModal">Add Item</button>

</div>
</div>
</div>

<!-- ADD MODAL -->
<div class="modal fade" id="addModal">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header bg-danger text-white">
<h5>Add Item</h5>
<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">

<select id="addCategory" class="form-control mb-2">
<option>Monitor</option>
<option>CPU</option>
<option>Mouse</option>
<option>Keyboard</option>
</select>

<input id="addName" class="form-control mb-2" placeholder="Name">
<input id="addBrand" class="form-control mb-2" placeholder="Brand">
<input id="addAsset" class="form-control mb-2" placeholder="Asset ID">

<select id="addStatus" class="form-control mb-2">
<option>Good</option>
<option>Damaged</option>
<option>Under Repair</option>
</select>

<button class="btn btn-success w-100" onclick="addItem()">Add</button>

</div>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>

document.getElementById("welcomeUser").innerText =
"Welcome, " + localStorage.getItem("currentUser");

let currentCategory="All";

function logout(){
localStorage.removeItem("isLoggedIn");
localStorage.removeItem("currentUser");
window.location.href="index.html";
}

function refreshPage(){
location.reload();
}

function updateCounts(){
let rows=document.querySelectorAll("#statusTable tbody tr");
let total=0,good=0,damaged=0,repair=0;

rows.forEach(row=>{
if(currentCategory==="All"||row.cells[6].innerText===currentCategory){
row.style.display="";
total++;

let status=row.cells[5].innerText;

if(status==="Good") good++;
if(status==="Damaged") damaged++;
if(status==="Under Repair") repair++;

}else{
row.style.display="none";
}
});

totalCount.innerText=total;
goodCount.innerText=good;
damagedCount.innerText=damaged;
repairCount.innerText=repair;

renumberRows();
}

function renumberRows(){
let count=1;
document.querySelectorAll("#statusTable tbody tr").forEach(row=>{
if(row.style.display!=="none"){
row.cells[1].innerText=count++;
}
});
}

function filterCategory(cat,el){
currentCategory=cat;
document.querySelectorAll(".sidebar a").forEach(a=>a.classList.remove("active"));
el.classList.add("active");
categoryTitle.innerText=cat==="All"?"ALL ITEMS":cat.toUpperCase();
updateCounts();
}

function addItem(){

let statusValue = addStatus.value;
let badgeClass="good-badge";

if(statusValue==="Damaged") badgeClass="damaged-badge";
if(statusValue==="Under Repair") badgeClass="repair-badge";

let row=`
<tr>
<td><input type="checkbox" class="rowCheck"></td>
<td></td>
<td>${addName.value}</td>
<td>${addBrand.value}</td>
<td>${addAsset.value}</td>
<td><span class="badge ${badgeClass}">${statusValue}</span></td>
<td>${addCategory.value}</td>
</tr>`;

statusTable.querySelector("tbody").insertAdjacentHTML("beforeend",row);

bootstrap.Modal.getInstance(addModal).hide();

updateCounts();
}

function deleteSelected(){
document.querySelectorAll(".rowCheck:checked").forEach(c=>c.closest("tr").remove());
updateCounts();
}

function toggleAll(src){
document.querySelectorAll(".rowCheck").forEach(c=>c.checked=src.checked);
}

function searchTable(){
let input=searchInput.value.toLowerCase();
document.querySelectorAll("#statusTable tbody tr").forEach(row=>{
let name=row.cells[2].innerText.toLowerCase();
let brand=row.cells[3].innerText.toLowerCase();
row.style.display=(name.includes(input)||brand.includes(input))?"":"none";
});
}

updateCounts();

</script>

</body>
</html>