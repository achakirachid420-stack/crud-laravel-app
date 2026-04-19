<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Logements')</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, -apple-system, sans-serif; background: #f5f5f3; color: #1a1a1a; }

        .navbar {
            background: #fff; border-bottom: 1px solid #e5e5e5;
            padding: 0 2rem; display: flex; align-items: center;
            justify-content: space-between; height: 56px;
        }
        .navbar-brand { font-size: 16px; font-weight: 600; text-decoration: none; color: #1a1a1a; }
        .navbar-brand span { color: #185FA5; }

        .container { max-width: 960px; margin: 2rem auto; padding: 0 1.5rem; }

        .card {
            background: #fff; border: 1px solid #e5e5e5;
            border-radius: 12px; padding: 1.5rem;
        }
        .card-header {
            display: flex; align-items: center;
            justify-content: space-between; margin-bottom: 1.5rem;
        }
        .card-title { font-size: 16px; font-weight: 600; }

        /* Buttons */
        .btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 8px 16px; border-radius: 8px; font-size: 13px;
            font-weight: 500; cursor: pointer; text-decoration: none;
            border: 1px solid #d0d0d0; background: #fff; color: #1a1a1a;
            transition: background 0.15s;
        }
        .btn:hover { background: #f5f5f3; }
        .btn-primary { background: #185FA5; color: #fff; border-color: #185FA5; }
        .btn-primary:hover { background: #0C447C; border-color: #0C447C; }
        .btn-danger { background: #fff0f0; color: #a32d2d; border-color: #f5c1c1; }
        .btn-danger:hover { background: #fce8e8; }
        .btn-sm { padding: 5px 12px; font-size: 12px; }

        /* Search */
        .search-bar { display: flex; gap: 8px; margin-bottom: 1.5rem; }
        .search-bar input {
            flex: 1; padding: 8px 12px; border: 1px solid #d0d0d0;
            border-radius: 8px; font-size: 13px; background: #fafafa; color: #1a1a1a;
        }
        .search-bar input:focus { outline: none; border-color: #185FA5; }

        /* Table */
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th {
            text-align: left; padding: 10px 12px;
            color: #666; font-weight: 500;
            border-bottom: 1px solid #e5e5e5;
        }
        td { padding: 12px; border-bottom: 1px solid #f0f0f0; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #fafafa; }
        .actions { display: flex; gap: 6px; align-items: center; }
        .price { font-weight: 600; }
        .id-cell { color: #aaa; }

        /* Badge */
        .badge {
            display: inline-block; padding: 3px 10px;
            border-radius: 99px; font-size: 11px; font-weight: 500;
            background: #eee; color: #444;
        }

        /* Forms */
        .form-group { margin-bottom: 1.25rem; }
        .form-group label {
            display: block; font-size: 13px;
            font-weight: 500; margin-bottom: 6px; color: #555;
        }
        .form-group input {
            width: 100%; padding: 9px 12px; font-size: 14px;
            border: 1px solid #d0d0d0; border-radius: 8px; background: #fafafa;
            color: #1a1a1a;
        }
        .form-group input:focus { outline: none; border-color: #185FA5; }
        .form-actions { margin-top: 1.5rem; display: flex; gap: 10px; }

        .page-header { margin-bottom: 1.5rem; }
        .page-header h1 { font-size: 20px; font-weight: 600; }
        .page-header p { color: #777; font-size: 13px; margin-top: 4px; }
    </style>
</head>
<body>
    <nav class="navbar">
        <a class="navbar-brand" href="/logements">🏠 <span>Logements</span></a>
        <a class="btn btn-primary btn-sm" href="/ajouter">+ Ajouter</a>
    </nav>
    <div class="container">
        @yield('content')
    </div>
</body>
</html>