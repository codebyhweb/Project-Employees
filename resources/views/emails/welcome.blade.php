<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
</head>
<body>
    <h1>Welcome, {{ $employee->name }}!</h1>
    <p>You have been added to the project: {{ $employee->project->name }}.</p>
    <p>We are excited to have you on board.</p>
</body>
</html>
