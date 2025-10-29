<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jobs List</title>
  <style>
    body {
      font-family: "Poppins", sans-serif;
      background-color: #f4f6f9;
      margin: 0;
      padding: 20px;
    }

    h1 {
      text-align: center;
      color: #333;
    }

    .search-box {
      max-width: 400px;
      margin: 20px auto;
      text-align: center;
    }

    .search-box input {
      width: 100%;
      padding: 10px;
      border: 2px solid #007bff;
      border-radius: 8px;
      font-size: 16px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      background: #fff;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      border-radius: 10px;
      overflow: hidden;
    }

    th, td {
      padding: 12px 15px;
      text-align: left;
      border-bottom: 1px solid #eee;
    }

    th {
      background-color: #007bff;
      color: #fff;
      text-transform: uppercase;
      font-size: 14px;
      letter-spacing: 0.5px;
    }

    tr:hover {
      background-color: #f1f7ff;
    }

    .action-btn {
      background-color: #28a745;
      color: #fff;
      padding: 6px 12px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 14px;
    }

    .action-btn:hover {
      background-color: #218838;
    }

    @media (max-width: 600px) {
      th, td {
        font-size: 12px;
      }
      .search-box input {
        font-size: 14px;
      }
    }
  </style>
</head>
<body>

  <h1>Jobs List</h1>

  <div class="search-box">
    <input type="text" id="searchInput" placeholder="Search by title, company, or location...">
  </div>
<button class="action-btn">Add Jobs</button>    

  <table id="jobsTable">
    <thead>
      <tr>
        <th>Title</th>
        <th>Company</th>
        <th>Location</th>
        <th>Type</th>
        <th>Salary</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($job as $job)
      <tr>
        <td>{{ $job->title }}</td>
        <td>{{ $job->company }}</td>
        <td>{{ $job->location }}</td>
        <td>{{ $job->type }}</td>
        <td>{{ $job->salary }}</td>
        <td><a href="{{ route('jobs.edit', $job->id) }}"><button class="action-btn">Edit</button></a>
        <a href="{{ route('jobs.view', $job->id) }}"><button class="action-btn">View</button></a>
        <a href="{{ route('jobs.delete', $job->id) }}"><button class="action-btn">Delete</button></a>
      </tr>
      @endforeach
    </tbody>
  </table>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    $(document).ready(function() { 
      $("#searchInput").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        console.log(value);
        $("#jobsTable tbody tr").filter(function() {
          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
      });
    });
  </script>

</body>
</html>
