<script>
function initializeZfiAssistant() {
    const chatbot = document.getElementById("zfi-chatbot");
    const chatWindow = document.getElementById("zfi-chat-window");
    const launcher = document.getElementById("zfi-chat-launcher");
    const closeButton = document.getElementById("zfi-close-chat");
    const restartButton = document.getElementById("zfi-restart-chat");
    const messages = document.getElementById("zfi-chat-messages");
    const chatForm = document.getElementById("zfi-chat-form");
    const chatInput = document.getElementById("zfi-chat-input");
    const questionArea = document.getElementById("zfi-question-area");
    const questionButtons = document.querySelectorAll(".zfi-question");
    const hideSuggestions = document.getElementById(
      "zfi-hide-suggestions"
    );
    const notification = document.getElementById(
      "zfi-chat-notification"
    );
    const dismissNotification = document.getElementById(
      "zfi-dismiss-notification"
    );

    let conversationStarted = false;
    let responseInProgress = false;

    function openChat() {
      chatbot.classList.add("chat-open");
      chatWindow.setAttribute("aria-hidden", "false");
      launcher.setAttribute("aria-expanded", "true");
      launcher.setAttribute("aria-label", "Close ZFI virtual assistant");
      notification.classList.add("is-hidden");

      if (!conversationStarted) {
        startConversation();
      }

      window.setTimeout(function () {
        chatInput.focus();
      }, 350);
    }

    function closeChat() {
      chatbot.classList.remove("chat-open");
      chatWindow.setAttribute("aria-hidden", "true");
      launcher.setAttribute("aria-expanded", "false");
      launcher.setAttribute("aria-label", "Open ZFI virtual assistant");
      launcher.focus();
    }

    function toggleChat() {
      if (chatbot.classList.contains("chat-open")) {
        closeChat();
      } else {
        openChat();
      }
    }

    function startConversation() {
      conversationStarted = true;
      messages.innerHTML = "";
      questionArea.classList.remove("is-hidden");

      addBotMessage(
        "Assalamu Alaikum! Ask me about this website. I use published content and link to my sources. Demo profiles are fictional. Please avoid sharing private information."
      );
    }

    function restartConversation() {
      responseInProgress = false;
      conversationStarted = false;
      startConversation();
    }

    function createMessage(message, sender) {
      const messageRow = document.createElement("div");
      const messageContent = document.createElement("div");

      messageRow.className =
        "zfi-message " +
        (sender === "user"
          ? "zfi-user-message"
          : "zfi-bot-message");

      if (sender === "bot") {
        const avatar = document.createElement("div");

        avatar.className = "zfi-message-avatar";
        avatar.textContent = "Z";
        avatar.setAttribute("aria-hidden", "true");

        messageRow.appendChild(avatar);
      }

      messageContent.className = "zfi-message-content";
      messageContent.textContent = message;

      messageRow.appendChild(messageContent);
      messages.appendChild(messageRow);
      scrollToLatestMessage();

      return messageRow;
    }

    function addBotMessage(message) {
      createMessage(message, "bot");
    }

    function addUserMessage(message) {
      createMessage(message, "user");
    }

    function showTypingIndicator() {
      const typingRow = document.createElement("div");
      const avatar = document.createElement("div");
      const typingBubble = document.createElement("div");

      typingRow.className =
        "zfi-message zfi-bot-message zfi-typing-message";

      avatar.className = "zfi-message-avatar";
      avatar.textContent = "Z";

      typingBubble.className =
        "zfi-message-content zfi-typing";

      typingBubble.innerHTML =
        "<span></span><span></span><span></span>";

      typingRow.appendChild(avatar);
      typingRow.appendChild(typingBubble);
      messages.appendChild(typingRow);

      scrollToLatestMessage();

      return typingRow;
    }

    async function answerQuestion(question) {
      if (!question || responseInProgress) return;
      responseInProgress = true;
      questionArea.classList.add("is-hidden");
      restartButton.disabled = true;
      chatInput.disabled = true;
      addUserMessage(question);
      chatInput.value = "";
      const typingIndicator = showTypingIndicator();
      const controller = new AbortController();
      const timeout = window.setTimeout(() => controller.abort(), 26000);
      try {
        const response = await fetch(chatbot.dataset.endpoint, {
          method: "POST", credentials: "same-origin", signal: controller.signal,
          headers: {"Content-Type":"application/json", "Accept":"application/json", "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content},
          body: JSON.stringify({message: question})
        });
        if (!response.ok) throw new Error(response.status === 429 ? "Please wait a minute before sending another question." : response.status === 419 ? "Your session expired. Refresh the page and try again." : "The assistant is temporarily unavailable. Please try again.");
        const data = await response.json();
        typingIndicator.remove();
        const row = createMessage(data.answer, "bot");
        const content = row.querySelector('.zfi-message-content');
        content.style.whiteSpace = "pre-line";
        for (const source of (data.sources || [])) {
          const url = new URL(source.url, location.origin);
          if (url.origin !== location.origin) continue;
          const link = document.createElement('a');
          link.href = url.href; link.textContent = source.title;
          link.style.display = 'block'; link.style.marginTop = '8px';
          content.appendChild(link);
        }
        const label = document.createElement('small');
        label.textContent = data.mode === 'openai' ? 'AI answer • Verify details using the sources above.' : 'Website content • Sources above.';
        label.style.display='block'; label.style.marginTop='8px'; content.appendChild(label);
        scrollToLatestMessage();
      } catch (error) {
        typingIndicator.remove();
        addBotMessage(error.name === 'AbortError' ? 'The request took too long. Please try again.' : error.message);
      } finally {
        window.clearTimeout(timeout);
        responseInProgress = false; restartButton.disabled = false; chatInput.disabled = false; chatInput.focus();
      }
    }

    function scrollToLatestMessage() {
      window.requestAnimationFrame(function () {
        messages.scrollTop = messages.scrollHeight;
      });
    }

    launcher.addEventListener("click", toggleChat);
    closeButton.addEventListener("click", closeChat);
    restartButton.addEventListener("click", restartConversation);

    chatForm.addEventListener("submit", function (event) {
      event.preventDefault();

      const question = chatInput.value.trim();

      if (question) {
        answerQuestion(question);
      }
    });

    questionButtons.forEach(function (button) {
      button.addEventListener("click", function () {
        const question = button.getAttribute("data-question");

        answerQuestion(question);
      });
    });

    hideSuggestions.addEventListener("click", function () {
      questionArea.classList.add("is-hidden");
    });

    dismissNotification.addEventListener("click", function () {
      notification.classList.add("is-hidden");
    });

    document.addEventListener("keydown", function (event) {
      if (
        event.key === "Escape" &&
        chatbot.classList.contains("chat-open")
      ) {
        closeChat();
      }
    });

    /*
     * Automatically hide the welcome notification
     * after eight seconds.
     */
    window.setTimeout(function () {
      notification.classList.add("is-hidden");
    }, 8000);
  }
if(document.readyState === "loading") { document.addEventListener("DOMContentLoaded", initializeZfiAssistant, {once:true}); } else { initializeZfiAssistant(); }

</script>
