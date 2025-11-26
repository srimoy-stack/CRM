<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'CRM Assignment' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- GLOBAL CRM UI STYLES --}}
    <style>
        :root {
            --primary: #1e88e5;
            --primary-dark: #0d47a1;
            --accent: #3949ab;
            --danger: #e53935;
            --dark: #1e2a45;
            --light-bg: #f4f6f9;
            --text: #333;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: var(--light-bg);
            color: var(--text);
        }

        /* NAVBAR */
        .navbar {
            background: var(--dark);
            padding: 14px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.15);
        }

        .nav-left {
            font-size: 20px;
            font-weight: 700;
        }

        .nav-links {
            display: flex;
            gap: 22px;
            align-items: center;
        }

        .nav-links a {
            color: #dfe6f2;
            text-decoration: none;
            font-size: 15px;
            padding: 6px 10px;
            border-radius: 4px;
            transition: 0.2s;
        }

        .nav-links a:hover {
            background: rgba(255,255,255,0.15);
        }

        .nav-active {
            background: var(--primary);
            color: #fff !important;
        }

        /* PROFILE DROPDOWN */
        .profile-menu {
            position: relative;
            cursor: pointer;
            font-weight: 500;
            margin-left: 22px;
        }

        .profile-name {
            padding: 6px 12px;
            background: rgba(255,255,255,0.15);
            border-radius: 4px;
        }

        .profile-dropdown {
            position: absolute;
            right: 0;
            top: 40px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 6px;
            display: none;
            min-width: 160px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.2);
            z-index: 100;
        }

        .profile-dropdown form button {
            background: none;
            border: none;
            padding: 10px 16px;
            text-align: left;
            width: 100%;
            cursor: pointer;
            font-size: 14px;
            color: var(--text);
        }

        .profile-dropdown form button:hover {
            background: #f0f0f0;
        }

        /* CONTAINER */
        .container {
            width: 95%;
            max-width: 1150px;
            margin: 28px auto;
            background: white;
            padding: 28px;
            border-radius: 8px;
            box-shadow: 0 2px 7px rgba(0,0,0,0.08);
        }

        /* FORM ELEMENTS */
        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccd4e0;
            margin-top: 5px;
            border-radius: 5px;
            font-size: 14px;
        }

        .form-group { margin-bottom: 18px; }

        /* TABLES */
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
        }

        .table th {
            background: #eef1f5;
            text-align: left;
            font-weight: 600;
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        .table td {
            padding: 12px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
        }

        .table tr:hover {
            background: #fafafa;
        }
    </style>
</head>

<body>

    {{-- NAVIGATION BAR --}}
    <div class="navbar">

        <div class="nav-left">
            <a href="{{ route('dashboard') }}" style="color:white;text-decoration:none;">CRM Assignment</a>
        </div>

        <div style="display:flex;align-items:center;gap:25px;">

            <div class="nav-links">
                <a href="{{ route('contacts.index') }}"
                   class="{{ request()->routeIs('contacts.index') ? 'nav-active' : '' }}">
                    Contacts
                </a>

                <a href="{{ route('contacts.create') }}"
                   class="{{ request()->routeIs('contacts.create') ? 'nav-active' : '' }}">
                    + Add Contact
                </a>

                <a href="{{ route('contacts.merge.page') }}"
                   class="{{ request()->routeIs('contacts.merge.page') ? 'nav-active' : '' }}">
                    Merge Contacts
                </a>

                <a href="{{ route('custom-fields.index') }}"
                   class="{{ request()->routeIs('custom-fields.index') ? 'nav-active' : '' }}">
                    Custom Fields
                </a>
            </div>

            {{-- PROFILE + LOGOUT DROPDOWN --}}
            <div class="profile-menu" onclick="toggleProfileMenu()">
                <div class="profile-name">
                    {{ auth()->user()->name ?? 'User' }}
                </div>

                <div class="profile-dropdown" id="profileMenu">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                </div>
            </div>

        </div>

    </div>

    {{-- MAIN CONTENT --}}
    <div class="container">
        @yield('content')
    </div>

    <script>
        function toggleProfileMenu() {
            const menu = document.getElementById('profileMenu');
            menu.style.display = (menu.style.display === "block") ? "none" : "block";
        }

        document.addEventListener("click", function(e) {
            if (!e.target.closest(".profile-menu")) {
                document.getElementById("profileMenu").style.display = "none";
            }
        });
    </script>

</body>
</html>
