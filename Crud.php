<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Record Management</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">  
  <style>
    body { font-family: Arial, sans-serif; margin: 20px; background: #f4f4f4; color: #ffd700; }
    h1 { text-align: center; }
    .form-container, .table-container {
      background: #800008; padding: 20px; margin-bottom: 20px;
      border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    label { display: block; margin-top: 10px; }
    input { width: 100%; padding: 8px; margin-top: 5px; }
    button { margin-top: 10px; padding: 8px 12px; cursor: pointer; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
    th { background: #eee; }
    .actions button { margin: 0 5px; }
  </style>
</head>
<body>
  <h1>Student Record Management</h1>

  <!-- Create / Update Form -->
  <div class="form-container">
    <h2>Add / Update Student</h2>
    <form id="studentForm">
      <label for="name">Name:</label>
      <input type="text" id="name" required>

      <label for="age">Age:</label>
      <input type="number" id="age" required>

      <label for="course">Course:</label>
      <input type="text" id="course" required>

      <button type="button" class="btn btn-success" onclick="createStudent()">Add Student</button>
      <button type="button" class="btn btn-primary" onclick="updateStudent()">Update Student</button>
      <button type="reset" class="btn btn-secondary">Clear</button>
    </form>
  </div>

  <!-- Student Records Table -->
  <div class="table-container">
    <h2>Student Records</h2>
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>ID</th><th>Name</th><th>Age</th><th>Course</th><th>Actions</th>
        </tr>
      </thead>
      <tbody id="studentTable"></tbody>
    </table>
  </div>

  <script>
    // Global variables
    let students = [];
    let editingId = null;

    // Render table rows
    function renderTable() {
      const tbody = document.getElementById("studentTable");
      tbody.innerHTML = students.map(s => `
        <tr>
          <td>${s.id}</td>
          <td>${s.name}</td>
          <td>${s.age}</td>
          <td>${s.course}</td>
          <td class="actions">
            <button class="btn btn-sm btn-warning" onclick="editStudent(${s.id})">Edit</button>
            <button class="btn btn-sm btn-danger" onclick="deleteStudent(${s.id})">Delete</button>
          </td>
        </tr>
      `).join("");
    }

    // Load students from PHP
    function loadStudents() {
      fetch("students.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ action: "read" })
      })
      .then(res => res.json())
      .then(data => {
        students = data;
        renderTable();
      })
      .catch(err => console.error("Error loading students:", err));
    }

    // Create student
    function createStudent() {
      const data = {
        action: "create",
        name: document.getElementById("name").value.trim(),
        age: document.getElementById("age").value,
        course: document.getElementById("course").value.trim()
      };

      fetch("students.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(data)
      })
      .then(res => res.json())
      .then(response => {
        alert(response.message);
        loadStudents();
        document.getElementById("studentForm").reset();
      })
      .catch(err => console.error("Error creating student:", err));
    }

    // Edit student (populate form)
    function editStudent(id) {
      const student = students.find(s => s.id == id);
      if (!student) return;
      document.getElementById("name").value = student.name;
      document.getElementById("age").value = student.age;
      document.getElementById("course").value = student.course;
      editingId = id;
    }

    // Update student
    function updateStudent() {
      if (!editingId) return alert("Select a student to edit first!");
      const data = {
        action: "update",
        id: editingId,
        name: document.getElementById("name").value.trim(),
        age: document.getElementById("age").value,
        course: document.getElementById("course").value.trim()
      };

      fetch("students.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(data)
      })
      .then(res => res.json())
      .then(response => {
        alert(response.message);
        editingId = null;
        loadStudents();
        document.getElementById("studentForm").reset();
      })
      .catch(err => console.error("Error updating student:", err));
    }

    // Delete student
    function deleteStudent(id) {
      fetch("students.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ action: "delete", id })
      })
      .then(res => res.json())
      .then(response => {
        alert(response.message);
        loadStudents();
      })
      .catch(err => console.error("Error deleting student:", err));
    }

    // Initial load
    loadStudents();
  </script>
</body>
</html>
