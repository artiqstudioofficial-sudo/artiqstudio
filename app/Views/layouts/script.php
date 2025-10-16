
    <!-- libraries JS -->
    <script src="<?= base_url("public/assets/vendor/bootstrap/bootstrap.bundle.min.js") ?>"></script>
    <script src="<?= base_url("public/assets/vendor/splide/splide.min.js") ?>"></script>
    <script src="<?= base_url("public/assets/vendor/splide/splide-extension-auto-scroll.min.js") ?>"></script>
    <script src="<?= base_url("public/assets/vendor/swiper/swiper-bundle.min.js") ?>"></script>
    <script src="<?= base_url("public/assets/vendor/animate-wow/wow.min.js") ?>"></script>
    <script src="<?= base_url("public/assets/vendor/fslightbox/fslightbox.js") ?>"></script>
    <script src="<?= base_url("public/assets/vendor/scrollspy/simple-scrollspy.min.js") ?>"></script>

    <!-- custom JS -->
    <script src="<?= base_url("public/assets/js/main.js") ?>"></script>
    <script src="<?= base_url("public/assets/js/tab.js") ?>"></script>
    <script src="<?= base_url("public/assets/js/accordion.js") ?>"></script>
    <script src="<?= base_url("public/assets/js/progressbar.js") ?>"></script>
    <script src="<?= base_url("public/assets/js/about-tab-1.js") ?>"></script>
    
    <script>
         document.addEventListener('DOMContentLoaded', () => {
            const N8N_WEBHOOK_URL = "https://artiqstudio.app.n8n.cloud/webhook/9097acad-4c28-4529-8b5b-ac818c590580";
            const sessionId = 'session_' + Math.random().toString(36).substring(2, 9);

            const chatToggleButton = document.getElementById('chat-toggle-button');
            const chatWindow = document.getElementById('chat-window');
            const closeButton = document.querySelector('.chat-header .close-button');
            const chatMessages = document.getElementById('chat-messages');
            const chatInput = document.getElementById('chat-input');
            const chatSendButton = document.getElementById('chat-send-button');
            const iconOpen = document.querySelector('.chat-icon-open');
            const iconClose = document.querySelector('.chat-icon-close');
            
            const toggleChat = () => {
                chatWindow.classList.toggle('active');
                const isActive = chatWindow.classList.contains('active');
                iconOpen.style.display = isActive ? 'none' : 'block';
                iconClose.style.display = isActive ? 'block' : 'none';
            };

            chatToggleButton.addEventListener('click', toggleChat);
            closeButton.addEventListener('click', toggleChat);

            const appendMessage = (text, className) => {
                const chatBody = document.getElementById('chat-messages');
                const messageElement = document.createElement('div');
                messageElement.className = `message ${className}`;
                
                const span = document.createElement('span');
                span.textContent = text;
                messageElement.appendChild(span);

                chatBody.appendChild(messageElement);
                chatBody.scrollTop = chatBody.scrollHeight;
            };
            
            const showTyping = () => {
                if (document.getElementById('typing-indicator')) return;
                const indicator = document.createElement('div');
                indicator.id = 'typing-indicator';
                indicator.className = 'message bot-message';
                indicator.innerHTML = `
                    <div class="typing-indicator">
                        <div class="typing-dot"></div><div class="typing-dot"></div><div class="typing-dot"></div>
                    </div>
                `;
                chatMessages.appendChild(indicator);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            };

            const removeTyping = () => {
                const indicator = document.getElementById('typing-indicator');
                if (indicator) indicator.remove();
            };

            const sendMessage = async () => {
                const messageText = chatInput.value.trim();
                if (messageText === '') return;

                appendMessage(messageText, 'user-message');
                chatInput.value = '';
                showTyping();

                try {
                    const response = await fetch(N8N_WEBHOOK_URL, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ message: messageText, sessionId: sessionId })
                    });

                    if (!response.ok) throw new Error(`Status ${response.status}`);
                    
                    const data = await response.json();
                    
                    removeTyping();

                    // =================== KODE BARU YANG DIPERBAIKI ===================
                    let botReply;
                    // Cek jika n8n mengirim array (default)
                    if (Array.isArray(data) && data[0]) {
                        botReply = data[0].reply;
                    // Cek jika n8n mengirim objek langsung
                    } else {
                        botReply = data.reply;
                    }
                    // Sediakan pesan fallback jika tidak ada balasan yang valid
                    botReply = botReply || "Maaf, terjadi sedikit kendala. Coba lagi nanti.";
                    // ===============================================================
                    
                    appendMessage(botReply, 'bot-message');

                } catch (error) {
                    console.error('Error saat berkomunikasi dengan n8n:', error);
                    removeTyping();
                    appendMessage("Oops! Terjadi kesalahan koneksi.", 'bot-message');
                }
            };

            chatSendButton.addEventListener('click', sendMessage);
            chatInput.addEventListener('keypress', (event) => {
                if (event.key === 'Enter') sendMessage();
            });
        });
    </script>
    </body>
</html>