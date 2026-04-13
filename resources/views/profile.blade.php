<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Generator</title>
    <style>
        /* Windows 7 Aero Theme CSS */
        body {
            margin: 0;
            padding: 20px;
            background: url('https://upload.wikimedia.org/wikipedia/en/3/32/Windows_7_Harmony.png') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #000;
        }

        .container {
            display: flex;
            gap: 20px;
            max-width: 1200px;
            margin: 0 auto;
            align-items: flex-start;
        }

        .column { flex: 1; }

        /* Aero Window Styling */
        .aero-window {
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.7);
            border-radius: 8px;
            box-shadow: inset 0 0 2px rgba(255,255,255,1), 0 10px 20px rgba(0,0,0,0.4);
            margin-bottom: 20px;
        }

        .aero-titlebar {
            background: linear-gradient(to bottom, rgba(255,255,255,0.8) 0%, rgba(200,200,200,0.4) 40%, rgba(150,150,150,0.3) 50%, rgba(200,200,200,0.5) 100%);
            padding: 6px 12px;
            font-size: 13px;
            font-weight: bold;
            color: #1a1a1a;
            text-shadow: 0 0 5px rgba(255,255,255,0.8);
            border-top-left-radius: 7px;
            border-top-right-radius: 7px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(0,0,0,0.3);
        }

        .aero-controls .btn {
            display: inline-block;
            width: 26px;
            height: 18px;
            border: 1px solid rgba(0,0,0,0.3);
            border-radius: 3px;
            text-align: center;
            line-height: 16px;
            background: linear-gradient(to bottom, #f5f5f5 0%, #d4d4d4 100%);
            cursor: pointer;
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.8);
        }

        .aero-controls .close { background: linear-gradient(to bottom, #faa 0%, #e55 100%); color: white; }

        .aero-content {
            background: #f0f0f0;
            padding: 20px;
            margin: 0 6px 6px 6px;
            border: 1px solid #999;
            box-shadow: inset 0 0 0 1px #fff;
            min-height: 200px;
        }

        /* Forms and Buttons */
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-size: 13px; }
        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 6px;
            border: 1px solid #abadb3;
            border-radius: 2px;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }
        .form-group input:focus, .form-group textarea:focus { outline: 1px solid #3c7fb1; border-color: #3c7fb1; }

        .aero-button {
            background: linear-gradient(to bottom, #f2f2f2 0%, #ebebeb 45%, #dddddd 50%, #cfcfcf 100%);
            border: 1px solid #707070;
            border-radius: 3px;
            padding: 5px 20px;
            font-size: 13px;
            cursor: pointer;
            box-shadow: inset 0 0 1px white, 0 1px 2px rgba(0,0,0,0.1);
        }
        .aero-button:hover { background: linear-gradient(to bottom, #eaf6fd 0%, #d9f0fc 45%, #bee6fd 50%, #a7d9f5 100%); border-color: #3c7fb1; }
        .aero-button.danger { background: linear-gradient(to bottom, #fcebeb 0%, #f7d2d2 45%, #f2b6b6 50%, #eeb8b8 100%); border-color: #b13c3c; }

        .error-text { color: red; font-size: 11px; display: block; margin-top: 3px; }
        .success-msg { background: #dff0d8; color: #3c763d; padding: 10px; border: 1px solid #d6e9c6; margin-bottom: 15px; }

        .profile-card { background: white; border: 1px solid #ccc; padding: 15px; margin-bottom: 15px; box-shadow: 2px 2px 5px rgba(0,0,0,0.1); }
        .profile-card h3 { margin-top: 0; color: #003399; }
        .profile-card p { margin: 5px 0; font-size: 13px; }
    </style>
</head>
<body>

<div class="container">
    <div class="column">
        <x-aero-window title="Personal Profile Generator">

            @if(session('success'))
                <div class="success-msg">{{ session('success') }}</div>
            @endif

            <form action="{{ route('profile.store') }}" method="POST">
                @csrf
                <x-form-input name="name" label="Full Name" />
                <x-form-input name="age" label="Age" type="number" />
                <x-form-input name="program" label="Program/Course" />
                <x-form-input name="email" label="Email Address" type="email" />

                <x-form-input name="gender" label="Gender" type="select-gender" />

                <x-form-input name="hobbies" label="Hobbies (At least 5, comma-separated)" placeholder="e.g. Reading, Coding, Gaming, Swimming, Hiking" />

                <x-form-input name="biography" label="Short Biography" type="textarea" />

                <div style="text-align: right; margin-top: 20px;">
                    <x-aero-button>Add Profile</x-aero-button>
                </div>
            </form>
        </x-aero-window>
    </div>

    <div class="column">
        <x-aero-window title="Saved Profiles">

            <form action="{{ route('profile.clear') }}" method="POST" style="margin-bottom: 15px;">
                @csrf
                <x-aero-button color="danger">Clear All Profiles</x-aero-button>
            </form>

            @if(count($profiles) > 0)
                @foreach($profiles as $profile)
                    <div class="profile-card">
                        <h3>{{ $profile['name'] }}</h3>
                        <p><strong>Age:</strong> {{ $profile['age'] }}</p>
                        <p><strong>Program:</strong> {{ $profile['program'] }}</p>
                        <p><strong>Email:</strong> {{ $profile['email'] }}</p>
                        <p><strong>Gender:</strong> {{ ucfirst($profile['gender']) }}</p>
                        <p><strong>Hobbies:</strong> {{ $profile['hobbies'] }}</p>
                        <p><strong>Biography:</strong> {{ $profile['biography'] }}</p>
                    </div>
                @endforeach
            @else
                <p style="font-style: italic; color: #666;">No profiles saved in session yet.</p>
            @endif

        </x-aero-window>
    </div>
</div>

</body>
</html>
