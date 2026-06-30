<style>

/* =========================
   FLOAT BUTTON (PREMIUM)
========================= */
.ai-float-btn {
    position: fixed;
    bottom: 25px;
    right: 25px;
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg,#0B3C6F,#145EA8);
    color: white;
    font-size: 30px;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: pointer;
    z-index: 99999;
    box-shadow: 0 20px 40px rgba(0,0,0,.25);
    animation: float 3s ease-in-out infinite;
    transition: .3s;
}

.ai-float-btn:hover {
    transform: scale(1.1);
}

.ai-pulse {
    position: absolute;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    background: rgba(20,94,168,0.4);
    animation: pulse 2s infinite;
}

/* =========================
   CHAT WINDOW (GLASS UI)
========================= */
.ai-chat-box {
    position: fixed;
    bottom: 105px;
    right: 25px;
    width: 380px;
    max-width: 92%;
    height: 520px;
    background: rgba(255,255,255,0.75);
    backdrop-filter: blur(18px);
    border-radius: 20px;
    overflow: hidden;
    display: none;
    flex-direction: column;
    z-index: 99999;
    box-shadow: 0 25px 60px rgba(0,0,0,.25);
}

/* HEADER */
.ai-header {
    background: linear-gradient(135deg,#0B3C6F,#145EA8);
    color: white;
    padding: 14px;
    font-weight: 600;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.ai-status {
    font-size: 12px;
    color: #7CFF7C;
}

/* BODY */
.ai-body {
    flex: 1;
    overflow-y: auto;
    padding: 14px;
    font-size: 14px;
}

/* MESSAGE */
.ai-msg {
    padding: 10px 12px;
    margin-bottom: 10px;
    border-radius: 12px;
    max-width: 85%;
    line-height: 1.4;
    animation: fadeIn .2s ease;
}

.ai-msg.bot {
    background: #f1f5f9;
}

.ai-msg.user {
    background: #0B3C6F;
    color: white;
    margin-left: auto;
}

/* QUICK ACTIONS */
.ai-suggestions {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 8px;
}

.ai-suggestions button {
    border: none;
    background: linear-gradient(135deg,#FAAF19,#ffcc4d);
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 12px;
    cursor: pointer;
    transition: .2s;
}

.ai-suggestions button:hover {
    transform: translateY(-2px);
}

/* FOOTER */
.ai-footer {
    display: flex;
    gap: 6px;
    padding: 10px;
    border-top: 1px solid #ddd;
    background: white;
}

/* TYPING DOTS */
.typing {
    display: flex;
    gap: 4px;
    padding: 8px 12px;
}

.typing span {
    width: 6px;
    height: 6px;
    background: #999;
    border-radius: 50%;
    animation: blink 1.4s infinite;
}

.typing span:nth-child(2) { animation-delay: .2s; }
.typing span:nth-child(3) { animation-delay: .4s; }

/* ANIMATIONS */
@keyframes float {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

@keyframes pulse {
    0% { transform: scale(1); opacity: .6; }
    100% { transform: scale(1.7); opacity: 0; }
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(5px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes blink {
    0%,100% { opacity: .3; }
    50% { opacity: 1; }
}

</style>
<!-- AI Floating Button -->
<div class="ai-float-btn" onclick="toggleAI()">
    🤖
    <span class="ai-pulse"></span>
</div>

<!-- AI Chat Window -->
<div class="ai-chat-box shadow-lg" id="aiBox">

    <div class="ai-header">
        🤖 ZFI AI Assistant
        <span class="ai-status">● Online</span>
        <button class="btn-close btn-close-white" onclick="toggleAI()"></button>
    </div>

    <div class="ai-body" id="chatBody">

        <div class="ai-msg bot">
            👋 Hello! I'm ZFI Assistant.<br>
            How can I help you today?
        </div>

        <div class="ai-suggestions">
            <button onclick="sendQuick('programs')">🎓 Programs</button>
            <button onclick="sendQuick('apply')">📄 Apply</button>
            <button onclick="sendQuick('tuition')">💰 Tuition</button>
            <button onclick="sendQuick('contact')">📞 Contact</button>
        </div>

    </div>

    <div class="ai-footer">

        <input type="text" id="userInput"
               class="form-control"
               placeholder="Ask something..."
               onkeydown="if(event.key==='Enter') sendMessage()">

        <button class="btn btn-primary" onclick="sendMessage()">
            Send
        </button>

    </div>

</div>

<script>

function toggleAI() {
    let box = document.getElementById("aiBox");
    box.style.display = (box.style.display === "flex") ? "none" : "flex";
}

/* =========================
   SEND MESSAGE
========================= */
function sendMessage() {

    let input = document.getElementById("userInput");
    let msg = input.value.trim();
    if (!msg) return;

    addMessage(msg, 'user');
    input.value = "";

    showTyping();

    setTimeout(() => {
        botReply(msg.toLowerCase());
    }, 900);
}

/* QUICK ACTIONS */
function sendQuick(type) {

    let msgMap = {
        programs: "Tell me about programs",
        apply: "How do I apply?",
        tuition: "What is tuition fee?",
        contact: "Contact information",
        scholarship: "Scholarships available?"
    };

    addMessage(msgMap[type], 'user');

    showTyping();

    setTimeout(() => {
        botReply(type);
    }, 900);
}

/* ADD MESSAGE */
function addMessage(text, type) {

    let chat = document.getElementById("chatBody");

    let div = document.createElement("div");
    div.classList.add("ai-msg", type);
    div.innerHTML = text;

    chat.appendChild(div);
    chat.scrollTop = chat.scrollHeight;
}

/* TYPING INDICATOR */
function showTyping() {

    let chat = document.getElementById("chatBody");

    let typing = document.createElement("div");
    typing.classList.add("typing");
    typing.id = "typingBox";

    typing.innerHTML = `
        <span></span>
        <span></span>
        <span></span>
    `;

    chat.appendChild(typing);
    chat.scrollTop = chat.scrollHeight;
}

/* REMOVE TYPING */
function removeTyping() {
    let t = document.getElementById("typingBox");
    if (t) t.remove();
}

/* =========================
   INTELLIGENT DUMMY RESPONSES
========================= */
function botReply(input) {

    removeTyping();

    let response = "";

    /* GREETING */
    if (input.includes("hi") || input.includes("hello")) {
        response = "👋 Welcome to Zakat Foundation Institute.\nHow can I assist you today?";
    }

    /* PROGRAMS */
    else if (input.includes("program")) {
        response =
        "🎓 We offer the following programs:\n\n" +
        "• Master of Arts (M.A)\n" +
        "• Graduate Certificate\n\n" +
        "Both programs are designed for advanced Islamic and academic studies.";
    }

    /* APPLY */
    else if (input.includes("apply")) {
        response =
        "📄 Application Process:\n\n" +
        "1. Fill online application form\n" +
        "2. Submit required documents\n" +
        "3. Wait for admission review\n\n" +
        "You can apply anytime through our website.";
    }

    /* TUITION */
    else if (input.includes("tuition")) {
        response =
        "💰 Tuition Information:\n\n" +
        "Fees vary by program.\nScholarships are available for eligible students.\nContact admissions for detailed breakdown.";
    }

    /* SCHOLARSHIP */
    else if (input.includes("scholar")) {
        response =
        "🎁 Scholarship Program:\n\n" +
        "ZFI offers need-based scholarships supported by Zakat Foundation.\nEligibility is reviewed during admission.";
    }

    /* CONTACT */
    else if (input.includes("contact")) {
        response =
        "📞 Contact Information:\n\n" +
        "Email: admissions@zfi.edu\nPhone: +92 XXX XXXXXXX\nOffice Hours: Mon–Fri";
    }

    /* DEFAULT SMART FALLBACK */
    else {
        response =
        "🤖 I can help you with:\n\n" +
        "• Admissions\n• Programs\n• Tuition\n• Scholarships\n• Contact Info\n\n" +
        "Please select a topic or ask a question.";
    }

    typeMessage(response);
}

/* TYPE EFFECT */
function typeMessage(text) {

    let chat = document.getElementById("chatBody");

    let div = document.createElement("div");
    div.classList.add("ai-msg", "bot");

    chat.appendChild(div);

    let i = 0;

    function typing() {
        if (i < text.length) {
            div.innerHTML += text.charAt(i) === "\n" ? "<br>" : text.charAt(i);
            i++;
            setTimeout(typing, 10);
        }
    }

    typing();

    chat.scrollTop = chat.scrollHeight;
}

</script>
