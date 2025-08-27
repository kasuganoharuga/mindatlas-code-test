<?php ?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Course Report</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
  <h1>Course Enrolment Report</h1>
  <table class="table table-striped" id="tbl">
    <thead><tr><th>ID</th><th>User</th><th>Course</th><th>Status</th><th>Created</th></tr></thead>
    <tbody></tbody>
  </table>
  <button class="btn btn-sm btn-primary" id="prev">Prev</button>
  <button class="btn btn-sm btn-primary" id="next">Next</button>
  <span id="meta"></span>
</div>

<script>
let page=1;
async function load(){
  const res=await fetch(`/api/enrollments.php?page=${page}`);
  const data=await res.json();
  let html='';
  data.rows.forEach(r=>{
    html+=`<tr><td>${r.id}</td><td>${r.user_name}</td><td>${r.course}</td><td>${r.status}</td><td>${r.created_at}</td></tr>`;
  });
  document.querySelector('#tbl tbody').innerHTML=html;
  document.getElementById('meta').textContent=`Page ${data.page}, total ${data.total}`;
}
document.getElementById('prev').onclick=()=>{if(page>1){page--;load();}};
document.getElementById('next').onclick=()=>{page++;load();};
load();
</script>
</body>
</html>
