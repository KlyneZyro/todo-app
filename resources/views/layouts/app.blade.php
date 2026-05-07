<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TaskFlow') — Laravel Todo App</title>

    {{-- Tailwind CSS from CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Google Fonts: Syne for headers, DM Sans for body --}}
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    {{-- Font Awesome for icons --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        /* ==========================================
           GLOBAL STYLES & CUSTOM PROPERTIES
        ========================================== */
        :root {
            --bg-dark: #0a0a0f;
            --bg-card: #12121a;
            --bg-card2: #1a1a27;
            --accent: #7c3aed;
            --accent-light: #a855f7;
            --accent-glow: rgba(124, 58, 237, 0.4);
            --text-primary: #f1f5f9;
            --text-muted: #64748b;
            --border: rgba(255,255,255,0.07);
            --todo-color: #3b82f6;
            --progress-color: #f59e0b;
            --completed-color: #10b981;
            --submitted-color: #8b5cf6;
            --low-color: #10b981;
            --medium-color: #f59e0b;
            --high-color: #ef4444;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-primary);
            min-height: 100vh;
            /* Subtle grid background pattern */
            background-image:
                linear-gradient(rgba(124,58,237,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(124,58,237,0.03) 1px, transparent 1px);
            background-size: 50px 50px;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Syne', sans-serif;
        }

        /* ==========================================
           SIDEBAR NAVIGATION
        ========================================== */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: 260px;
            background: var(--bg-card);
            border-right: 1px solid var(--border);
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            z-index: 100;
            /* Glassmorphism effect */
            backdrop-filter: blur(20px);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 8px;
            margin-bottom: 36px;
        }

        .logo-icon {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, var(--accent), var(--accent-light));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            box-shadow: 0 0 20px var(--accent-glow);
        }

        .logo-text {
            font-family: 'Syne', sans-serif;
            font-size: 20px;
            font-weight: 800;
            background: linear-gradient(135deg, #fff, var(--accent-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Navigation section label */
        .nav-label {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.15em;
            color: var(--text-muted);
            text-transform: uppercase;
            padding: 0 12px;
            margin-bottom: 8px;
            margin-top: 16px;
        }

        /* Navigation links */
        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 10px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 2px;
            transition: all 0.2s ease;
            position: relative;
        }

        .nav-link:hover {
            background: rgba(255,255,255,0.05);
            color: var(--text-primary);
        }

        /* Active nav link style */
        .nav-link.active {
            background: linear-gradient(135deg, rgba(124,58,237,0.2), rgba(168,85,247,0.1));
            color: var(--accent-light);
            border: 1px solid rgba(124,58,237,0.3);
        }

        .nav-link .nav-icon {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-size: 14px;
            background: rgba(255,255,255,0.05);
            flex-shrink: 0;
        }

        .nav-link.active .nav-icon {
            background: linear-gradient(135deg, var(--accent), var(--accent-light));
            color: white;
        }

        /* Status badge on nav links */
        .nav-badge {
            margin-left: auto;
            background: rgba(255,255,255,0.1);
            color: var(--text-primary);
            font-size: 11px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 20px;
            min-width: 24px;
            text-align: center;
        }

        /* ==========================================
           MAIN CONTENT AREA
        ========================================== */
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            padding: 32px;
        }

        /* ==========================================
           CARDS
        ========================================== */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            transition: border-color 0.2s ease, transform 0.2s ease;
        }

        .card:hover {
            border-color: rgba(124,58,237,0.3);
        }

        /* Stat cards on dashboard */
        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 20px 24px;
            position: relative;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .stat-card::before {
            /* Top accent line */
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--accent-color, var(--accent));
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.4);
        }

        .stat-number {
            font-family: 'Syne', sans-serif;
            font-size: 36px;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 13px;
            color: var(--text-muted);
            font-weight: 500;
        }

        /* ==========================================
           TASK CARDS
        ========================================== */
        .task-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 16px 20px;
            display: flex;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 10px;
            transition: all 0.2s ease;
            position: relative;
            overflow: hidden;
        }

        /* Left accent bar based on priority */
        .task-card::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 3px;
            background: var(--priority-color, var(--accent));
        }

        .task-card:hover {
            border-color: rgba(124,58,237,0.3);
            transform: translateX(4px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }

        /* ==========================================
           STATUS & PRIORITY BADGES
        ========================================== */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.03em;
        }

        .badge-todo      { background: rgba(59,130,246,0.15); color: #60a5fa; border: 1px solid rgba(59,130,246,0.3); }
        .badge-progress  { background: rgba(245,158,11,0.15); color: #fbbf24; border: 1px solid rgba(245,158,11,0.3); }
        .badge-completed { background: rgba(16,185,129,0.15); color: #34d399; border: 1px solid rgba(16,185,129,0.3); }
        .badge-submitted { background: rgba(139,92,246,0.15); color: #a78bfa; border: 1px solid rgba(139,92,246,0.3); }

        .badge-low    { background: rgba(16,185,129,0.15); color: #34d399; border: 1px solid rgba(16,185,129,0.3); }
        .badge-medium { background: rgba(245,158,11,0.15); color: #fbbf24; border: 1px solid rgba(245,158,11,0.3); }
        .badge-high   { background: rgba(239,68,68,0.15);  color: #f87171; border: 1px solid rgba(239,68,68,0.3); }
        .badge-overdue { background: rgba(239,68,68,0.2);  color: #f87171; border: 1px solid rgba(239,68,68,0.4); }

        /* ==========================================
           BUTTONS
        ========================================== */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            border: none;
            transition: all 0.2s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent), var(--accent-light));
            color: white;
            box-shadow: 0 4px 15px var(--accent-glow);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px var(--accent-glow);
        }

        .btn-ghost {
            background: rgba(255,255,255,0.05);
            color: var(--text-primary);
            border: 1px solid var(--border);
        }

        .btn-ghost:hover {
            background: rgba(255,255,255,0.1);
        }

        .btn-danger {
            background: rgba(239,68,68,0.1);
            color: #f87171;
            border: 1px solid rgba(239,68,68,0.3);
        }

        .btn-danger:hover {
            background: rgba(239,68,68,0.2);
        }

        .btn-sm { padding: 6px 12px; font-size: 12px; }

        /* ==========================================
           FORM ELEMENTS
        ========================================== */
        .form-group { margin-bottom: 20px; }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .form-control {
            width: 100%;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 12px 16px;
            color: var(--text-primary);
            font-size: 14px;
            font-family: 'DM Sans', sans-serif;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
            outline: none;
        }

        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-glow);
        }

        .form-control option {
            background: #1a1a27;
        }

        /* Error messages from validation */
        .form-error {
            color: #f87171;
            font-size: 12px;
            margin-top: 4px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* ==========================================
           FLASH NOTIFICATIONS
        ========================================== */
        .flash-success {
            background: rgba(16,185,129,0.15);
            border: 1px solid rgba(16,185,129,0.3);
            color: #34d399;
            padding: 14px 20px;
            border-radius: 10px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ==========================================
           PAGE HEADER
        ========================================== */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
        }

        .page-title {
            font-family: 'Syne', sans-serif;
            font-size: 28px;
            font-weight: 800;
            background: linear-gradient(135deg, #fff, rgba(255,255,255,0.6));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* ==========================================
           FILTER TABS
        ========================================== */
        .filter-tabs {
            display: flex;
            gap: 8px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 6px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .filter-tab {
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .filter-tab:hover {
            color: var(--text-primary);
            background: rgba(255,255,255,0.05);
        }

        .filter-tab.active {
            background: linear-gradient(135deg, var(--accent), var(--accent-light));
            color: white;
        }

        /* ==========================================
           ANIMATIONS
        ========================================== */
        /* Fade in animation for task cards */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .animate-in {
            animation: fadeInUp 0.4s ease forwards;
        }

        /* Stagger animation delay for list items */
        .stagger-1 { animation-delay: 0.05s; }
        .stagger-2 { animation-delay: 0.10s; }
        .stagger-3 { animation-delay: 0.15s; }
        .stagger-4 { animation-delay: 0.20s; }
        .stagger-5 { animation-delay: 0.25s; }

        /* Glow pulse on the logo */
        @keyframes glowPulse {
            0%, 100% { box-shadow: 0 0 20px var(--accent-glow); }
            50% { box-shadow: 0 0 35px rgba(124,58,237,0.7); }
        }

        .logo-icon { animation: glowPulse 3s ease infinite; }

        /* ==========================================
           SCROLLBAR STYLING
        ========================================== */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg-dark); }
        ::-webkit-scrollbar-thumb { background: rgba(124,58,237,0.4); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--accent); }

        /* ==========================================
           EMPTY STATE
        ========================================== */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-muted);
        }
        .empty-state-icon { font-size: 48px; margin-bottom: 16px; opacity: 0.4; }
        .empty-state-title { font-family: 'Syne', sans-serif; font-size: 18px; font-weight: 700; margin-bottom: 8px; color: var(--text-primary); }
    </style>
</head>
<body>

    {{-- ===== SIDEBAR ===== --}}
    <aside class="sidebar">
        <div class="logo">
            <div class="logo-icon">⚡</div>
            <span class="logo-text">TaskFlow</span>
        </div>

        {{-- MAIN NAVIGATION --}}
        <span class="nav-label">Main</span>

        <a href="{{ route('home') }}"
           class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
            <span class="nav-icon"><i class="fas fa-home"></i></span>
            Dashboard
        </a>

        {{-- TASKS SECTION --}}
        <span class="nav-label">Tasks</span>

        <a href="{{ route('tasks.index') }}"
           class="nav-link {{ request()->routeIs('tasks.*') && !request('status') ? 'active' : '' }}">
            <span class="nav-icon"><i class="fas fa-list-check"></i></span>
            All Tasks
        </a>

        <a href="{{ route('tasks.index', ['status' => 'todo']) }}"
           class="nav-link {{ request('status') === 'todo' ? 'active' : '' }}">
            <span class="nav-icon"><i class="fas fa-circle-dot"></i></span>
            To Do
            <span class="nav-badge">{{ \App\Models\Task::where('status','todo')->count() }}</span>
        </a>

        <a href="{{ route('tasks.index', ['status' => 'in_progress']) }}"
           class="nav-link {{ request('status') === 'in_progress' ? 'active' : '' }}">
            <span class="nav-icon"><i class="fas fa-spinner"></i></span>
            In Progress
            <span class="nav-badge">{{ \App\Models\Task::where('status','in_progress')->count() }}</span>
        </a>

        <a href="{{ route('tasks.index', ['status' => 'completed']) }}"
           class="nav-link {{ request('status') === 'completed' ? 'active' : '' }}">
            <span class="nav-icon"><i class="fas fa-circle-check"></i></span>
            Completed
            <span class="nav-badge">{{ \App\Models\Task::where('status','completed')->count() }}</span>
        </a>

        <a href="{{ route('tasks.index', ['status' => 'submitted']) }}"
           class="nav-link {{ request('status') === 'submitted' ? 'active' : '' }}">
            <span class="nav-icon"><i class="fas fa-paper-plane"></i></span>
            Submitted
            <span class="nav-badge">{{ \App\Models\Task::where('status','submitted')->count() }}</span>
        </a>

        {{-- SETTINGS SECTION --}}
        <span class="nav-label">Settings</span>

        <a href="{{ route('categories.index') }}"
           class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="fas fa-tags"></i></span>
            Manage Lists
        </a>

        {{-- Add Task button at bottom --}}
        <div style="margin-top: auto; padding-top: 16px;">
            <a href="{{ route('tasks.create') }}" class="btn btn-primary" style="width: 100%; justify-content: center;">
                <i class="fas fa-plus"></i> Add Task
            </a>
        </div>
    </aside>

    {{-- ===== MAIN CONTENT ===== --}}
    <main class="main-content">

        {{-- Flash notification (shows success messages from redirect) --}}
        @if(session('success'))
            <div class="flash-success">
                <i class="fas fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- @yield() is a placeholder — child views fill this in --}}
        @yield('content')
    </main>

</body>
</html>
