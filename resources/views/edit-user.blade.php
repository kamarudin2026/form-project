<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">
        <h3 class="text-center mb-4">Edit User</h3>

        <form action="{{ url('update-user/'.$user->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Username -->
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" value="{{ $user->username }}" class="form-control" required>
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ $user->email }}" class="form-control" required>
            </div>

            <!-- Skills -->
            <div class="mb-3">
                <label class="form-label">Skills</label><br>
                @php $skills = explode(',', $user->skills); @endphp

                @foreach(['PHP','Node','Python'] as $skill)
                    <div class="form-check form-check-inline">
                        <input class="form-check-input"
                               type="checkbox"
                               name="skills[]"
                               value="{{ $skill }}"
                               {{ in_array($skill, $skills) ? 'checked' : '' }}>
                        <label class="form-check-label">{{ $skill }}</label>
                    </div>
                @endforeach
            </div>

            <!-- Gender -->
            <div class="mb-3">
                <label class="form-label">Gender</label><br>
                <input type="radio" name="gender" value="male" {{ $user->gender=='male'?'checked':'' }}> Male
                <input type="radio" name="gender" value="female" {{ $user->gender=='female'?'checked':'' }}> Female
            </div>

            <!-- City -->
            <div class="mb-3">
                <label class="form-label">City</label>
                <select name="city" class="form-select">
                    @foreach(['losangeles','chicago','newyork'] as $city)
                        <option value="{{ $city }}" {{ $user->city==$city?'selected':'' }}>
                            {{ ucfirst($city) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Age -->
            <div class="mb-3">
                <label class="form-label">Age</label>
                <input type="number" name="age" value="{{ $user->age }}" class="form-control">
            </div>

            <!-- Image -->
            <div class="mb-3">
                <label class="form-label">Profile Image</label><br>
                <img src="{{ asset('storage/uploads/'.$user->profile_image) }}"
                     width="80" class="rounded-circle mb-2"><br>
                <input type="file" name="profile_image" class="form-control">
            </div>

            <!-- Buttons -->
            <div class="text-center">
                <button class="btn btn-success px-4">Update</button>
                <a href="/user-data" class="btn btn-secondary px-4">Cancel</a>
            </div>

        </form>
    </div>
</div>

</body>
</html>
