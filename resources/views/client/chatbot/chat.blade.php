<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chatbot Anh Minh</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        .chat-container { max-width: 500px; margin: auto; background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        #chat-box { max-height: 400px; overflow-y: auto; margin-bottom: 10px; }
        .message { margin-bottom: 10px; padding: 8px; border-radius: 5px; }
        .user { background: #e6f3ff; color: #1a73e8; }
        .bot { background: #e6ffe6; color: #2e7d32; }
        .error { background: #ffe6e6; color: #d32f2f; }
        .input-group { display: flex; gap: 10px; }
        #msg { width: 80%; padding: 8px; border: 1px solid #ccc; border-radius: 5px; }
        #sendBtn { padding: 8px 15px; background: #4caf50; color: white; border: none; border-radius: 5px; cursor: pointer; }
        #sendBtn:disabled { background: #a5d6a7; cursor: not-allowed; }
    </style>
</head>
<body>
    <div class="chat-container">
        <h2>Chat với Anh Minh</h2>
        <div id="chat-box"></div>
        <div class="input-group">
            <input type="text" id="msg" placeholder="Nhập tin nhắn">
            <button id="sendBtn">Gửi</button>
        </div>
    </div>

    <script>
        const chatBox = document.getElementById('chat-box');
        const msgInput = document.getElementById('msg');
        const sendBtn = document.getElementById('sendBtn');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        function scrollToBottom() {
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        function addMessage(content, type) {
            const div = document.createElement('div');
            div.className = `message ${type}`;
            div.innerHTML = `<b>${type === 'user' ? 'Bạn' : 'Bot'}:</b> ${content}`;
            chatBox.appendChild(div);
            scrollToBottom();
        }

        sendBtn.addEventListener('click', async () => {
            const message = msgInput.value.trim();
            if (!message) return;

            addMessage(message, 'user');
            msgInput.value = '';
            sendBtn.disabled = true;

            try {
                const response = await fetch('/chat', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ message })
                });

                const data = await response.json();
                if (response.ok) {
                    addMessage(data.gemini || data.reply, 'bot');
                } else {
                    addMessage(data.error || 'Lỗi khi gọi API', 'error');
                }
            } catch (error) {
                addMessage('Lỗi kết nối: ' + error.message, 'error');
            } finally {
                sendBtn.disabled = false;
            }
        });
    </script>
</body>
</html>