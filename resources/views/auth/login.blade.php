<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - {{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .login-container { 
            width: 100%; 
            max-width: 450px; 
        }
        .login-card { 
            background: white; 
            border-radius: 1.5rem; 
            padding: 3rem 2.5rem; 
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .logo-section { 
            text-align: center; 
            margin-bottom: 2rem; 
        }
        .logo-icon { 
            width: 80px; 
            height: 80px; 
            margin: 0 auto 1rem; 
            background: linear-gradient(135deg, #c9a050 0%, #d4af37 50%, #f4d03f 100%); 
            border-radius: 1rem; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            color: #1a1a2e; 
            font-size: 2rem;
            box-shadow: 0 8px 32px rgba(212, 175, 55, 0.4);
        }
        .logo-text { 
            font-size: 1.5rem; 
            font-weight: 700; 
            color: #344767; 
            margin-bottom: 0.5rem; 
        }
        .logo-subtitle { 
            font-size: 0.875rem; 
            color: #666; 
        }
        .form-group { 
            margin-bottom: 1.5rem; 
        }
        .form-label { 
            display: block; 
            font-size: 0.875rem; 
            font-weight: 600; 
            color: #344767; 
            margin-bottom: 0.5rem; 
        }
        .form-input { 
            width: 100%; 
            padding: 0.75rem 1rem; 
            border: 1px solid #e0e0e0; 
            border-radius: 0.5rem; 
            font-size: 0.875rem; 
            transition: all 0.3s;
            font-family: 'Inter', sans-serif;
        }
        .form-input:focus { 
            outline: none; 
            border-color: #d4af37; 
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1); 
        }
        .checkbox-group { 
            display: flex; 
            align-items: center; 
            gap: 0.5rem; 
            margin-bottom: 1.5rem; 
        }
        .checkbox-group label { 
            font-size: 0.875rem; 
            color: #666; 
            cursor: pointer; 
        }
        .btn-primary { 
            width: 100%; 
            padding: 0.875rem; 
            background: linear-gradient(135deg, #c9a050 0%, #d4af37 50%, #f4d03f 100%); 
            color: #1a1a2e; 
            border: none; 
            border-radius: 0.5rem; 
            font-weight: 600; 
            font-size: 0.875rem; 
            cursor: pointer; 
            transition: all 0.3s;
            box-shadow: 0 4px 20px rgba(212, 175, 55, 0.4);
        }
        .btn-primary:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 8px 32px rgba(212, 175, 55, 0.6); 
        }
        .divider { 
            display: flex; 
            align-items: center; 
            gap: 1rem; 
            margin: 1.5rem 0; 
        }
        .divider-line { 
            flex: 1; 
            height: 1px; 
            background: #e0e0e0; 
        }
        .divider-text { 
            font-size: 0.75rem; 
            color: #999; 
            text-transform: uppercase; 
        }
        .btn-microsoft { 
            width: 100%; 
            padding: 0.875rem; 
            background: white; 
            color: #344767; 
            border: 1px solid #e0e0e0; 
            border-radius: 0.5rem; 
            font-weight: 600; 
            font-size: 0.875rem; 
            cursor: pointer; 
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            text-decoration: none;
        }
        .btn-microsoft:hover { 
            background: #f8f9fa; 
            border-color: #c0c0c0; 
        }
        .microsoft-icon { 
            width: 20px; 
            height: 20px; 
            display: flex;
        }
        .error-message { 
            background: #fee; 
            color: #c33; 
            padding: 0.75rem 1rem; 
            border-radius: 0.5rem; 
            font-size: 0.875rem; 
            margin-bottom: 1.5rem;
            border-left: 4px solid #c33;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="logo-section">
                <div class="logo-icon">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div class="logo-text">NIGMAGRID INDONESIA</div>
                <div class="logo-subtitle">Silakan masuk ke akun Anda</div>
            </div>

            @if ($errors->any())
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ url('/login') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input name="email" type="email" value="{{ old('email') }}" required autofocus class="form-input" placeholder="nama@email.com">
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input name="password" type="password" required class="form-input" placeholder="Masukkan password">
                </div>

                <div class="checkbox-group">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Ingat saya</label>
                </div>

                <button type="submit" class="btn-primary">
                    <i class="fas fa-sign-in-alt"></i> Masuk
                </button>
            </form>

            <div class="divider">
                <div class="divider-line"></div>
                <span class="divider-text">atau</span>
                <div class="divider-line"></div>
            </div>

            <a href="{{ url('/auth/redirect/microsoft') }}" class="btn-microsoft">
                <svg class="microsoft-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 23 23">
                    <path fill="#f3f3f3" d="M0 0h23v23H0z"/>
                    <path fill="#f35325" d="M1 1h10v10H1z"/>
                    <path fill="#81bc06" d="M12 1h10v10H12z"/>
                    <path fill="#05a6f0" d="M1 12h10v10H1z"/>
                    <path fill="#ffba08" d="M12 12h10v10H12z"/>
                </svg>
                <span>Masuk dengan Microsoft</span>
            </a>
        </div>
    </div>
</body>
</html>
