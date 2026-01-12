<x-guest-layout>
    <style>
        /* --- ESTRUTURA GLOBAL --- */
        body, html { height: 100%; margin: 0; font-family: 'Figtree', sans-serif; }
        
        body {
            display: flex !important; align-items: center !important; justify-content: center !important;
            min-height: 100vh !important; background-color: transparent !important;
            overflow-y: auto !important; padding: 40px 20px !important;
        }

        .min-h-screen, .bg-gray-100, .dark\:bg-gray-900 { background-color: transparent !important; min-height: auto !important; padding: 0 !important; width: 100% !important; display: block !important; }
        .w-full.sm\:max-w-md { max-width: 100% !important; width: 100% !important; background: transparent !important; box-shadow: none !important; padding: 0 !important; margin: 0 !important; }

        /* --- BACKGROUND --- */
        .login-background { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: url("{{ asset('images/background.png') }}") no-repeat center center; background-size: cover; z-index: -10; }
        .purple-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, rgba(46, 16, 101, 0.85), rgba(76, 29, 149, 0.6)); z-index: -5; }

        /* --- CARD --- */
        .glass-card {
            background: rgba(255, 255, 255, 0.1) !important;
            backdrop-filter: blur(15px) !important;
            -webkit-backdrop-filter: blur(15px) !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.5) !important;
            border-radius: 24px !important;
            padding: 40px !important;
            width: 100% !important;
            max-width: 450px !important;
            margin: 0 auto !important;
            color: white !important;
            position: relative;
            z-index: 10;
        }

        /* --- UPLOADER DE FOTO (PREMIUM) --- */
        .photo-upload-container {
            display: flex;
            justify-content: center;
            margin-bottom: 25px;
        }
        
        .photo-label {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(0,0,0,0.2);
            border: 2px dashed rgba(255,255,255,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: all 0.3s;
        }
        .photo-label:hover { border-color: #fbbf24; background: rgba(0,0,0,0.4); }

        .photo-preview {
            width: 100%; height: 100%; object-fit: cover; position: absolute; top: 0; left: 0; opacity: 0; transition: opacity 0.3s;
        }
        .photo-preview.has-image { opacity: 1; }

        .upload-icon { font-size: 24px; color: rgba(255,255,255,0.7); pointer-events: none; }
        .upload-text {
            position: absolute; bottom: 15px; font-size: 9px; 
            text-transform: uppercase; color: rgba(255,255,255,0.7);
            font-weight: 700; pointer-events: none;
        }

        /* --- INPUTS --- */
        .custom-input {
            background: rgba(0, 0, 0, 0.25) !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
            color: white !important;
            border-radius: 10px !important;
            padding: 10px 15px !important;
            outline: none !important;
            transition: all 0.3s ease !important;
            height: 42px !important;
            font-size: 14px !important;
        }
        .custom-input:focus {
            background: rgba(0, 0, 0, 0.5) !important;
            border-color: #fbbf24 !important;
            box-shadow: 0 0 10px rgba(251, 191, 36, 0.2) !important;
        }
        .custom-input::placeholder { color: rgba(255, 255, 255, 0.5); }

        .glass-label { color: rgba(255, 255, 255, 0.9) !important; font-size: 13px !important; margin-bottom: 4px !important; display: block !important; font-weight: 600 !important; }
        .glass-link { color: rgba(255, 255, 255, 0.7) !important; text-decoration: none !important; font-size: 13px !important; transition: color 0.2s; }
        .glass-link:hover { color: #fbbf24 !important; text-decoration: underline !important; }

        /* --- BOTÃO --- */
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
            margin-top: 20px !important;
            cursor: pointer !important;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.4) !important;
            transition: transform 0.2s !important;
        }
        .btn-tropical:hover { transform: scale(1.02) !important; filter: brightness(1.1) !important; }
    </style>

    <div class="login-background"></div>
    <div class="purple-overlay"></div>

    <div style="width: 100%; display: flex; justify-content: center;">
        <div class="glass-card">
            
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-white tracking-wide">CRIAR CONTA</h1>
                <p style="color: rgba(255,255,255,0.6); font-size: 13px;">Preencha seus dados para acessar</p>
            </div>

            <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                @csrf

                <div class="photo-upload-container">
                    <label for="photo" class="photo-label" title="Clique para escolher sua foto">
                        <span class="upload-icon">📷</span>
                        <span class="upload-text">Sua Foto</span>
                        <img id="preview-image" src="#" alt="Preview" class="photo-preview">
                        <input type="file" name="photo" id="photo" accept="image/*" style="display: none;" onchange="previewPhoto(this)">
                    </label>
                </div>

                <div class="mb-4">
                    <label for="name" class="glass-label">Nome Completo</label>
                    <input id="name" class="custom-input w-full" type="text" name="name" :value="old('name')" required autofocus placeholder="Ex: João Silva" />
                    <x-input-error :messages="$errors->get('name')" class="mt-1 text-red-300" style="color: #fca5a5 !important; font-size: 12px !important;" />
                </div>

                <div class="mb-4">
                    <label for="email" class="glass-label">E-mail</label>
                    <input id="email" class="custom-input w-full" type="email" name="email" :value="old('email')" required placeholder="seu@email.com" />
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-red-300" style="color: #fca5a5 !important; font-size: 12px !important;" />
                </div>

                <div class="mb-4">
                    <label for="password" class="glass-label">Senha</label>
                    <input id="password" class="custom-input w-full" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" />
                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-red-300" style="color: #fca5a5 !important; font-size: 12px !important;" />
                </div>

                <div class="mb-6">
                    <label for="password_confirmation" class="glass-label">Confirmar Senha</label>
                    <input id="password_confirmation" class="custom-input w-full" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-red-300" style="color: #fca5a5 !important; font-size: 12px !important;" />
                </div>

                <div class="flex items-center justify-between mt-4">
                    <a class="glass-link" href="{{ route('login') }}">
                        Já possui conta?
                    </a>

                    <button class="btn-tropical" style="width: auto !important; margin-top: 0 !important; padding: 10px 30px !important;">
                        CADASTRAR
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function previewPhoto(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    var preview = document.getElementById('preview-image');
                    preview.src = e.target.result;
                    preview.classList.add('has-image'); // Torna a imagem visível
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</x-guest-layout>