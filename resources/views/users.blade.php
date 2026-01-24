<html>
    <body>
        <h1>Registered Users</h1>
        <table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Full Name</th>
                <th>Father's Name</th>
                <th>Actions</th>
            </tr>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->username }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->father_name }}</td>
                    <td>
                        <a href="delete/{{ $user->id }}">Delete</a> | <a href="edit/{{ $user->id }}">Edit</a>
                    </td>
                </tr>
            @endforeach
        </table>
    </body>
</html>