<?php
    $setting = App\Models\Setting::first();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="referrer" content="no-referrer">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- SEO -->
    <meta name="description" content="<?php echo e($setting->site_description ?? ''); ?>">
    <meta name="keywords" content="<?php echo e($setting->site_keywords ?? ''); ?>">

    <!-- Title -->
    <title><?php echo e($setting->site_title ?? 'Source House'); ?></title>
    <link rel="icon" type="image/png" href="<?php echo e(asset('assets/img/logo1.png')); ?>">

    <!-- Favicon & Logo -->
    <?php if($setting && $setting->site_favicon): ?>
        <link rel="icon" href="<?php echo e(asset($setting->site_favicon)); ?>" type="image/x-icon">
    <?php endif; ?>
    <?php if($setting && $setting->site_logo): ?>
        <link rel="apple-touch-icon" href="<?php echo e(asset($setting->site_logo)); ?>">
    <?php endif; ?>

    <!-- Fonts & Icons -->
    <link href="https://fonts.cdnfonts.com/css/harmonyos-sans" rel="stylesheet" />
    <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.7.2/css/all.css" />

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- ✅ Owl Carousel LOCAL -->
    <link rel="stylesheet" href="<?php echo e(asset('assets/plugin/owlcarousel/assets/owl.carousel.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/plugin/owlcarousel/assets/owl.theme.default.min.css')); ?>">

    <?php echo $__env->yieldContent('css'); ?>

    <!-- Google Analytics -->
    <?php if(!empty($setting->google_analytics)): ?>
        <?php echo $setting->google_analytics; ?>

    <?php endif; ?>

    <style>
        body {
            font-family: "HarmonyOS Sans", sans-serif;
        }

        /* Popup Chat */
        #chatPopup {
            transform: scale(0.95) translateY(10px);
            opacity: 0;
            transition: all 0.3s ease-in-out;
        }
        #chatPopup.show {
            transform: scale(1) translateY(0);
            opacity: 1;
        }

        .message {
            position: relative;
            padding: 10px 14px;
            border-radius: 18px;
            max-width: 80%;
            font-size: 14px;
            word-wrap: break-word;
        }

        .user {
            background: #e6f3ff;
            color: #1a73e8;
            align-self: flex-end;
        }
        .user::after {
            content: '';
            position: absolute;
            right: -8px;
            top: 10px;
            border-width: 8px;
            border-style: solid;
            border-color: transparent transparent transparent #e6f3ff;
        }

        .bot {
            background: #e6ffe6;
            color: #2e7d32;
            align-self: flex-start;
        }
        .bot::after {
            content: '';
            position: absolute;
            left: -8px;
            top: 10px;
            border-width: 8px;
            border-style: solid;
            border-color: transparent #e6ffe6 transparent transparent;
        }

        .error {
            background: #ffe6e6;
            color: #d32f2f;
            align-self: center;
        }

        @media (max-width: 640px) {
            #chatPopup {
                width: 100%;
                height: 100vh;
                border-radius: 0;
                bottom: 0;
                right: 0;
            }
        }
    </style>
</head>

<body class="bg-[#f7f9fc] min-h-screen flex flex-col relative">

    <?php echo $__env->make('client.layouts.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('client.layouts.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <main class="flex-1 px-3 pt-[5rem] lg:pt-[8.5rem] lg:px-26">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <?php echo $__env->make('client.layouts.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!-- ✅ Chatbox Popup -->
    <div id="chatbox-container" class="fixed bottom-4 right-4 z-50">
        <!-- Nút mở chat -->
        <a href="<?php echo e(route('profile.ticket')); ?>" 
           class="absolute bottom-20 right-0 mb-4" 
           style="width:60px; height:60px;">
            <img src="<?php echo e(asset('assets/img/contact.gif')); ?>" 
                 alt="Hỗ trợ" 
                 class="rounded-full shadow-lg hover:scale-110 transition-transform duration-300">
        </a>
    
        <button id="openChatBtn"
            class="rounded-full shadow-lg transition-transform duration-300 hover:scale-110"
            style="
                width:60px;
                height:60px;
                background: url('/assets/img/chatbot1.gif') center/cover no-repeat white;
            ">
        </button>

        <!-- Popup Chat -->
        <div id="chatPopup"
            class="hidden w-80 h-[450px] bg-white rounded-xl shadow-xl mt-3 flex flex-col">

            <!-- Header -->
            <div class="flex justify-between items-center text-white px-4 py-3 rounded-t-xl" style="background-color: rgb(3 29 70);">
                <h2 class="text-lg font-semibold">Tư vấn viên AI</h2>
                <button id="closeChatBtn" class="hover:text-gray-200">
                    <i class="fa-solid fa-times text-xl"></i>
                </button>
            </div>

            <!-- Nội dung chat -->
            <div id="chat-box" class="flex-1 overflow-y-auto p-3 flex flex-col space-y-2 text-sm bg-gray-50"></div>

            <!-- Input -->
            <div class="p-3 border-t flex gap-2">
                <input type="text" id="msg" placeholder="Nhập tin nhắn..."
                    class="flex-1 border rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                <button id="sendBtn"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-full flex items-center justify-center">
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>
    <!-- ✅ End Chatbox -->

    <!-- ✅ Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- ✅ Owl Carousel LOCAL -->
    <script src="<?php echo e(asset('assets/plugin/owlcarousel/owl.carousel.min.js')); ?>"></script>

    <!-- Custom JS -->
    <script src="<?php echo e(asset('assets/js/api.js?v=' . time())); ?>"></script>
    <script src="<?php echo e(asset('assets/js/main.js?v=' . time())); ?>"></script>

    <!-- ✅ Chatbox Script -->
    <script>
        const openBtn = document.getElementById('openChatBtn');
        const closeBtn = document.getElementById('closeChatBtn');
        const chatPopup = document.getElementById('chatPopup');
        const chatBox = document.getElementById('chat-box');
        const msgInput = document.getElementById('msg');
        const sendBtn = document.getElementById('sendBtn');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        function typeMessage(content, type) {
            const div = document.createElement('div');
            div.className = `message ${type}`;
            div.innerHTML = `<b>${type === 'user' ? 'Bạn' : 'Meta AI'}:</b> <span id="typing-text"></span>`;
            chatBox.appendChild(div);
            scrollToBottom();
            const typingSpan = div.querySelector('#typing-text');
            let index = 0;
            const interval = setInterval(() => {
                typingSpan.textContent += content[index];
                index++;
                scrollToBottom();
                if (index >= content.length) clearInterval(interval);
            }, 30);
        }

        openBtn.addEventListener('click', () => {
            chatPopup.classList.remove('hidden');
            setTimeout(() => {
                chatPopup.classList.add('show');
                if (!chatBox.querySelector('.welcome-message')) {
                    typeMessage(
                        'Xin chào! Tôi là Meta, trợ lý ảo sẵn sàng hỗ trợ bạn khám phá các source code tại Source House. 😄',
                        'bot'
                    );
                    chatBox.lastChild.classList.add('welcome-message');
                }
            }, 10);
        });

        closeBtn.addEventListener('click', () => {
            chatPopup.classList.remove('show');
            setTimeout(() => chatPopup.classList.add('hidden'), 300);
        });

        function scrollToBottom() {
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        function addMessage(content, type) {
            const div = document.createElement('div');
            div.className = `message ${type}`;
            div.innerHTML = `<b>${type === 'user' ? 'Bạn' : (type === 'Meta AI' ? 'Meta AI' : 'Lỗi')}:</b> ${content}`;
            chatBox.appendChild(div);
            scrollToBottom();
        }

        function showTyping() {
            const typing = document.createElement('div');
            typing.className = 'message bot';
            typing.id = 'typing';
            typing.innerHTML = `<b>Meta AI:</b> Đang suy nghĩ...`;
            chatBox.appendChild(typing);
            scrollToBottom();
        }

        function hideTyping() {
            const typing = document.getElementById('typing');
            if (typing) typing.remove();
        }

        sendBtn.addEventListener('click', async () => {
            const message = msgInput.value.trim();
            if (!message) return;

            addMessage(message, 'user');
            msgInput.value = '';
            sendBtn.disabled = true;

            showTyping();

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
                hideTyping();

                if (response.ok) {
                    addMessage(data.gemini || data.reply || 'Bot không trả lời.', 'Meta AI');
                } else {
                    addMessage(data.error || 'Lỗi khi gọi API', 'error');
                }
            } catch (error) {
                hideTyping();
                addMessage('Lỗi kết nối: ' + error.message, 'error');
            } finally {
                sendBtn.disabled = false;
            }
        });

        let _AjaxHandler = new AjaxHandler();
    </script>

    <?php echo $__env->yieldContent('script'); ?>
</body>
</html>
<?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/client/app.blade.php ENDPATH**/ ?>