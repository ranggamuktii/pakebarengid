<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin Access Token</title>
    <style>
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            background: #f7fafc;
            color: #0f172a
        }

        .card {
            background: white;
            padding: 24px;
            border-radius: 8px;
            box-shadow: 0 6px 18px rgba(2, 6, 23, 0.08);
            width: 360px
        }

        input[type=text] {
            width: 100%;
            padding: 8px 10px;
            margin: 8px 0;
            border: 1px solid #e2e8f0;
            border-radius: 6px
        }

        button {
            background: #2563eb;
            color: white;
            padding: 8px 12px;
            border-radius: 6px;
            border: none
        }

        .error {
            color: #b91c1c;
            font-size: 13px
        }
    </style>
</head>

<body>
    <div class="card">
        <h2>Admin access token</h2>
        <p>Masukkan token akses admin untuk melanjutkan.</p>

        @if($errors->has('admin_token'))
        <div class="error">{{ $errors->first('admin_token') }}</div>
        @endif

        <form method="POST" action="{{ route('admin.secret.store') }}">
            @csrf
            <input type="text" name="admin_token" placeholder="Admin token">
            <div style="display:flex;justify-content:flex-end;margin-top:10px">
                <button type="submit">Submit</button>
            </div>
        </form>
    </div>
</body>

</html>