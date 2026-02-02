<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Form</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card shadow p-4">
        <h3 class="mb-4 text-center">User Information</h3>

        <form action="/addUser" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Username -->
            <div class="mb-3">
                <input type="text"
                       name="username"
                       class="form-control @error('username') is-invalid @enderror"
                       placeholder="Enter your name"
                       value="{{ old('username') }}"
                       required>

                @error('username')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-3">
                <input type="email"
                       name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="Enter your email"
                       value="{{ old('email') }}"
                       required>

                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Skills -->
            <div class="mb-3">
                <h5>Skills</h5>

                @php
                    $oldSkills = old('skills', []);
                @endphp

                @foreach (['PHP', 'Node', 'Python'] as $skill)
                    <div class="form-check">
                        <input class="form-check-input"
                               type="checkbox"
                               name="skills[]"
                               value="{{ $skill }}"
                               {{ in_array($skill, $oldSkills) ? 'checked' : '' }}>
                        <label class="form-check-label">{{ $skill }}</label>
                    </div>
                @endforeach

                @error('skills')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Gender -->
            <div class="mb-3">
                <h5>Gender</h5>

                @foreach (['male' => 'Male', 'female' => 'Female'] as $value => $label)
                    <div class="form-check">
                        <input class="form-check-input"
                               type="radio"
                               name="gender"
                               value="{{ $value }}"
                               {{ old('gender') == $value ? 'checked' : '' }}>
                        <label class="form-check-label">{{ $label }}</label>
                    </div>
                @endforeach

                @error('gender')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- City -->
            <div class="mb-3">
                <h5>City</h5>
                <select name="city"
                        class="form-select @error('city') is-invalid @enderror"
                        required>
                    <option value="">Select City</option>
                    @foreach (['newyork'=>'New York','losangeles'=>'Los Angeles','chicago'=>'Chicago','houston'=>'Houston'] as $key => $city)
                        <option value="{{ $key }}" {{ old('city') == $key ? 'selected' : '' }}>
                            {{ $city }}
                        </option>
                    @endforeach
                </select>

                @error('city')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Age -->
            <div class="mb-3">
                <h5>Age</h5>
                <input type="number"
                       name="age"
                       class="form-control @error('age') is-invalid @enderror"
                       min="18" max="100"
                       value="{{ old('age') }}"
                       required>

                @error('age')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Profile Image -->
            <div class="mb-4">
                <h5>Profile Image</h5>
                <input type="file"
                       name="profile_image"
                       class="form-control @error('profile_image') is-invalid @enderror"
                       accept="image/*"
                       required>

                @error('profile_image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Submit -->
            <div class="text-center">
                <button type="submit" class="btn btn-primary px-5">
                    Submit
                </button>
            </div>

        </form>
    </div>
</div>

</body>
</html>
