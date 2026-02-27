<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Simple Chatbot</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .typing-dots {
            display: flex;
            gap: 4px;
        }

        .dot {
            width: 6px;
            height: 6px;
            background: #6b7280;
            border-radius: 50%;
            animation: bounce 1.2s infinite;
        }

        .dot:nth-child(2) {
            animation-delay: 0.2s;
        }

        .dot:nth-child(3) {
            animation-delay: 0.4s;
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
    <style>
        #openBtn {
            z-index: 9999999999999999999999999999999999999999;
        }

        #chatBox {
            z-index: 9999999999999999999999999999999999999999;
        }
    </style>
    <!-- Open Button -->
    <button id="openBtn"
        class="fixed bottom-20 right-6 w-14 h-14 rounded-full bg-indigo-600 text-white text-2xl shadow-lg hover:bg-indigo-700">
        💬
    </button>

    <!-- Chat Window -->
    <div id="chatBox"
        class="fixed bottom-24 right-6 w-80 bg-white rounded-xl shadow-2xl hidden flex flex-col h-[480px]">

        <!-- Header -->
        <div class="bg-indigo-600 text-white p-3 rounded-t-xl flex justify-between">
            <span>Simeon</span>
            <button id="closeBtn">×</button>
        </div>

        <!-- Messages -->
        <div id="chatMessages" class="flex-1 p-4 overflow-y-auto bg-gray-50 space-y-3">
        </div>

        <!-- Input -->
        <div id="chatInputArea" class="border-t p-3 flex gap-2 hidden">
            <input id="chatInput" class="flex-1 border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400"
                placeholder="Type a message...">
            <button id="sendBtn" class="bg-indigo-600 text-white px-4 rounded-lg">
                Send
            </button>
        </div>

    </div>
</body>

</html>
<script src="{{ asset('js/user/chatbot.js') }}"></script>
