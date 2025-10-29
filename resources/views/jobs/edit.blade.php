<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Job</title>
  <style>
    body {
      font-family: "Poppins", sans-serif;
      background-color: #f4f6f9;
      margin: 0;
      padding: 20px;
    }

    .container {
      max-width: 500px;
      margin: 50px auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 20px;
    }

    label {
      display: block;
      font-weight: 600;
      margin-bottom: 6px;
      color: #333;
    }

    input[type="text"],
    input[type="number"] {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 15px;
      outline: none;
      transition: 0.3s;
    }

    input[type="text"]:focus,
    input[type="number"]:focus {
      border-color: #007bff;
      box-shadow: 0 0 5px rgba(0,123,255,0.3);
    }

    select {
      width: 100%;
      padding: 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 15px;
      margin-bottom: 15px;
    }

    .btn {
      display: block;
      width: 100%;
      padding: 10px;
      border: none;
      background-color: #007bff;
      color: white;
      font-size: 16px;
      font-weight: 600;
      border-radius: 6px;
      cursor: pointer;
      transition: 0.3s;
    }

    .btn:hover {
      background-color: #0056b3;
    }

    .cancel-btn {
      background-color: #6c757d;
      margin-top: 10px;
    }

    .cancel-btn:hover {
      background-color: #565e64;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Edit Job Details</h2>
    <form id="editJobForm">
      <label for="title">Job Title</label>
      <input type="text" id="title" name="title" value="Laravel Developer" required>

      <label for="company">Company</label>
      <input type="text" id="company" name="company" value="Hcl teach" required>

      <label for="location">Location</label>
      <input type="text" id="location" name="location" value="Noida" required>

      <label for="type">Job Type</label>
      <select id="type" name="type" required>
        <option value="MNC" selected>MNC</option>
        <option value="Startup">Startup</option>
        <option value="Freelance">Freelance</option>
      </select>

      <label for="salary">Salary (₹)</label>
      <input type="number" id="salary" name="salary" value="20000" required>

      <button type="submit" class="btn">Save Changes</button>
      <button type="button" class="btn cancel-btn" onclick="window.history.back()">Cancel</button>
    </form>
  </div>

  <script>
    document.getElementById("editJobForm").addEventListener("submit", function(e) {
      e.preventDefault();
      alert("Job details updated successfully!");
      // Here you can handle form submission using AJAX or backend route
    });
  </script>

</body>
</html>
