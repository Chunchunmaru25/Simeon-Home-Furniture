// GET ELEMENTS
const openBtn = document.getElementById("openBtn");
const closeBtn = document.getElementById("closeBtn");
const chatBox = document.getElementById("chatBox");
const messages = document.getElementById("chatMessages");
const inputArea = document.getElementById("chatInputArea");
const input = document.getElementById("chatInput");
const sendBtn = document.getElementById("sendBtn");

// FETCH HISTORY
let chatHistory = JSON.parse(sessionStorage.getItem("C_HTR")) || [];

if (chatHistory.length > 0) {

    const endChat = chatHistory[chatHistory.length - 1].text;

    if (endChat.trim().includes("Hi! I'm Simeon your virtual assistant, what do you like?")) {
        chatHistory.forEach(element => {
            addMessage(element.text, element.sender, false);
        });
        chatBox.classList.remove('hidden');
        showOptions();
    }
    else {
        chatHistory.forEach(element => {
            addMessage(element.text, element.sender, false);
        });
        chatBox.classList.remove('hidden');
        sendGetStarted("get started");
    }
} else {
    showStartButton();
}

// ========================================================================================================= GET STARTED ======================================================================================== //

// SHOW START BUTTON
function showStartButton() {
    const wrapper = document.createElement("div");
    wrapper.className = "flex justify-center";

    const btn = document.createElement("button");
    btn.textContent = '"Get Started"';
    btn.className = "bg-blue-600 text-white px-6 py-2 rounded-lg absolute bottom-0 mb-3";
    btn.addEventListener("click", startChat);

    wrapper.appendChild(btn);
    messages.appendChild(wrapper);
}

// START CHAT
function startChat() {
    messages.innerHTML = "";
    sendGetStarted("Get Started");
}
function sendGetStarted(startMessage = null) {
    const message = startMessage.trim().toLowerCase();

    if (message === "get started") {
        showTyping();
        setTimeout(() => {
            removeTyping();
            addMessage("Hi! I'm Simeon your virtual assistant, what do you like?", "bot");
            showTyping();
            setTimeout(() => {
                showOptions();
                removeTyping();
                scrollToBottom();
            }, 1000)
        }, 1000)
    }
}

// SHOW BUTTON OPTIONS
function showOptions() {
    const container = document.createElement("div");
    container.className = "bg-gray-200 px-4 py-2 rounded-xl max-w-[80%] text-left break-words whitespace-normal";

    const mainOption = [
        { id: "faqs", text: "Frequently Ask Question" },
        { id: "account", text: "Account" },
        { id: "ar", text: "Augmented Reality" }
    ]
    mainOption.forEach(option => {
        const btn = document.createElement("button");
        btn.textContent = option.text;
        btn.className = "bg-blue-500 text-white px-3 py-1.5 rounded w-full my-1 text-left break-words whitespace-normal";
        btn.addEventListener("click", () => {
            sendUserMessage(option.id, option.text);
        });
        container.appendChild(btn);
    });

    messages.appendChild(container);
    scrollToBottom();
}



// ========================================================================================================= MAIN CHAT ======================================================================================== //
// SEND USER MESSAGE
function sendUserMessage(id = null, text = null) {

    const optionId = id.trim().toLowerCase();
    const message = text || input.value.trim();
    if (!message) return;
    if (!optionId) return;

    addMessage(message, "user");

    input.value = "";
    botReply(optionId);
}
// RESPONSE
function botReply(userText) {

    const text = userText.toLowerCase();

    // MAIN OPTION
    if (text === "faqs") {
        showTyping();
        setTimeout(() => {
            removeTyping();
            addMessage("Here's Our FAQ'S", "bot");
            showTyping();
            setTimeout(() => {
                showFaqs();
                removeTyping();
                scrollToBottom();
            }, 1000)
        }, 1000)
    } else if (text === "account") {
        showTyping();
        setTimeout(() => {
            removeTyping();
            addMessage("What would you like?", "bot");
            showTyping();
            setTimeout(() => {
                showAccounts();
                removeTyping();
                scrollToBottom();
            }, 1000)
        }, 1000)
    } else if (text === "ar") {

    }
    // END QUESTION
    else if (text === "menu") {
        showOptions();
        scrollToBottom();
    } else if (text === "clearchat") {
        DeleteSession();
    } else {
        addMessage("Sorry, i cant understand that.", "bot");
        endQuestion();
        scrollToBottom();
    }
}
// ========================================================================================================= FAQS ======================================================================================== //

function showFaqs() {
    const container = document.createElement('div');
    container.className = "bg-gray-200 px-4 py-2 rounded-xl max-w-[80%] text-left break-words whitespace-normal";

    const Faqs = [
        { id: "shippingperiod", text: "How long does delivery take?" },
        { id: "fee", text: "Is the shipping fee being free or need extra payment?" },
        { id: "warranty", text: "Is there a warranty for damage or defect?" },
        { id: "visit", text: "Can i take visit to see the actual product?" },
        { id: "hours", text: "What are your store hours?" },
        { id: "deliver", text: "Do you offer delivery services?" },
        { id: "assembly", text: "Do you offer assembly services?" },
        { id: "payment", text: "What payment methods do you accept?" },
        { id: "return", text: "Can I return or exchange furniture?" },
        { id: "reserve", text: "Can I reserve an item before purchasing?" },
        { id: "custom", text: "Do you offer custom furniture?" },
        { id: "checkitem", text: "How can I check if an item is in stock?" },
        { id: "offers", text: "Do you offer discounts or promotions?" },
        { id: "damaged", text: "What should I do if my item arrives damaged?" },
        { id: "installment", text: "Do you have installment payment options?" },
        { id: "support", text: "How do I contact customer support?" },
    ]

    Faqs.forEach(faqs => {
        const btn = document.createElement('button');
        btn.textContent = faqs.text;
        btn.className = "bg-blue-500 text-white px-3 py-1.5 rounded w-full my-1 text-left break-words whitespace-normal";
        btn.addEventListener('click', () => {
            faqsMessage(faqs.id, faqs.text);
        })
        container.appendChild(btn);
    });
    messages.appendChild(container);
    scrollToBottom;
}

function faqsMessage(id = null, text = null) {
    const idMsg = id.trim().toLowerCase();
    const textMsg = text.trim().toLowerCase();

    addMessage(textMsg, "user");

    input.value = "";
    faqsReply(idMsg);
}

function faqsReply(id) {
    const idMsg = id.trim().toLowerCase();

    if (idMsg === "shippingperiod") {
        addMessage("ditoka mag add to cart", "bot");
    } else if (idMsg === "fee") {
        addMessage("cutomize mo mama mo", "bot")
    } else {
        addMessage("Sorry, i couldn't understand that. Please refer to this choices.")
        showOptions();
    }
}
// ========================================================================================================= AUGMENTED REALITY ======================================================================================== //

// ========================================================================================================= ACCOUNTS ======================================================================================== //
function showAccounts() {
    const container = document.createElement('div')
    container.className = "bg-gray-200 px-4 py-2 rounded-xl max-w-[80%] text-left break-words whitespace-normal"

    const accounts = [
        { id: "create", text: "How to Create Account?" },
        { id: "login", text: "How to Login Account?" },
        { id: "changepass", text: "I want to change my account password" },
        { id: "forgotpass", text: "I forgot my password" },
    ]

    accounts.forEach(accs => {
        const btn = document.createElement('button');
        btn.textContent = accs.text;
        btn.className = "bg-blue-500 text-white px-3 py-1.5 rounded w-full my-1 text-left break-words whitespace-normal";
        btn.addEventListener('click', () => {
            accountMessage(accs.id, accs.text);
        });
        container.appendChild(btn);
    })
    messages.appendChild(container);
    scrollToBottom();
}

function accountMessage(id = null, text = null) {
    const idMsg = id.trim().toLowerCase();
    const textMsg = id.trim();

    addMessage(textMsg, "user");

    input.value = "";
    accountsReply(idMsg);
}

function accountsReply(id) {
    const idMsg = id.trim().toLowerCase();

    if (idMsg === "create") {
        showTyping();
        setTimeout(() => {
            removeTyping();
            addMessage("create?", "bot");
            showTyping();
            setTimeout(() => {
                removeTyping();
                scrollToBottom();
            }, 1000)
        }, 1000)
    } else if (idMsg === "login") {
        showTyping();
        setTimeout(() => {
            removeTyping();
            addMessage("login", "bot");
            showTyping();
            setTimeout(() => {
                removeTyping();
                scrollToBottom();
            }, 1000)
        }, 1000)
    } else {
        addMessage("Sorry, i couldn't understand that. Please refer to this choices.")
        showOptions();
    }
}
// ========================================================================================================= ADD MESSAGE ======================================================================================== //
// ADD MESSAGE 
function addMessage(text, sender, shouldSave = true) {

    const row = document.createElement("div");

    row.className = sender === "user"
        ? "flex justify-end"
        : "flex";

    const bubble = document.createElement("div");

    bubble.className =
        sender === "user"
            ? "bg-indigo-600 text-white px-4 py-2 rounded-xl max-w-[80%] text-left break-words whitespace-normal"
            : "bg-gray-200 px-4 py-2 rounded-xl max-w-[80%] text-left break-words whitespace-normal";

    bubble.innerHTML = text;

    row.appendChild(bubble);
    messages.appendChild(row);

    if (shouldSave) {
        SaveSession(text, sender);
    }

    scrollToBottom();
}

// ========================================================================================================= END QUESTION ======================================================================================== //
// END QUESTION
function endQuestion() {
    const container = document.createElement("div");
    container.className = "bg-gray-200 px-4 py-2 rounded-xl max-w-[80%] text-left break-words whitespace-normal";

    const end = [
        { id: "menu", text: "Menu" },
        { id: "clearchat", text: "Clear Chat" }
    ]
    end.forEach(option => {
        const btn = document.createElement("button");
        btn.textContent = option.text;
        btn.className = "bg-blue-500 text-white px-3 py-1.5 rounded w-full my-1 text-left break-words whitespace-normal";
        btn.addEventListener("click", () => {
            sendUserMessage(option.id, option.text);
        });
        container.appendChild(btn);
    });

    messages.appendChild(container);
    scrollToBottom();
}

// ========================================================================================================= OTHERS ======================================================================================== //

// OPEN / CLOSE
openBtn.addEventListener("click", openChat);
closeBtn.addEventListener("click", closeChat);

function openChat() {
    chatBox.classList.remove("hidden");

    if (messages.children.length === 0) {
        showStartButton();
    } else {
        scrollToBottom();
    }
}
function closeChat() {
    chatBox.classList.add("hidden");
}

// SAVE SESSION
function SaveSession(text, sender) {
    let chatHistory = JSON.parse(sessionStorage.getItem("C_HTR")) || [];
    chatHistory.push({ text, sender });
    sessionStorage.setItem("C_HTR", JSON.stringify(chatHistory));
}

function DeleteSession() {
    sessionStorage.removeItem("C_HTR");
    messages.innerHTML = "";
    showStartButton();
}

// BLOCK INPUT DISABLED
function blockInput() {
    input.setAttribute("disabled", "");
}

// BLOCK INPUT ENABLED
function enableInput() {
    input.removeAttribute("disabled", "")
}

function removeHiddenInput() {
    inputArea.classList.remove("hidden");
}
// INPUT SHOW
function addHiddenInput() {
    inputArea.classList.add("hidden");
}

function showTyping() {
    const row = document.createElement("div");
    row.id = "typing";
    row.className = "flex";

    row.innerHTML = `
    <div class="bg-gray-200 px-4 py-3 rounded-xl">
        <div class="typing-dots">
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
        </div>
    </div>
    `;

    messages.appendChild(row);
    scrollToBottom();
}

function removeTyping() {
    const typing = document.getElementById("typing");
    if (typing) typing.remove();
}

// SCROLL
function scrollToBottom() {
    messages.scrollTop = messages.scrollHeight;
}

// WHEN CHAT INPUT IS OPEN
sendBtn.addEventListener("click", () => sendUserMessage());
input.addEventListener("keydown", e => {
    if (e.key === "Enter") {
        sendUserMessage();
    }
});

// TIMER
let timer = null;

function setTimer(timeFrame = 60) {
    let timeLeft = timeFrame ?? null;


    timer = setInterval(() => {
        console.log(timeLeft);
        timeLeft--;

        if (timeLeft < 0) {
            clearInterval(timer);
            timer = null;
            // console.log("Time's up!");
            const open = chatBox.classList.contains('hidden');
            if (open) {
                chatBox.classList.remove('hidden')
            }
            showTypingFor(800, () => endQuestion());
        }
    }, 1000);
}

function removeTimer() {
    if (timer !== null) {
        clearInterval(timer);
        timer = null;
        // console.log("Timer cancelled");
    }
}