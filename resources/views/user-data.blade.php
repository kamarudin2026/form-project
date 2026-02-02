<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Data</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">

        <h3 class="mb-4 text-center">User Data (From Database)</h3>

        @if(isset($users) && $users->count() > 0)

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Skills</th>
                        <th>Gender</th>
                        <th>City</th>
                        <th>Age</th>
                        <th>Profile Image</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                @foreach($users as $index => $user)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $user->username }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->skills }}</td>
                        <td>{{ ucfirst($user->gender) }}</td>
                        <td>{{ ucfirst($user->city) }}</td>
                        <td>{{ $user->age }}</td>

                        <td>
                            @if($user->profile_image)
                                <img src="{{ asset('storage/uploads/'.$user->profile_image) }}"
                                     width="60" height="60"
                                     class="rounded-circle border">
                            @else
                                <span class="text-muted">No Image</span>
                            @endif
                        </td>

                        <td>
                            <!-- EDIT -->
                            <a href="{{ url('edit-user/'.$user->id) }}"
                               class="btn btn-sm btn-warning mb-1">
                                Edit
                            </a>

                            <!-- DELETE -->
                            <a href="{{ url('delete-user/'.$user->id) }}"
                               onclick="return confirm('Are you sure you want to delete this user?')"
                               class="btn btn-sm btn-danger">
                                Delete
                            </a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        @else
            <div class="alert alert-warning text-center">
                No user data found.
            </div>
        @endif

        <div class="text-center mt-3">
            <a href="{{ url('user-form') }}" class="btn btn-secondary">
                Back to User Form
            </a>
        </div>

    </div>
</div>

</body>
</html>
