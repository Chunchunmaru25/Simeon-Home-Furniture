<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Chatbot UI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .typing-dots {
            display: flex;
            align-items: center;
        }

        .dot {
            width: 4px;
            height: 4px;
            background-color: #6b7280;
            /* gray-500 */
            border-radius: 50%;
            margin: 0 2px;
            animation: bounce 1.4s infinite ease-in-out both;
        }

        .dot:nth-child(1) {
            animation-delay: -0.32s;
        }

        .dot:nth-child(2) {
            animation-delay: -0.16s;
        }

        .dot:nth-child(3) {
            animation-delay: 0s;
        }

        @keyframes bounce {

            0%,
            80%,
            100% {
                transform: scale(0);
            }

            40% {
                transform: scale(1);
            }
        }
    </style>
</head>

<body class="bg-gray-100 h-screen">

    <!-- Floating Chat Button -->
    <button id="chatToggle"
        class="fixed bottom-6 right-6 w-14 h-14 rounded-full bg-indigo-600 text-white shadow-lg flex items-center justify-center hover:bg-indigo-700 transition">
        💬
    </button>

    <!-- Chatbot Modal -->
    <div id="chatModal"
        class="fixed bottom-24 right-6 w-80 max-w-full bg-white rounded-xl shadow-xl flex flex-col hidden
           h-[520px]">


        <!-- Header -->
        <div class="bg-indigo-600 text-white px-4 py-3 rounded-t-xl flex justify-between items-center">
            <span class="font-semibold">AI Assistant</span>
            <button id="chatClose" class="text-white text-lg">✕</button>
        </div>

        <!-- Messages -->
        <div id="chatMessages" class="flex-1 overflow-y-auto p-4 space-y-3 bg-gray-50">

            <!-- Bot Message -->
            <div class="flex items-start">
                <div class="bg-gray-200 text-gray-800 px-3 py-2 rounded-lg max-w-[75%]">
                    Hi 👋 How can I help you today?
                </div>
            </div>

        </div>

        <!-- Input -->
        <div class="border-t p-3 flex gap-2">
            <input id="chatInput" type="text" placeholder="Type a message..."
                class="flex-1 border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring focus:ring-indigo-300">
            <button id="sendBtn" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                Send
            </button>
        </div>
    </div>

    <script>
        const chatToggle = document.getElementById('chatToggle');
        const chatModal = document.getElementById('chatModal');
        const chatClose = document.getElementById('chatClose');
        const chatInput = document.getElementById('chatInput');
        const sendBtn = document.getElementById('sendBtn');
        const chatMessages = document.getElementById('chatMessages');

        // Toggle Chat
        chatToggle.addEventListener('click', () => {
            chatModal.classList.toggle('hidden');
            chatInput.focus();
        });

        chatClose.addEventListener('click', () => {
            chatModal.classList.add('hidden');
        });

        // Send Message
        function sendMessage() {
            const message = chatInput.value.trim();
            if (!message) return;

            // User bubble
            const userMsg = document.createElement('div');
            userMsg.className = 'flex justify-end';
            userMsg.innerHTML = `
        <div class="bg-indigo-600 text-white px-3 py-2 rounded-lg max-w-[75%]">
            ${message}
        </div>
    `;
            chatMessages.appendChild(userMsg);
            chatInput.value = '';
            chatMessages.scrollTop = chatMessages.scrollHeight;

            // Fake typing indicator inside chatbox
            const typingMsg = document.createElement('div');
            typingMsg.className = 'flex items-start';
            typingMsg.id = 'typingMsg';
            typingMsg.innerHTML = `
        <div class="bg-gray-200 text-gray-800 px-3 py-2 rounded-lg max-w-[75%]">
            <div class="typing-dots">
                <div class="dot"></div>
                <div class="dot"></div>
                <div class="dot"></div>
            </div>
        </div>
    `;
            chatMessages.appendChild(typingMsg);
            chatMessages.scrollTop = chatMessages.scrollHeight;

            setTimeout(() => {
                // Remove typing indicator
                const typingElement = document.getElementById('typingMsg');
                if (typingElement) {
                    chatMessages.removeChild(typingElement);
                }

                // Bot reply placeholder
                const botMsg = document.createElement('div');
                botMsg.className = 'flex items-start';
                botMsg.innerHTML = `
            <div class="bg-gray-200 text-gray-800 px-3 py-2 rounded-lg max-w-[75%]">
                This is a placeholder reply. Backend goes here 🤖
            </div>
        `;
                chatMessages.appendChild(botMsg);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }, 1200);
        }

        sendBtn.addEventListener('click', sendMessage);

        chatInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') sendMessage();
        });
    </script>

</body>

</html>
