<nav x-data="{ open: false, profileOpen: false }" class="premium-nav">
    
    <style>
        /* Variáveis de Cores */
        :root {
            --nav-bg: #1e1b4b; /* Azul/Roxo Profundo */
            --nav-text: #e0e7ff;
            --nav-hover: #ffffff;
            --nav-accent: #fbbf24; /* Amarelo/Dourado para destaque */
            --nav-border: rgba(255, 255, 255, 0.1);
        }

        .premium-nav {
            background: linear-gradient(to right, #2e1065, #1e1b4b); /* Gradiente Açaí Profundo */
            border-bottom: 1px solid var(--nav-border);
            box-shadow: 0 4px 20px rgba(0,0,0,0.4);
            position: sticky;
            top: 0;
            z-index: 50;
            font-family: 'Inter', sans-serif;
        }

        .nav-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 20px;
            height: 70px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* --- LOGO --- */
        .brand-area {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            transition: transform 0.3s ease;
        }
        .brand-area:hover { transform: scale(1.02); }

        .brand-logo {
            width: 45px;
            height: 45px;
            border-radius: 50%; /* Faz a imagem quadrada ficar redonda */
            object-fit: cover; /* Garante que não estique */
            border: 2px solid rgba(255,255,255,0.2);
            box-shadow: 0 0 10px rgba(255,255,255,0.1);
        }

        .brand-text {
            font-size: 13px;
            font-weight: 800;
            color: #fff;
            letter-spacing: 1px;
            text-transform: uppercase;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        /* --- LINKS DE NAVEGAÇÃO --- */
        .nav-links {
            display: none; /* Mobile first */
            gap: 30px;
            height: 100%;
        }
        @media(min-width: 768px) { .nav-links { display: flex; align-items: center; } }

        .nav-item {
            position: relative;
            color: var(--nav-text);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            padding: 8px 0;
            transition: color 0.3s;
        }

        .nav-item:hover { color: var(--nav-hover); }

        /* Linha animada embaixo do link */
        .nav-item::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: var(--nav-accent);
            transition: width 0.3s ease;
        }
        .nav-item:hover::after, .nav-item.active::after { width: 100%; }
        .nav-item.active { color: #fff; }

        /* Item Especial (PDV) */
        .nav-item.special {
            color: var(--nav-accent);
            display: flex; align-items: center; gap: 5px;
        }
        .nav-item.special svg { filter: drop-shadow(0 0 5px rgba(251, 191, 36, 0.5)); }

        /* --- PERFIL DO USUÁRIO --- */
        .user-menu {
            position: relative;
            margin-left: 20px;
        }

        .user-btn {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            padding: 5px 15px 5px 5px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .user-btn:hover { background: rgba(255,255,255,0.1); border-color: rgba(255,255,255,0.3); }

        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--nav-accent);
            background-color: #fff; /* Fundo branco caso a imagem png tenha transparência */
        }

        .user-info {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            line-height: 1.1;
        }
        .user-name { font-size: 13px; font-weight: 700; color: #fff; }
        .user-role { font-size: 10px; color: #aaa; text-transform: uppercase; letter-spacing: 0.5px; }

        /* --- DROPDOWN MENU --- */
        .custom-dropdown {
            position: absolute;
            top: 120%;
            right: 0;
            width: 200px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
            display: none;
            animation: slideDown 0.2s ease-out forwards;
        }
        .custom-dropdown.show { display: block; }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .dropdown-item {
            display: block;
            padding: 12px 20px;
            color: #374151;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            border-bottom: 1px solid #f3f4f6;
            transition: background 0.2s;
        }
        .dropdown-item:hover { background: #f9fafb; color: #4f46e5; }
        .dropdown-item:last-child { border-bottom: none; }

        /* --- MOBILE TOGGLE --- */
        .mobile-toggle { display: none; background: none; border: none; color: white; cursor: pointer; }
        @media(max-width: 768px) { 
            .mobile-toggle { display: block; } 
            .user-btn { display: none; } 
        }

        /* Mobile Menu */
        .mobile-menu {
            display: none;
            background: #1e1b4b;
            border-top: 1px solid rgba(255,255,255,0.1);
            padding: 15px;
        }
        .mobile-link {
            display: block;
            padding: 12px;
            color: #ccc;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 5px;
        }
        .mobile-link.active { background: rgba(255,255,255,0.1); color: white; font-weight: bold; }
        
    </style>

    <div class="nav-container">
        
        <a href="{{ route('dashboard') }}" class="brand-area">
            <img src="{{ asset('images/file.jpg') }}" alt="Logo" class="brand-logo">
            <span class="brand-text">Açai Tropical lima</span>
        </a>

        <div class="nav-links">
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Painel Geral
            </a>
            
            <a href="{{ route('products.index') }}" class="nav-item {{ request()->routeIs('products.index') ? 'active' : '' }}">
                Produtos
            </a>

            <a href="{{ route('products.batch') }}" class="nav-item special {{ request()->routeIs('products.batch') ? 'active' : '' }}">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path></svg>
                PDV & Lote
            </a>

            @if(Auth::user()->isManagerOrAdmin())
                <a href="{{ route('categories.index') }}" class="nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    Categorias
                </a>
            @endif
        </div>

        <div class="user-menu" @click.outside="profileOpen = false">
            
            <div class="user-btn" @click="profileOpen = ! profileOpen">
                
                @if(Auth::user()->profile_photo)
                    <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="{{ Auth::user()->name }}" class="user-avatar">
                @else
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=fbbf24&color=1e1b4b&bold=true" alt="{{ Auth::user()->name }}" class="user-avatar">
                @endif
                
                <div class="user-info">
                    <span class="user-name">{{ explode(' ', Auth::user()->name)[0] }}</span>
                    <span class="user-role">
                        @if(Auth::user()->role == 'admin') 👑 Dono
                        @elseif(Auth::user()->role == 'gerente') 👔 Gerente
                        @else 👷 Equipe
                        @endif
                    </span>
                </div>
                
                <svg width="10" height="6" fill="none" stroke="currentColor" style="margin-left: 5px; opacity: 0.7;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1l4 4 4-4"/>
                </svg>
            </div>

            <div class="custom-dropdown" :class="{'show': profileOpen}">
                <div style="padding: 15px; text-align: center; background: #f9fafb; border-bottom: 1px solid #eee;">
                    @if(Auth::user()->profile_photo)
                        <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" style="width: 50px; height: 50px; border-radius: 50%; margin: 0 auto 10px; display: block; object-fit: cover; border: 2px solid #fbbf24;">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=fbbf24&color=1e1b4b&bold=true" style="width: 50px; height: 50px; border-radius: 50%; margin: 0 auto 10px; display: block;">
                    @endif

                    <strong style="color: #333; font-size: 14px;">{{ Auth::user()->name }}</strong><br>
                    <small style="color: #888;">{{ Auth::user()->email }}</small>
                </div>

                <a href="{{ route('profile.edit') }}" class="dropdown-item">⚙️ Configurar Perfil</a>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" class="dropdown-item" style="color: #ef4444;">
                        🚪 Sair do Sistema
                    </a>
                </form>
            </div>

            <button class="mobile-toggle" @click="open = ! open">
                <svg class="h-8 w-8" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div class="mobile-menu" :style="open ? 'display: block;' : 'display: none;'">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid rgba(255,255,255,0.1);">
            
            @if(Auth::user()->profile_photo)
                <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
            @else
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=fbbf24&color=1e1b4b" style="width: 40px; height: 40px; border-radius: 50%;">
            @endif

            <div>
                <div style="color: white; font-weight: bold;">{{ Auth::user()->name }}</div>
                <div style="color: #aaa; font-size: 12px;">{{ Auth::user()->email }}</div>
            </div>
        </div>

        <a href="{{ route('dashboard') }}" class="mobile-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Painel Geral</a>
        <a href="{{ route('products.index') }}" class="mobile-link {{ request()->routeIs('products.index') ? 'active' : '' }}">Produtos</a>
        <a href="{{ route('products.batch') }}" class="mobile-link {{ request()->routeIs('products.batch') ? 'active' : '' }}" style="color: #fbbf24;">⚡ PDV & Estoque</a>
        
        @if(Auth::user()->isManagerOrAdmin())
            <a href="{{ route('categories.index') }}" class="mobile-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">Categorias</a>
        @endif

        <div style="margin-top: 15px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 10px;">
            <a href="{{ route('profile.edit') }}" class="mobile-link">Meu Perfil</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a href="#" onclick="event.preventDefault(); this.closest('form').submit();" class="mobile-link" style="color: #fca5a5;">Sair</a>
            </form>
        </div>
    </div>
</nav>