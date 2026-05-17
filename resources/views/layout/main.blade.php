<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PageTurner')</title>
    @stack('styles')
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{
            min-height:100vh;
            display:flex;
            flex-direction:column;
            font-family:system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;
            background:linear-gradient(135deg, rgba(49,25,15,.82), rgba(87,61,43,.82)), url("{{ asset('images/background.jpeg') }}");
            background-size:cover;
            background-position:center;
            background-attachment:fixed;
            color:#2b1b12;
        }
        a{text-decoration:none}
        .navbar{
            width:100%;
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:16px;
            padding:16px 22px;
            background:rgba(20,15,12,.76);
            backdrop-filter:blur(10px);
            border-bottom:1px solid rgba(255,255,255,.08);
            position:sticky;
            top:0;
            z-index:50;
        }
        .brand{font-size:22px;font-weight:900;color:#fff;letter-spacing:.03em}
        .nav-left,.nav-right{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
        .nav-link,.nav-button{
            color:#f7f1eb;
            padding:9px 12px;
            border-radius:12px;
            font-weight:800;
            font-size:14px;
            border:1px solid transparent;
            background:transparent;
            cursor:pointer;
        }
        .nav-link:hover,.nav-button:hover{background:rgba(255,255,255,.10);border-color:rgba(255,255,255,.10)}
        .nav-pill{
            display:inline-flex;align-items:center;gap:8px;
            padding:8px 12px;border-radius:999px;
            background:rgba(255,255,255,.10);
            color:#fff;font-weight:800;font-size:13px;
            border:1px solid rgba(255,255,255,.12)
        }
        .dropdown{position:relative;display:inline-block}
        .dropdown-toggle{
            display:inline-flex;align-items:center;gap:6px;
            color:#f7f1eb;padding:9px 12px;border-radius:12px;
            font-weight:800;font-size:14px;border:1px solid transparent;
            background:transparent;cursor:pointer;
        }
        .dropdown-toggle:hover{background:rgba(255,255,255,.10);border-color:rgba(255,255,255,.10)}
        .dropdown-toggle::after{content:'▼';font-size:10px;transition:transform .2s}
        .dropdown-toggle.active::after{transform:rotate(180deg)}
        .dropdown-menu{
            display:none;position:absolute;top:100%;left:0;
            background:rgba(20,15,12,.95);backdrop-filter:blur(10px);
            border:1px solid rgba(255,255,255,.15);border-radius:12px;
            padding:8px;min-width:220px;z-index:1000;
            box-shadow:0 12px 32px rgba(0,0,0,.4);
        }
        .dropdown-menu.show{display:block}
        .dropdown-menu-group{padding:6px 0;border-bottom:1px solid rgba(255,255,255,.08)}
        .dropdown-menu-group:last-child{border-bottom:none}
        .dropdown-menu-label{
            font-size:12px;color:rgba(255,255,255,.6);
            font-weight:900;text-transform:uppercase;letter-spacing:.05em;
            padding:8px 12px;margin:4px 0 0 0
        }
        .dropdown-item{
            display:block;width:100%;text-align:left;
            color:#f7f1eb;padding:10px 12px;border-radius:8px;
            font-weight:600;font-size:13px;border:none;
            background:transparent;cursor:pointer;transition:all .15s
        }
        .dropdown-item:hover{background:rgba(255,255,255,.12);color:#fff;padding-left:16px}
        .dropdown-item.active{background:rgba(255,165,0,.15);color:#ffa500}
        .menu-icon{display:none;width:28px;height:28px;flex-direction:column;
            justify-content:space-around;cursor:pointer;padding:4px}
        .menu-icon span{width:100%;height:3px;background:#f7f1eb;
            border-radius:2px;transition:all .3s}
        .menu-icon.active span:nth-child(1){transform:rotate(45deg) translate(8px, 8px)}
        .menu-icon.active span:nth-child(2){opacity:0}
        .menu-icon.active span:nth-child(3){transform:rotate(-45deg) translate(7px, -7px)}
        @media (max-width: 1024px){
            .nav-left{flex-wrap:nowrap;overflow-x:auto;scroll-behavior:smooth}
            .nav-left::-webkit-scrollbar{height:2px}
            .nav-left::-webkit-scrollbar-track{background:transparent}
            .nav-left::-webkit-scrollbar-thumb{background:rgba(255,255,255,.2);border-radius:2px}
        }
        main{flex:1;padding:24px 16px}
        .footer{
            margin-top:auto;
            width:100%;
            text-align:center;
            padding:14px 16px;
            color:rgba(255,255,255,.75);
            background:rgba(20,15,12,.76);
            border-top:1px solid rgba(255,255,255,.08);
            font-size:14px;
        }
        .toast{
            position:fixed;bottom:26px;right:26px;max-width:340px;
            background:#1f2937;color:white;padding:14px 18px;border-radius:12px;
            box-shadow:0 18px 45px rgba(0,0,0,.32);opacity:0;transform:translateY(18px);
            transition:all .25s ease;z-index:9999;font-weight:700;
        }
        .toast.show{opacity:1;transform:translateY(0)}
        .toast.success{background:#10b981}
        .toast.error{background:#ef4444}
        .toast.info{background:#2563eb}
        .ai-assistant-fab{
            position:fixed;left:22px;bottom:22px;z-index:9998;
            border:none;border-radius:999px;background:#3b2619;color:#fff;
            padding:12px 18px;font-weight:900;cursor:pointer;
            box-shadow:0 18px 45px rgba(0,0,0,.28)
        }
        .ai-assistant-panel{
            position:fixed;left:22px;bottom:82px;width:min(420px,calc(100vw - 32px));
            height:min(70vh,620px);display:none;flex-direction:column;z-index:9998;
            background:rgba(255,255,255,.98);border:1px solid rgba(77,49,31,.12);
            border-radius:22px;box-shadow:0 22px 65px rgba(0,0,0,.30);overflow:hidden
        }
        .ai-assistant-panel.show{display:flex}
        .ai-assistant-panel.fullscreen{
            left:0;right:0;top:0;bottom:0;width:100vw;height:100vh;max-width:none;
            border:none;border-radius:0;box-shadow:none;z-index:10020
        }
        .ai-assistant-head{
            display:flex;align-items:center;justify-content:space-between;gap:12px;
            padding:16px 18px;background:#2b1b12;color:#fff
        }
        .ai-assistant-title{font-size:16px;font-weight:900}
        .ai-assistant-sub{font-size:12px;opacity:.8;margin-top:2px}
        .ai-assistant-head-actions{display:flex;gap:8px}
        .ai-assistant-head-actions button{
            border:none;background:rgba(255,255,255,.12);color:#fff;border-radius:10px;
            padding:8px 10px;font-weight:800;cursor:pointer
        }
        .ai-assistant-messages{
            flex:1;overflow:auto;padding:16px;background:linear-gradient(180deg,#fcf8f4,#f5ede6)
        }
        .ai-assistant-panel.fullscreen .ai-assistant-head{
            padding:18px 24px
        }
        .ai-assistant-panel.fullscreen .ai-assistant-title{
            font-size:24px
        }
        .ai-assistant-panel.fullscreen .ai-assistant-sub{
            font-size:14px
        }
        .ai-assistant-panel.fullscreen .ai-assistant-messages{
            padding:28px 24px 18px
        }
        .ai-message{max-width:88%;padding:11px 13px;border-radius:16px;margin-bottom:10px;line-height:1.5;white-space:pre-wrap}
        .ai-message.user{margin-left:auto;background:#3b2619;color:#fff;border-bottom-right-radius:6px}
        .ai-message.assistant{background:#fff;color:#2b1b12;border:1px solid #eadfd5;border-bottom-left-radius:6px}
        .ai-message.system{background:#eef2ff;color:#1e3a8a;border:1px solid #c7d2fe}
        .ai-assistant-form{padding:14px;border-top:1px solid #eadfd5;background:#fff}
        .ai-assistant-form textarea{
            width:100%;resize:none;min-height:84px;max-height:160px;border-radius:16px;
            border:1px solid #d9c6b8;padding:12px 14px;font:inherit;color:#2b1b12
        }
        .ai-assistant-actions{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-top:10px}
        .ai-assistant-hint{font-size:12px;color:rgba(43,27,18,.62)}
        .ai-assistant-send{
            border:none;border-radius:12px;background:#3b2619;color:#fff;
            padding:11px 16px;font-weight:900;cursor:pointer
        }
        .ai-assistant-send[disabled]{opacity:.6;cursor:wait}
        .ai-assistant-panel.fullscreen .ai-assistant-form{
            padding:18px 24px 24px
        }
        .ai-assistant-panel.fullscreen .ai-assistant-form textarea{
            min-height:120px;max-height:240px;font-size:15px
        }
        .ai-assistant-panel.fullscreen .ai-message{
            max-width:min(900px,88%);
            font-size:15px;padding:14px 16px
        }
        @media (max-width: 820px){
            .navbar{padding:14px}
            .brand{font-size:18px}
            .nav-left,.nav-right{gap:8px}
            .nav-link,.nav-button{padding:8px 10px;font-size:13px}
            .ai-assistant-panel.fullscreen .ai-assistant-head,
            .ai-assistant-panel.fullscreen .ai-assistant-messages,
            .ai-assistant-panel.fullscreen .ai-assistant-form{
                padding-left:14px;padding-right:14px
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-left">
            <a href="{{ route('landing') }}" class="brand">PageTurner</a>
            <a class="nav-link" href="{{ route('home') }}">Home</a>
            <a class="nav-link" href="{{ route('books.index') }}">Books</a>
            <a class="nav-link" href="{{ route('categories.index') }}">Categories</a>
            <a class="nav-link" href="{{ route('ai.book-assistant') }}">AI Assistant</a>
            @auth
                @if(auth()->user()->hasVerifiedEmail())
                    <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                    <a class="nav-link" href="{{ route('cart.index') }}">Book List</a>
                    <a class="nav-link" href="{{ route('orders.index') }}">Orders</a>
                @endif
                <a class="nav-link" href="{{ route('profile.edit') }}">Profile</a>
                @if(auth()->user()->isAdmin() && auth()->user()->hasVerifiedEmail())
                    <div class="dropdown">
                        <button class="dropdown-toggle" onclick="toggleDropdown(this)">
                            Admin
                        </button>
                        <div class="dropdown-menu">
                            <div class="dropdown-menu-group">
                                <div class="dropdown-menu-label">Dashboard</div>
                                <a href="{{ route('admin.dashboard') }}" class="dropdown-item">Admin Center</a>
                            </div>
                            <div class="dropdown-menu-group">
                                <div class="dropdown-menu-label">Management</div>
                                <a href="{{ route('admin.books.index') }}" class="dropdown-item">Manage Books</a>
                                <a href="{{ route('admin.categories.index') }}" class="dropdown-item">Manage Categories</a>
                                <a href="{{ route('admin.orders.index') }}" class="dropdown-item">Manage Orders</a>
                                <a href="{{ route('admin.users.index') }}" class="dropdown-item">Manage Users</a>
                            </div>
                            <div class="dropdown-menu-group">
                                <div class="dropdown-menu-label">Tools & Logs</div>
                                <a href="{{ route('admin.import-export.index') }}" class="dropdown-item">Import/Export</a>
                                <a href="{{ route('admin.audit-logs.index') }}" class="dropdown-item">Audit Logs</a>
                                <a href="{{ route('admin.ai-usage.index') }}" class="dropdown-item">AI Usage</a>
                            </div>
                        </div>
                    </div>
                @endif
            @endauth
        </div>

        <div class="nav-right">
            @guest
                <a class="nav-link" href="{{ route('login') }}">Login</a>
                <a class="nav-link" href="{{ route('register') }}">Sign Up</a>
            @else
                @if(!auth()->user()->hasVerifiedEmail())
                    <a class="nav-pill" href="{{ route('verification.notice') }}">Email not verified</a>
                @elseif(auth()->user()->hasTwoFactorEnabled())
                    <span class="nav-pill">2FA enabled</span>
                @endif
                <span class="nav-pill">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" style="display:inline">
                    @csrf
                    <button type="submit" class="nav-button">Logout</button>
                </form>
            @endguest
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <p>&copy; {{ date('Y') }} PageTurner Bookstore. All rights reserved.</p>
    </footer>

    <button type="button" id="aiAssistantFab" class="ai-assistant-fab">AI Chat</button>
    <section id="aiAssistantPanel" class="ai-assistant-panel" aria-hidden="true">
        <div class="ai-assistant-head">
            <div>
                <div class="ai-assistant-title">PageTurner AI Book Assistant</div>
                <div class="ai-assistant-sub">Ask about books, recommendations, and order status.</div>
            </div>
            <div class="ai-assistant-head-actions">
                <button type="button" id="aiAssistantFullscreen">Full Screen</button>
                <button type="button" id="aiAssistantReset">Reset</button>
                <button type="button" id="aiAssistantClose">Close</button>
            </div>
        </div>
        <div id="aiAssistantMessages" class="ai-assistant-messages">
            <div class="ai-message assistant">Hi! Ask me for book recommendations by mood, genre, author, category, or ISBN. If you're signed in, I can also help with your recent orders.</div>
        </div>
        <form id="aiAssistantForm" class="ai-assistant-form">
            <textarea id="aiAssistantInput" placeholder="Try: Recommend a mystery novel under ₱500"></textarea>
            <div class="ai-assistant-actions">
                <div class="ai-assistant-hint">OpenAI or Gemini keys go in `.env`; Ollama can act as local fallback.</div>
                <button type="submit" id="aiAssistantSend" class="ai-assistant-send">Send</button>
            </div>
        </form>
    </section>

    <div id="toast" class="toast"></div>

    <script>
        function toggleDropdown(button) {
            const dropdown = button.nextElementSibling;
            const isActive = dropdown.classList.toggle('show');
            button.classList.toggle('active', isActive);
            
            // Close other dropdowns
            document.querySelectorAll('.dropdown-toggle.active').forEach(btn => {
                if (btn !== button) {
                    btn.classList.remove('active');
                    btn.nextElementSibling.classList.remove('show');
                }
            });
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
                    menu.classList.remove('show');
                    menu.previousElementSibling.classList.remove('active');
                });
            }
        });

        // Close dropdown when clicking a link inside
        document.querySelectorAll('.dropdown-item').forEach(item => {
            item.addEventListener('click', () => {
                document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
                    menu.classList.remove('show');
                    menu.previousElementSibling.classList.remove('active');
                });
            });
        });

        function showToast(message, type = 'info', duration = 3200) {
            const toast = document.getElementById('toast');
            if (!toast || !message) return;
            toast.textContent = message;
            toast.className = `toast ${type} show`;
            setTimeout(() => toast.classList.remove('show'), duration);
        }

        const successMessage = @json(session('success'));
        const errorMessage = @json(session('error'));
        const statusMessage = @json(session('status'));

        if (successMessage) showToast(successMessage, 'success');
        if (errorMessage) showToast(errorMessage, 'error');
        if (statusMessage) showToast(statusMessage, 'info');

        const aiRoutes = {
            history: @json(route('ai.book-assistant.history')),
            message: @json(route('ai.book-assistant.message')),
            reset: @json(route('ai.book-assistant.reset')),
        };
        const aiState = {
            open: false,
            fullscreen: false,
            loadingHistory: false,
            sending: false,
            conversationId: null,
        };
        const aiPanel = document.getElementById('aiAssistantPanel');
        const aiFab = document.getElementById('aiAssistantFab');
        const aiMessages = document.getElementById('aiAssistantMessages');
        const aiForm = document.getElementById('aiAssistantForm');
        const aiInput = document.getElementById('aiAssistantInput');
        const aiSend = document.getElementById('aiAssistantSend');
        const aiFullscreenButton = document.getElementById('aiAssistantFullscreen');

        function syncAIFullscreenLabel() {
            if (!aiFullscreenButton) return;
            aiFullscreenButton.textContent = aiState.fullscreen ? 'Windowed' : 'Full Screen';
        }

        function appendAIMessage(role, text) {
            const item = document.createElement('div');
            item.className = `ai-message ${role}`;
            item.textContent = text;
            aiMessages.appendChild(item);
            aiMessages.scrollTop = aiMessages.scrollHeight;
        }

        async function fetchAIHistory() {
            if (aiState.loadingHistory) return;
            aiState.loadingHistory = true;
            try {
                const response = await fetch(aiRoutes.history, {
                    headers: { 'Accept': 'application/json' },
                    credentials: 'same-origin',
                });
                const payload = await response.json();
                if (Array.isArray(payload.messages) && payload.messages.length) {
                    aiMessages.innerHTML = '';
                    payload.messages.forEach((message) => appendAIMessage(message.role === 'user' ? 'user' : 'assistant', message.content));
                }
            } catch (error) {
                appendAIMessage('system', 'Could not load previous AI messages right now.');
            } finally {
                aiState.loadingHistory = false;
            }
        }

        function setAIOpen(open) {
            aiState.open = open;
            aiPanel.classList.toggle('show', open);
            aiPanel.setAttribute('aria-hidden', open ? 'false' : 'true');
            aiFab.style.display = open && aiState.fullscreen ? 'none' : '';
            if (open) {
                fetchAIHistory();
                setTimeout(() => aiInput.focus(), 50);
            }
        }

        function setAIFullscreen(fullscreen) {
            aiState.fullscreen = fullscreen;
            aiPanel.classList.toggle('fullscreen', fullscreen);
            document.body.style.overflow = fullscreen && aiState.open ? 'hidden' : '';
            aiFab.style.display = aiState.open && fullscreen ? 'none' : '';
            syncAIFullscreenLabel();
            setTimeout(() => aiMessages.scrollTop = aiMessages.scrollHeight, 0);
        }

        aiFab?.addEventListener('click', () => setAIOpen(!aiState.open));
        aiFullscreenButton?.addEventListener('click', () => {
            if (!aiState.open) setAIOpen(true);
            setAIFullscreen(!aiState.fullscreen);
        });
        document.getElementById('aiAssistantClose')?.addEventListener('click', () => setAIOpen(false));
        document.getElementById('aiAssistantReset')?.addEventListener('click', async () => {
            try {
                await fetch(aiRoutes.reset, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                        'Accept': 'application/json',
                    },
                    credentials: 'same-origin',
                });
                aiState.conversationId = null;
                aiMessages.innerHTML = '';
                appendAIMessage('assistant', 'Conversation reset. Ask a new question anytime.');
            } catch (error) {
                showToast('Unable to reset AI conversation.', 'error');
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && aiState.fullscreen) {
                setAIFullscreen(false);
            }
        });

        aiForm?.addEventListener('submit', async (event) => {
            event.preventDefault();
            const message = aiInput.value.trim();
            if (!message || aiState.sending) return;

            aiState.sending = true;
            aiSend.disabled = true;
            appendAIMessage('user', message);
            aiInput.value = '';

            try {
                const response = await fetch(aiRoutes.message, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                        'Accept': 'application/json',
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        message,
                        conversation_id: aiState.conversationId,
                    }),
                });

                const payload = await response.json();
                if (!response.ok) {
                    throw new Error(payload.message || 'AI request failed.');
                }

                aiState.conversationId = payload.conversation_id ?? aiState.conversationId;
                appendAIMessage('assistant', payload.reply || 'No response returned.');
            } catch (error) {
                appendAIMessage('system', 'The assistant could not answer right now. Check your AI provider configuration in `.env`.');
            } finally {
                aiState.sending = false;
                aiSend.disabled = false;
                aiInput.focus();
            }
        });

        window.PageTurnerAIChat = {
            open: () => setAIOpen(true),
            close: () => setAIOpen(false),
            fullscreen: () => {
                setAIOpen(true);
                setAIFullscreen(true);
            },
        };
        syncAIFullscreenLabel();
    </script>

    @stack('scripts')
</body>
</html>
