<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Fitness App')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        body {
            display: flex;
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        .sidebar {
            width: 260px;
            height: 100vh;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            color: #94a3b8;
            padding: 24px;
            display: flex;
            flex-direction: column;
            position: fixed;
            left: 0;
            top: 0;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.05);
        }
        .sidebar .brand {
            color: #ffffff;
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-bottom: 32px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar .brand i {
            color: #38bdf8;
            font-size: 1.5rem;
        }
        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex-grow: 1;
        }
        .sidebar a {
            color: #94a3b8;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s ease-in-out;
        }
        /* Hover Effect */
        .sidebar a:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.05);
        }
        /* Style for current active page */
        .sidebar a.active {
            color: #ffffff;
            background-color: #38bdf8;
            box-shadow: 0 4px 12px rgba(56, 189, 248, 0.25);
        }
        .sidebar a i {
            font-size: 1.2rem;
        }
        /* User Profile Section at bottom */
        .sidebar-footer {
            border-top: 1px solid rgba(148, 163, 184, 0.1);
            padding-top: 16px;
            margin-top: auto;
        }
        .user-badge {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #ffffff;
        }
        .user-avatar {
            width: 36px;
            height: 36px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #38bdf8;
            font-weight: bold;
        }
        /* Offsets content so it doesn't hide behind fixed sidebar */
        .content {
            flex-grow: 1;
            margin-left: 260px;
            padding: 40px;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand">
            <i class="bi bi-lightning-charge-fill"></i>
            <span>FITNESS CORE</span>
        </div>
        
        <nav class="sidebar-nav">
            
            <a href="{{ route('branches.table') }}" class="{{ request()->routeIs('branches.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i>
                Branches
            </a><a href="{{ route('trainers.table') }}" class="{{ request()->routeIs('trainers.*') ? 'active' : '' }}">
                <i class="bi bi-person"></i>
                Trainers
            </a>
            </a><a href="{{ route('fitness_classes.table') }}" class="{{ request()->routeIs('fitness_classes.*') ? 'active' : '' }}">
                <i class="bi bi-person"></i>
                Fitness Classes
            </a>
           
                
            
        </nav>
        

        <div class="sidebar-footer">
            <div class="user-badge">
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </div>
                <div class="overflow-hidden">
                    <p class="mb-0 small fw-bold text-truncate">{{ auth()->user()->name ?? 'Guest User' }}</p>
                    
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>