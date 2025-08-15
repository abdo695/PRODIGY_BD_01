<!DOCTYPE html>
<html>
<head>
    <title>Users List</title>
</head>
<body>
    <h1>All Users</h1>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID (UUID)</th>
            <th>Name</th>
            <th>Email</th>
            <th>Age</th>
        </tr>
        @foreach($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->age }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
