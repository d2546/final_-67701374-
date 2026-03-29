<!DOCTYPE html>
<html>
<head>
  <title>Member System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>ระบบสมาชิก</h2>

<input type="text" id="member_id" placeholder="รหัส" class="form-control mb-2">
<input type="text" id="fullname" placeholder="ชื่อ" class="form-control mb-2">
<input type="text" id="faculty" placeholder="คณะ" class="form-control mb-2">
<button onclick="addData()" class="btn btn-primary">เพิ่ม</button>

<hr>

<table class="table" id="table">
  <thead>
    <tr>
      <th>ID</th>
      <th>รหัส</th>
      <th>ชื่อ</th>
      <th>คณะ</th>
      <th>จัดการ</th>
    </tr>
  </thead>
  <tbody></tbody>
</table>

<script>
function loadData() {
  fetch('action/member_action.php', {
    method: 'POST',
    body: new URLSearchParams({action: 'read'})
  })
  .then(res => res.json())
  .then(data => {
    let html = '';
    data.forEach(row => {
      html += `
      <tr>
        <td>${row.id}</td>
        <td>${row.member_id}</td>
        <td>${row.fullname}</td>
        <td>${row.faculty}</td>
        <td>
          <button onclick="deleteData(${row.id})" class="btn btn-danger btn-sm">ลบ</button>
        </td>
      </tr>`;
    });
    document.querySelector("#table tbody").innerHTML = html;
  });
}

function addData() {
  fetch('action/member_action.php', {
    method: 'POST',
    body: new URLSearchParams({
      action: 'create',
      member_id: document.getElementById('member_id').value,
      fullname: document.getElementById('fullname').value,
      faculty: document.getElementById('faculty').value
    })
  }).then(() => loadData());
}

function deleteData(id) {
  fetch('action/member_action.php', {
    method: 'POST',
    body: new URLSearchParams({action: 'delete', id: id})
  }).then(() => loadData());
}

loadData();
</script>

</body>
</html>