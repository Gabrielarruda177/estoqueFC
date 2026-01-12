<x-guest-layout>
    <style>
        /* --- ESTRUTURA GLOBAL (Anti-Zoom) --- */
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Figtree', sans-serif;
        }

        body {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            min-height: 100vh !important;
            background-color: transparent !important;
            overflow-y: auto !important;
            padding: 20px !important;
        }

        .min-h-screen, .bg-gray-100, .dark\:bg-gray-900 {
            background-color: transparent !important;
            min-height: auto !important;
            padding: 0 !important;
            display: block !important;
            width: 100% !important;
        }
        
        .w-full.sm\:max-w-md {
            max-width: 100% !important;
            width: 100% !important;
            background: transparent !important;
            box-shadow: none !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        /* --- BACKGROUND --- */
        .login-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url("{{ asset('images/background.png') }}") no-repeat center center; 
            background-size: cover;
            z-index: -10;
        }

        .purple-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(46, 16, 101, 0.85), rgba(76, 29, 149, 0.6));
            z-index: -5;
        }

        /* --- CARD DE VIDRO --- */
        .glass-card {
            background: rgba(255, 255, 255, 0.1) !important;
            backdrop-filter: blur(15px) !important;
            -webkit-backdrop-filter: blur(15px) !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.5) !important;
            border-radius: 24px !important;
            padding: 40px !important;
            width: 100% !important;
            max-width: 400px !important;
            margin: 0 auto !important;
            color: white !important;
            position: relative;
            z-index: 10;
        }

        /* --- LOGO --- */
        .login-logo {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            border: 3px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 0 20px rgba(251, 191, 36, 0.3);
            object-fit: cover;
            margin: 0 auto 15px auto;
            display: block;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
            100% { transform: translateY(0px); }
        }

        /* --- INPUTS --- */
        .custom-input {
            background: rgba(0, 0, 0, 0.25) !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
            color: white !important;
            border-radius: 10px !important;
            padding: 12px 15px !important;
            outline: none !important;
            transition: all 0.3s ease !important;
            height: 45px !important;
        }
        .custom-input:focus {
            background: rgba(0, 0, 0, 0.5) !important;
            border-color: #fbbf24 !important;
            box-shadow: 0 0 10px rgba(251, 191, 36, 0.2) !important;
        }
        .custom-input::placeholder { color: rgba(255, 255, 255, 0.5); }

        /* --- CHECKBOX --- */
        .glass-checkbox {
            appearance: none;
            -webkit-appearance: none;
            width: 18px;
            height: 18px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 4px;
            background-color: rgba(255, 255, 255, 0.1);
            cursor: pointer;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }
        .glass-checkbox:checked {
            background-color: #f59e0b;
            border-color: #f59e0b;
        }
        .glass-checkbox:checked::after {
            content: '✔';
            font-size: 12px;
            color: white;
            font-weight: bold;
            line-height: 1;
        }
        .glass-checkbox:hover { border-color: #f59e0b; }

        /* --- BOTÃO ENTRAR (PRIMÁRIO) --- */
        .btn-tropical {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
            color: white !important;
            font-weight: 800 !important;
            text-transform: uppercase !important;
            letter-spacing: 1px !important;
            border: none !important;
            border-radius: 10px !important;
            padding: 14px !important;
            width: 100% !important;
            margin-top: 25px !important;
            cursor: pointer !important;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.4) !important;
            transition: transform 0.2s !important;
        }
        .btn-tropical:hover {
            transform: scale(1.02) !important;
            filter: brightness(1.1) !important;
        }

        /* --- DIVISÓRIA --- */
        .auth-separator {
            margin: 25px 0 20px 0 !important;
            border-top: 1px solid rgba(255, 255, 255, 0.2) !important;
            text-align: center !important;
            position: relative !important;
        }
        .auth-separator span {
            background-color: transparent !important; /* Truque visual se fosse sólido */
            padding: 0 10px !important;
            color: rgba(255, 255, 255, 0.5) !important;
            font-size: 12px !important;
            position: relative !important;
            top: -10px !important;
            background: #2e1065; /* Cor aproximada do fundo para "cortar" a linha */
            border-radius: 10px;
        }

        /* --- BOTÃO CRIAR CONTA (SECUNDÁRIO) --- */
        .btn-create-account {
            display: block !important;
            width: 100% !important;
            text-align: center !important;
            padding: 12px !important;
            border: 1px solid rgba(255, 255, 255, 0.4) !important;
            border-radius: 10px !important;
            color: white !important;
            text-decoration: none !important;
            font-weight: 700 !important;
            font-size: 13px !important;
            text-transform: uppercase !important;
            transition: all 0.3s !important;
        }
        .btn-create-account:hover {
            border-color: #f59e0b !important;
            color: #f59e0b !important;
            background: rgba(255, 255, 255, 0.05) !important;
        }

        /* Textos */
        .glass-label { color: rgba(255, 255, 255, 0.9) !important; font-size: 13px !important; margin-bottom: 6px !important; display: block !important; font-weight: 600 !important; }
        .glass-link { color: rgba(255, 255, 255, 0.7) !important; text-decoration: none !important; font-size: 12px !important; transition: color 0.2s; }
        .glass-link:hover { color: #fbbf24 !important; text-decoration: underline !important; }
        
    </style>

    <div class="login-background"></div>
    <div class="purple-overlay"></div>

    <div style="width: 100%; display: flex; justify-content: center;">
        
        <div class="glass-card">
            
            <img src="{{ asset('images/file.jpg') }}" alt="Tropical Logo" class="login-logo">

            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-white tracking-wide">BEM-VINDO</h1>
                <p style="color: rgba(255,255,255,0.6); font-size: 13px;">Acesse o sistema Tropical</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-4">
                    <label for="email" class="glass-label">E-mail de Acesso</label>
                    <input id="email" class="custom-input w-full" type="email" name="email" :value="old('email')" placeholder="seu@email.com" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-300" style="color: #fca5a5 !important; font-size: 12px !important;" />
                </div>

                <div class="mb-4">
                    <label for="password" class="glass-label">Sua Senha</label>
                    <input id="password" class="custom-input w-full" type="password" name="password" placeholder="••••••••" required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-300" style="color: #fca5a5 !important; font-size: 12px !important;" />
                </div>

                <div class="flex items-center justify-between mt-2">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input id="remember_me" type="checkbox" class="glass-checkbox" name="remember">
                        <span class="ms-2 text-sm text-gray-300 glass-link" style="color: rgba(255,255,255,0.8) !important;">Lembrar de mim</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="glass-link" href="{{ route('password.request') }}">
                            Esqueceu a senha?
                        </a>
                    @endif
                </div>

                <button class="btn-tropical">
                    ENTRAR NO SISTEMA
                </button>

                <div class="auth-separator">
                    <span>OU</span>
                </div>

                <a href="{{ route('register') }}" class="btn-create-account">
                    CRIAR NOVA CONTA
                </a>

            </form>
        </div>
    </div>

</x-guest-layout>