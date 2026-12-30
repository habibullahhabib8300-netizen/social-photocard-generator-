<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php($siteName = \App\Models\Setting::where('key', 'site_name')->value('value') ?: 'Photo Card Studio')
    <title>{{ $siteName }}</title>
    <style>
        :root{--ink:#171717;--accent:#ff5c35;--paper:#f7f3ed;--line:#ded8cf}*{box-sizing:border-box}body{margin:0;font-family:Arial,sans-serif;color:var(--ink);background:var(--paper)}a{color:inherit;text-decoration:none}.nav{display:flex;justify-content:space-between;align-items:center;padding:18px 5vw;border-bottom:1px solid var(--line);background:#fff}.brand{font-size:22px;font-weight:900}.navlinks{display:flex;gap:18px;align-items:center}.btn,.button{display:inline-block;border:0;border-radius:10px;background:var(--accent);color:#fff;padding:12px 18px;font-weight:bold;cursor:pointer}.btn.secondary{background:#fff;color:var(--ink);border:1px solid var(--line)}.container{max-width:1180px;margin:auto;padding:48px 24px}.hero{display:grid;grid-template-columns:1.2fr .8fr;gap:40px;align-items:center}.hero h1{font-size:clamp(42px,7vw,86px);line-height:.92;margin:0}.hero p{font-size:20px;line-height:1.5}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:24px}.card{background:#fff;border:1px solid var(--line);border-radius:18px;overflow:hidden}.card img{width:100%;aspect-ratio:1;object-fit:cover}.card-body{padding:18px}.card h3{margin:0 0 10px}.form{max-width:520px;margin:auto;background:#fff;border:1px solid var(--line);padding:32px;border-radius:18px}.form label{display:block;font-weight:bold;margin-top:18px}.form input,.form select,.form textarea{width:100%;padding:12px;border:1px solid #bbb;border-radius:8px;margin-top:6px}.alert{padding:12px;border-radius:8px;background:#e8f8e8;margin:15px 0}.error{color:#b00020}.footer{text-align:center;padding:40px;color:#666}.generator{display:grid;grid-template-columns:minmax(300px,1fr) 380px;gap:30px}.preview{background:#ddd;border-radius:18px;overflow:hidden}.preview canvas{width:100%;display:block}.panel{background:#fff;border:1px solid var(--line);border-radius:18px;padding:24px}.panel label{display:block;font-weight:bold;margin-top:18px}.panel input,.panel select{width:100%;padding:11px;border:1px solid #bbb;border-radius:8px;margin-top:6px}.table{width:100%;border-collapse:collapse;background:#fff}.table th,.table td{padding:12px;border-bottom:1px solid var(--line);text-align:left}.admin-nav{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:30px}.admin-nav a{padding:10px 14px;background:#fff;border:1px solid var(--line);border-radius:8px}.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:20px}.stat{background:#fff;border:1px solid var(--line);border-radius:14px;padding:24px;font-size:28px;font-weight:bold}.stat span{display:block;font-size:14px;font-weight:normal;color:#666}@media(max-width:800px){.hero,.generator{grid-template-columns:1fr}.hero h1{font-size:52px}.navlinks{gap:8px}.container{padding:30px 16px}}
    </style>
</head>
<body>
    <nav class="nav">
        <a class="brand" href="{{ route('home') }}">{{ strtoupper($siteName) }}</a>
        <div class="navlinks">
            @auth
                <span>{{ auth()->user()->name }}</span>
                @if(auth()->user()->is_admin)<a href="{{ route('admin.dashboard') }}">Admin</a>@endif
                <form method="POST" action="{{ route('logout') }}" style="display:inline">@csrf<button class="btn secondary">Logout</button></form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a class="btn" href="{{ route('register') }}">Create account</a>
            @endauth
        </div>
    </nav>
    @if(session('success'))<div class="container" style="padding-bottom:0"><div class="alert">{{ session('success') }}</div></div>@endif
    @yield('content')
    <footer class="footer">Photo Card Studio · Create, customize, download.</footer>
</body>
</html>
