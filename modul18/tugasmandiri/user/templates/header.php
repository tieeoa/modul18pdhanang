<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { margin: 0; display: flex; }
        .sidebar {
            width: 220px;
            min-height: 100vh;
            background: #2c3e50;
            color: white;
        }
        .sidebar h4 { padding: 20px 15px; margin: 0; border-bottom: 1px solid #3d5166; }
        .sidebar a {
            display: block;
            padding: 12px 15px;
            color: #ccc;
            text-decoration: none;
        }
        .sidebar a:hover { background: #34495e; color: white; }
        .sidebar a.active { background: #1abc9c; color: white; }
        .main { flex: 1; display: flex; flex-direction: column; min-height: 100vh; }
        .content { flex: 1; padding: 25px; }
    </style>
</head>
<body>