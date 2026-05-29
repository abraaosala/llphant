<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LLPhant Chat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/atom-one-dark.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #0f0c29;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .chat-container {
            width: 100%;
            max-width: 800px;
            height: 100vh;
            max-height: 750px;
            background: rgba(255, 255, 255, 0.04);
            border-left: 1px solid rgba(255, 255, 255, 0.06);
            border-right: 1px solid rgba(255, 255, 255, 0.06);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .chat-header {
            padding: 16px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .chat-header .avatar {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: white;
            font-weight: 700;
        }

        .chat-header .info h2 {
            color: #fff;
            font-size: 15px;
            font-weight: 600;
        }

        .chat-header .info span {
            color: rgba(255, 255, 255, 0.4);
            font-size: 12px;
        }

        .messages {
            flex: 1;
            overflow-y: auto;
            padding: 20px 24px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .messages::-webkit-scrollbar { width: 5px; }
        .messages::-webkit-scrollbar-track { background: transparent; }
        .messages::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.1); border-radius: 3px; }

        .message {
            display: flex;
            gap: 12px;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .message.user {
            flex-direction: row-reverse;
        }

        .message .avatar-sm {
            width: 30px;
            height: 30px;
            min-width: 30px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
        }

        .message.user .avatar-sm {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .message.assistant .avatar-sm {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
        }

        .message .bubble {
            max-width: 85%;
        }

        .message.user .bubble-content {
            background: linear-gradient(135deg, #667eea, #764ba2);
            padding: 10px 16px;
            border-radius: 16px 16px 4px 16px;
            color: #fff;
            font-size: 14px;
            line-height: 1.5;
            word-wrap: break-word;
        }

        .message.assistant .bubble-content {
            color: rgba(255, 255, 255, 0.88);
            font-size: 14px;
            line-height: 1.65;
            word-wrap: break-word;
        }

        .message.assistant .bubble-content p {
            margin-bottom: 12px;
        }

        .message.assistant .bubble-content p:last-child {
            margin-bottom: 0;
        }

        .message.assistant .bubble-content strong {
            color: #e2e8f0;
            font-weight: 600;
        }

        .message.assistant .bubble-content ul,
        .message.assistant .bubble-content ol {
            padding-left: 20px;
            margin-bottom: 12px;
        }

        .message.assistant .bubble-content li {
            margin-bottom: 4px;
        }

        .message.assistant .bubble-content code {
            background: rgba(255, 255, 255, 0.08);
            padding: 2px 6px;
            border-radius: 4px;
            font-family: 'JetBrains Mono', 'Fira Code', 'Cascadia Code', monospace;
            font-size: 13px;
            color: #a5d6ff;
        }

        .message.assistant .bubble-content pre {
            margin: 12px 0;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.08);
            position: relative;
        }

        .message.assistant .bubble-content pre code {
            background: none;
            padding: 0;
            font-size: 13px;
            color: inherit;
        }

        .code-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 14px;
            background: rgba(255, 255, 255, 0.04);
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            font-size: 12px;
            color: rgba(255, 255, 255, 0.4);
        }

        .code-header .lang-label {
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .copy-btn {
            background: none;
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: rgba(255, 255, 255, 0.5);
            padding: 4px 10px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 11px;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .copy-btn:hover {
            background: rgba(255, 255, 255, 0.08);
            color: rgba(255, 255, 255, 0.8);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .copy-btn.copied {
            background: rgba(74, 222, 128, 0.15);
            color: #4ade80;
            border-color: rgba(74, 222, 128, 0.3);
        }

        .hljs {
            background: #1a1a2e !important;
            padding: 16px !important;
        }

        .typing-indicator {
            display: none;
            align-self: flex-start;
            padding: 12px 18px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 14px;
            border-bottom-left-radius: 4px;
            gap: 5px;
            margin-bottom: 4px;
        }

        .typing-indicator.active {
            display: flex;
        }

        .typing-indicator span {
            width: 7px;
            height: 7px;
            background: rgba(255, 255, 255, 0.35);
            border-radius: 50%;
            animation: typing 1.4s infinite ease-in-out;
        }

        .typing-indicator span:nth-child(2) { animation-delay: 0.2s; }
        .typing-indicator span:nth-child(3) { animation-delay: 0.4s; }

        @keyframes typing {
            0%, 60%, 100% { transform: translateY(0); }
            30% { transform: translateY(-7px); background: rgba(255, 255, 255, 0.7); }
        }

        .input-area {
            padding: 12px 24px 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.06);
            display: flex;
            gap: 10px;
            align-items: flex-end;
        }

        .input-area textarea {
            flex: 1;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 14px;
            padding: 11px 16px;
            color: #fff;
            font-size: 14px;
            line-height: 1.5;
            resize: none;
            outline: none;
            min-height: 42px;
            max-height: 120px;
            font-family: inherit;
            transition: border-color 0.2s;
        }

        .input-area textarea::placeholder {
            color: rgba(255, 255, 255, 0.2);
        }

        .input-area textarea:focus {
            border-color: rgba(102, 126, 234, 0.4);
        }

        .input-area button {
            width: 42px;
            height: 42px;
            min-width: 42px;
            border-radius: 12px;
            border: none;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
            cursor: pointer;
            transition: transform 0.15s, opacity 0.15s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .input-area button:hover {
            transform: scale(1.05);
            opacity: 0.9;
        }

        .input-area button:disabled {
            opacity: 0.3;
            cursor: not-allowed;
            transform: none;
        }

        .welcome-msg {
            text-align: center;
            color: rgba(255, 255, 255, 0.2);
            margin: auto;
            padding: 20px;
        }

        .welcome-msg h3 {
            font-size: 18px;
            margin-bottom: 6px;
            color: rgba(255, 255, 255, 0.5);
            font-weight: 500;
        }

        .welcome-msg p {
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="chat-container">
        <div class="chat-header">
            <div class="avatar">L</div>
            <div class="info">
                <h2>LLPhant</h2>
                <span>Online</span>
            </div>
        </div>

        <div class="messages" id="messages">
            <div class="welcome-msg" id="welcomeMsg">
                <h3>Bem-vindo</h3>
                <p>Pergunte algo para começar</p>
            </div>
            <div class="typing-indicator" id="typing">
                <span></span><span></span><span></span>
            </div>
        </div>

        <div class="input-area">
            <textarea id="promptInput" rows="1" placeholder="Digite sua mensagem..." onkeydown="handleKeyDown(event)"></textarea>
            <button id="sendBtn" onclick="sendMessage()">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="22" y1="2" x2="11" y2="13"></line>
                    <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                </svg>
            </button>
        </div>
    </div>

    <script>
        hljs.highlightAll();

        const messagesEl = document.getElementById('messages');
        const promptInput = document.getElementById('promptInput');
        const sendBtn = document.getElementById('sendBtn');
        const typingEl = document.getElementById('typing');
        const welcomeMsg = document.getElementById('welcomeMsg');

        function escapeHtml(text) {
            const d = document.createElement('div');
            d.textContent = text;
            return d.innerHTML;
        }

        function renderMarkdown(text) {
            let html = escapeHtml(text);

            html = html.replace(/```(\w*)\n([\s\S]*?)```/g, (_, lang, code) => {
                const langLabel = lang || 'code';
                return `<pre><div class="code-header"><span class="lang-label">${escapeHtml(langLabel)}</span><button class="copy-btn" onclick="copyCode(this)">Copiar</button></div><code class="language-${escapeHtml(lang)}">${escapeHtml(code.trim())}</code></pre>`;
            });

            html = html.replace(/`([^`]+)`/g, '<code>$1</code>');

            html = html.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
            html = html.replace(/\*(.+?)\*/g, '<em>$1</em>');

            html = html.replace(/^- (.+)$/gm, '<li>$1</li>');
            html = html.replace(/(<li>.*<\/li>\n?)+/g, '<ul>$&</ul>');

            html = html.replace(/^(\d+)\. (.+)$/gm, '<li value="$1">$2</li>');

            html = html.replace(/\n\n/g, '</p><p>');
            html = '<p>' + html + '</p>';

            html = html.replace(/<p><\/p>/g, '');
            html = html.replace(/<\/ul><p>/g, '</ul><p>');
            html = html.replace(/<\/p><ul>/g, '</p><ul>');

            return html;
        }

        function copyCode(btn) {
            const pre = btn.closest('pre');
            const code = pre.querySelector('code');
            navigator.clipboard.writeText(code.textContent).then(() => {
                btn.textContent = 'Copiado';
                btn.classList.add('copied');
                setTimeout(() => {
                    btn.textContent = 'Copiar';
                    btn.classList.remove('copied');
                }, 2000);
            });
        }

        function addMessage(role, content) {
            welcomeMsg.style.display = 'none';
            typingEl.classList.remove('active');

            const div = document.createElement('div');
            div.className = `message ${role}`;

            const avatar = document.createElement('div');
            avatar.className = 'avatar-sm';
            avatar.textContent = role === 'user' ? 'U' : 'L';

            const bubble = document.createElement('div');
            bubble.className = 'bubble';

            const bubbleContent = document.createElement('div');
            bubbleContent.className = 'bubble-content';

            if (role === 'assistant') {
                bubbleContent.innerHTML = renderMarkdown(content);
                bubbleContent.querySelectorAll('pre code').forEach(b => hljs.highlightElement(b));
            } else {
                bubbleContent.textContent = content;
            }

            bubble.appendChild(bubbleContent);
            div.appendChild(avatar);
            div.appendChild(bubble);
            messagesEl.insertBefore(div, typingEl);
            messagesEl.scrollTop = messagesEl.scrollHeight;
        }

        function showTyping() {
            typingEl.classList.add('active');
            messagesEl.scrollTop = messagesEl.scrollHeight;
        }

        function setLoading(loading) {
            sendBtn.disabled = loading;
            promptInput.disabled = loading;
        }

        async function sendMessage() {
            const prompt = promptInput.value.trim();
            if (!prompt) return;

            promptInput.value = '';
            promptInput.style.height = 'auto';
            addMessage('user', prompt);
            showTyping();
            setLoading(true);

            try {
                const res = await fetch('/chat/send', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ prompt }),
                });

                const data = await res.json();

                if (!res.ok) {
                    addMessage('assistant', 'Erro: ' + (data.error || 'Erro desconhecido'));
                } else {
                    addMessage('assistant', data.response);
                }
            } catch (err) {
                addMessage('assistant', 'Erro de conexão: ' + err.message);
            } finally {
                setLoading(false);
            }
        }

        function handleKeyDown(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        }

        promptInput.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 120) + 'px';
        });
    </script>
</body>
</html>
