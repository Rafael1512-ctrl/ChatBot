<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Qwen Premium Chat - AI Assistant</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #0f172a;
            --accent-cyan: #22d3ee;
            --accent-purple: #a855f7;
            --glass: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.1);
            --text-main: #f8fafc;
            --text-dim: #94a3b8;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Outfit', sans-serif;
        }

        body {
            background-color: var(--bg-dark);
            background-image: 
                radial-gradient(circle at 20% 30%, rgba(34, 211, 238, 0.05) 0%, transparent 40%),
                radial-gradient(circle at 80% 70%, rgba(168, 85, 247, 0.05) 0%, transparent 40%);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 800px;
            background: var(--glass);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            display: flex;
            flex-direction: column;
            aspect-ratio: 4 / 3;
            max-height: 90vh;
        }

        header {
            padding: 24px;
            background: rgba(0, 0, 0, 0.2);
            border-bottom: 1px solid var(--glass-border);
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .bot-img {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            object-fit: cover;
            border: 2px solid var(--accent-cyan);
            box-shadow: 0 0 15px rgba(34, 211, 238, 0.3);
        }

        header h1 {
            font-size: 1.25rem;
            font-weight: 600;
            background: linear-gradient(to right, var(--accent-cyan), var(--accent-purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .chat-area {
            flex: 1;
            padding: 24px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
            scrollbar-width: thin;
            scrollbar-color: var(--accent-purple) transparent;
        }

        .chat-area::-webkit-scrollbar {
            width: 6px;
        }

        .chat-area::-webkit-scrollbar-thumb {
            background: var(--accent-purple);
            border-radius: 10px;
        }

        .message {
            max-width: 85%;
            padding: 16px;
            border-radius: 16px;
            line-height: 1.6;
            position: relative;
            animation: fadeIn 0.3s ease-out forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .message.user {
            align-self: flex-end;
            background: linear-gradient(135deg, var(--accent-purple), #7e22ce);
            color: white;
            border-bottom-right-radius: 4px;
        }

        .message.assistant {
            align-self: flex-start;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid var(--glass-border);
            color: var(--text-main);
            border-bottom-left-radius: 4px;
        }

        .input-area {
            padding: 24px;
            background: rgba(0, 0, 0, 0.2);
            border-top: 1px solid var(--glass-border);
        }

        form {
            display: flex;
            gap: 12px;
        }

        input[type="text"] {
            flex: 1;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            padding: 14px 20px;
            color: white;
            font-size: 1rem;
            outline: none;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus {
            border-color: var(--accent-cyan);
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 15px rgba(34, 211, 238, 0.1);
        }

        button {
            background: linear-gradient(to right, var(--accent-cyan), var(--accent-purple));
            color: white;
            border: none;
            border-radius: 12px;
            padding: 0 24px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(34, 211, 238, 0.4);
            filter: brightness(1.1);
        }

        .label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 6px;
            display: block;
            opacity: 0.7;
        }

        .response-content {
            white-space: pre-wrap;
        }

        .error-badge {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #fca5a5;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <img src="/bot_avatar.png" alt="Bot" class="bot-img">
            <div>
                <h1>Qwen Private Assistant</h1>
                <p style="font-size: 0.8rem; color: var(--text-dim); display: flex; align-items: center; gap: 8px;">
                    Powered by LM Studio & Laravel
                    <span style="background: rgba(34, 211, 238, 0.1); color: var(--accent-cyan); padding: 2px 6px; border-radius: 4px; font-size: 0.65rem; border: 1px solid rgba(34, 211, 238, 0.2);">Token Limit: 150</span>
                </p>

            </div>
        </header>

        <div class="chat-area" id="chat-area">
            @if(session('error'))
                <div class="error-badge">
                    {{ session('error') }}
                </div>
            @endif

            @if(!session('prompt') && !session('response'))
                <div class="message assistant" style="max-width: 100%; text-align: center; background: transparent; border: none;">
                    <p style="color: var(--text-dim);">Halo! Saya asisten AI Anda. Silakan kirimkan pertanyaan atau permintaan apapun.</p>
                </div>
            @endif

            @if(session('prompt'))
                <div class="message user">
                    <span class="label">Anda</span>
                    <div class="response-content">{{ session('prompt') }}</div>
                </div>
            @endif

            @if(session('response'))
                <div class="message assistant">
                    <span class="label">Qwen AI</span>
                    <div class="response-content">{{ session('response') }}</div>
                </div>
            @endif
        </div>

        <div class="input-area">
            <form method="POST" action="/chat" id="chat-form">
                @csrf
                <input type="text" name="prompt" placeholder="Tanyakan sesuatu..." required autocomplete="off">
                <button type="submit">
                    Kirim
                </button>
            </form>
        </div>
    </div>

    <script>
        // Auto scroll to bottom
        const chatArea = document.getElementById('chat-area');
        chatArea.scrollTop = chatArea.scrollHeight;

        // Visual feedback on submit
        document.getElementById('chat-form').addEventListener('submit', function() {
            const btn = this.querySelector('button');
            btn.innerHTML = 'Memproses...';
            btn.style.opacity = '0.7';
            btn.style.pointerEvents = 'none';
        });
    </script>
</body>
</html>