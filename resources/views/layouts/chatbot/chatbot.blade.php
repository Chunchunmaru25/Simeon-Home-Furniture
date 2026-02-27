<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Simple Chatbot</title>
    <link rel="stylesheet" href="{{ asset('css/chatbot.css') }}">
</head>

<body>
    <style>
        #openBtn {
            z-index: 9999999999999999999999999999999999999999;
        }

        #chatBox {
            z-index: 9999999999999999999999999999999999999999;
        }
    </style>
    <!-- Open Button -->
    <button id="openBtn">
        💬
    </button>

    <!-- Chat Window -->
    <div id="chatBox" class="hidden">

        <!-- Header -->
        <div class="chat-header">
            <div class="rightside">
                <span>Simeon Home Furniture</span>
            </div>
            <div class="leftside">
                <button><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-arrows-angle-expand" viewBox="0 0 16 16">
                        <path fill-rule="evenodd"
                            d="M5.828 10.172a.5.5 0 0 0-.707 0l-4.096 4.096V11.5a.5.5 0 0 0-1 0v3.975a.5.5 0 0 0 .5.5H4.5a.5.5 0 0 0 0-1H1.732l4.096-4.096a.5.5 0 0 0 0-.707m4.344-4.344a.5.5 0 0 0 .707 0l4.096-4.096V4.5a.5.5 0 1 0 1 0V.525a.5.5 0 0 0-.5-.5H11.5a.5.5 0 0 0 0 1h2.768l-4.096 4.096a.5.5 0 0 0 0 .707" />
                    </svg></button>
                <button id="closeBtn"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                        fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16">
                        <path
                            d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z" />
                    </svg></button>
            </div>
        </div>

        <!-- Messages -->
        <div id="chatMessages">
        </div>

        <!-- Input -->
        <div id="chatInputArea" class="hidden">
            <input id="chatInput" placeholder="Type a message...">
            <button id="sendBtn">
                <svg width="30px" height="30px" viewBox="0 0 24.00 24.00" fill="none"
                    xmlns="http://www.w3.org/2000/svg" transform="matrix(-1, 0, 0, 1, 0, 0)">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path
                            d="M14.4376 15.3703L12.3042 19.5292C11.9326 20.2537 10.8971 20.254 10.525 19.5297L4.24059 7.2971C3.81571 6.47007 4.65077 5.56156 5.51061 5.91537L18.5216 11.2692C19.2984 11.5889 19.3588 12.6658 18.6227 13.0704L14.4376 15.3703ZM14.4376 15.3703L5.09594 6.90886"
                            stroke="#000000" stroke-width="0.744" stroke-linecap="round"></path>
                    </g>
                </svg>
            </button>
        </div>

    </div>
</body>

</html>
<script src="{{ asset('js/user/chatbot.js') }}"></script>
