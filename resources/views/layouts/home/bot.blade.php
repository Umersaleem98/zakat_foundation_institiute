<!-- =========================================================
     ZFI FLOATING CHATBOT START
========================================================== -->

<div class="zfi-chatbot" id="zfi-chatbot">

  <!-- Chat Window -->
  <section
    class="zfi-chat-window"
    id="zfi-chat-window"
    aria-label="ZFI virtual assistant"
    aria-hidden="true"
  >
    <!-- Header -->
    <header class="zfi-chat-header">

      <div class="zfi-chat-agent">
        <div class="zfi-agent-avatar">

          <!-- Animated Robot Icon -->
          <svg
            viewBox="0 0 64 64"
            role="img"
            aria-label="ZFI assistant robot"
          >
            <line
              class="zfi-robot-antenna"
              x1="32"
              y1="13"
              x2="32"
              y2="20"
            />

            <circle
              class="zfi-robot-antenna-light"
              cx="32"
              cy="10"
              r="4"
            />

            <rect
              class="zfi-robot-head"
              x="13"
              y="19"
              width="38"
              height="31"
              rx="10"
            />

            <circle
              class="zfi-robot-eye"
              cx="25"
              cy="33"
              r="4"
            />

            <circle
              class="zfi-robot-eye"
              cx="39"
              cy="33"
              r="4"
            />

            <path
              class="zfi-robot-mouth"
              d="M25 42 Q32 47 39 42"
            />

            <line
              class="zfi-robot-ear"
              x1="13"
              y1="31"
              x2="8"
              y2="31"
            />

            <line
              class="zfi-robot-ear"
              x1="51"
              y1="31"
              x2="56"
              y2="31"
            />
          </svg>

          <span class="zfi-agent-status"></span>
        </div>

        <div class="zfi-agent-information">
          <h3>ZFI Assistant</h3>

          <p>
            <span></span>
            Online now
          </p>
        </div>
      </div>

      <div class="zfi-chat-header-actions">

        <button
          type="button"
          class="zfi-chat-action"
          id="zfi-restart-chat"
          aria-label="Restart conversation"
          title="Restart conversation"
        >
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <path
              d="M20 11a8 8 0 1 0-2.34 5.66M20 4v7h-7"
            />
          </svg>
        </button>

        <button
          type="button"
          class="zfi-chat-action"
          id="zfi-close-chat"
          aria-label="Close chatbot"
        >
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <line x1="6" y1="6" x2="18" y2="18"></line>
            <line x1="18" y1="6" x2="6" y2="18"></line>
          </svg>
        </button>

      </div>
    </header>

    <!-- Welcome Banner -->
    <div class="zfi-chat-welcome">
      <div>
        <span>Welcome to ZFI</span>
        <strong>How can we help you today?</strong>
      </div>

      <svg viewBox="0 0 80 55" aria-hidden="true">
        <circle cx="52" cy="27" r="23"></circle>
        <circle cx="65" cy="11" r="7"></circle>
        <circle cx="31" cy="43" r="9"></circle>
      </svg>
    </div>

    <!-- Messages -->
    <div
      class="zfi-chat-messages"
      id="zfi-chat-messages"
      aria-live="polite"
    ></div>

    <!-- Suggested Questions -->
    <div
      class="zfi-question-area"
      id="zfi-question-area"
    >
      <div class="zfi-question-heading">
        <span>Suggested questions</span>
        <button
          type="button"
          id="zfi-hide-suggestions"
          aria-label="Hide suggested questions"
        >
          Hide
        </button>
      </div>

      <div class="zfi-question-list">

        <button
          type="button"
          class="zfi-question"
          data-question="What programs does ZFI offer?"
        >
          <span class="zfi-question-icon">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M3 10 12 5l9 5-9 5-9-5Z"></path>
              <path d="M7 12.5V17c3 2 7 2 10 0v-4.5"></path>
            </svg>
          </span>

          <span>What programs does ZFI offer?</span>

          <span class="zfi-question-arrow">›</span>
        </button>

        <button
          type="button"
          class="zfi-question"
          data-question="How can I apply for admission?"
        >
          <span class="zfi-question-icon">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M6 3h9l3 3v15H6V3Z"></path>
              <path d="M14 3v4h4"></path>
              <path d="M9 12h6M9 16h6"></path>
            </svg>
          </span>

          <span>How can I apply for admission?</span>

          <span class="zfi-question-arrow">›</span>
        </button>

        <button
          type="button"
          class="zfi-question"
          data-question="What is the ZFI Fellowship?"
        >
          <span class="zfi-question-icon">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <circle cx="9" cy="8" r="3"></circle>
              <circle cx="17" cy="9" r="2"></circle>
              <path d="M3 20c0-4 2-7 6-7s6 3 6 7"></path>
              <path d="M15 14c3 0 5 2 5 6"></path>
            </svg>
          </span>

          <span>What is the ZFI Fellowship?</span>

          <span class="zfi-question-arrow">›</span>
        </button>

        <button
          type="button"
          class="zfi-question"
          data-question="How can I contact ZFI?"
        >
          <span class="zfi-question-icon">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path
                d="M4 5h16v12H8l-4 3V5Z"
              ></path>
              <path d="M8 9h8M8 13h5"></path>
            </svg>
          </span>

          <span>How can I contact ZFI?</span>

          <span class="zfi-question-arrow">›</span>
        </button>

      </div>
    </div>

    <!-- Input -->
    <footer class="zfi-chat-footer">

      <form
        class="zfi-chat-form"
        id="zfi-chat-form"
      >
        <label for="zfi-chat-input" class="zfi-visually-hidden">
          Type your message
        </label>

        <input
          type="text"
          id="zfi-chat-input"
          placeholder="Ask a question..."
          autocomplete="off"
          maxlength="300"
        >

        <button
          type="submit"
          class="zfi-send-message"
          aria-label="Send message"
        >
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="m3 3 18 9-18 9 4-9-4-9Z"></path>
            <path d="M7 12h14"></path>
          </svg>
        </button>
      </form>

      <p class="zfi-chat-disclaimer">
        Prototype assistant · Responses may be limited
      </p>

    </footer>
  </section>

  <!-- Chat Notification -->
  <div
    class="zfi-chat-notification"
    id="zfi-chat-notification"
  >
    <button
      type="button"
      id="zfi-dismiss-notification"
      aria-label="Dismiss welcome message"
    >
      ×
    </button>

    <strong>Need help?</strong>
    <span>Ask our virtual assistant</span>
  </div>

  <!-- Floating Robot Button -->
  <button
    type="button"
    class="zfi-chat-launcher"
    id="zfi-chat-launcher"
    aria-label="Open ZFI virtual assistant"
    aria-expanded="false"
    aria-controls="zfi-chat-window"
  >
    <span class="zfi-launcher-rings"></span>

    <span class="zfi-launcher-robot">

      <svg
        viewBox="0 0 64 64"
        role="img"
        aria-label="ZFI robot assistant"
      >
        <line
          class="zfi-robot-antenna"
          x1="32"
          y1="13"
          x2="32"
          y2="20"
        />

        <circle
          class="zfi-robot-antenna-light"
          cx="32"
          cy="10"
          r="4"
        />

        <rect
          class="zfi-robot-head"
          x="13"
          y="19"
          width="38"
          height="31"
          rx="10"
        />

        <circle
          class="zfi-robot-eye"
          cx="25"
          cy="33"
          r="4"
        />

        <circle
          class="zfi-robot-eye"
          cx="39"
          cy="33"
          r="4"
        />

        <path
          class="zfi-robot-mouth"
          d="M25 42 Q32 47 39 42"
        />

        <line
          class="zfi-robot-ear"
          x1="13"
          y1="31"
          x2="8"
          y2="31"
        />

        <line
          class="zfi-robot-ear"
          x1="51"
          y1="31"
          x2="56"
          y2="31"
        />
      </svg>

    </span>

    <span class="zfi-launcher-close">
      <svg viewBox="0 0 24 24" aria-hidden="true">
        <line x1="6" y1="6" x2="18" y2="18"></line>
        <line x1="18" y1="6" x2="6" y2="18"></line>
      </svg>
    </span>

    <span class="zfi-chat-unread">1</span>
  </button>

</div>


<style>
  /* =========================================================
     ZFI CHATBOT VARIABLES
  ========================================================== */

  .zfi-chatbot {
    --zfi-blue: #055296;
    --zfi-blue-dark: #03365f;
    --zfi-light-blue: #85A7D5;
    --zfi-green: #82B295;
    --zfi-brown: #845A39;
    --zfi-white: #ffffff;
    --zfi-surface: #f4f8fb;
    --zfi-text: #263c4c;
    --zfi-muted: #71808c;

    position: fixed;
    right: 24px;
    bottom: 24px;
    z-index: 99999;
    font-family: "Poppins", sans-serif;
  }

  .zfi-chatbot *,
  .zfi-chatbot *::before,
  .zfi-chatbot *::after {
    box-sizing: border-box;
  }

  .zfi-visually-hidden {
    position: absolute !important;
    width: 1px !important;
    height: 1px !important;
    padding: 0 !important;
    overflow: hidden !important;
    clip: rect(0, 0, 0, 0) !important;
    white-space: nowrap !important;
    border: 0 !important;
  }

  /* =========================================================
     FLOATING BUTTON
  ========================================================== */

  .zfi-chat-launcher {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 70px;
    height: 70px;
    margin-left: auto;
    padding: 0;
    overflow: visible;
    border: 2px solid rgba(255, 255, 255, 0.65);
    border-radius: 50%;
    background:
      linear-gradient(135deg, #82B295, #055296);
    box-shadow:
      0 15px 40px rgba(5, 82, 150, 0.4),
      inset 0 1px 2px rgba(255, 255, 255, 0.45);
    cursor: pointer;
    transition:
      box-shadow 0.3s ease,
      transform 0.3s ease;
  }

  .zfi-chat-launcher:hover {
    box-shadow:
      0 20px 48px rgba(5, 82, 150, 0.5),
      inset 0 1px 2px rgba(255, 255, 255, 0.5);
    transform: translateY(-5px) scale(1.04);
  }

  .zfi-chat-launcher:focus-visible {
    outline: 3px solid rgba(130, 178, 149, 0.55);
    outline-offset: 4px;
  }

  .zfi-launcher-rings {
    position: absolute;
    inset: -7px;
    border: 2px solid rgba(130, 178, 149, 0.55);
    border-radius: 50%;
    animation: zfiChatPulse 2.2s ease-out infinite;
  }

  .zfi-launcher-robot,
  .zfi-launcher-close {
    display: flex;
    align-items: center;
    justify-content: center;
    transition:
      opacity 0.3s ease,
      transform 0.3s ease;
  }

  .zfi-launcher-robot svg {
    width: 49px;
    height: 49px;
    overflow: visible;
    animation: zfiRobotFloat 2.6s ease-in-out infinite;
  }

  .zfi-launcher-close {
    position: absolute;
    opacity: 0;
    transform: rotate(-90deg) scale(0.5);
  }

  .zfi-launcher-close svg {
    width: 27px;
    height: 27px;
    fill: none;
    stroke: #ffffff;
    stroke-width: 2;
    stroke-linecap: round;
  }

  .zfi-chatbot.chat-open .zfi-launcher-robot {
    opacity: 0;
    transform: rotate(90deg) scale(0.5);
  }

  .zfi-chatbot.chat-open .zfi-launcher-close {
    opacity: 1;
    transform: rotate(0) scale(1);
  }

  .zfi-chatbot.chat-open .zfi-launcher-rings {
    display: none;
  }

  /* Robot illustration */

  .zfi-robot-antenna,
  .zfi-robot-ear {
    fill: none;
    stroke: #ffffff;
    stroke-width: 3;
    stroke-linecap: round;
  }

  .zfi-robot-antenna-light {
    fill: #82B295;
    stroke: #ffffff;
    stroke-width: 2;
    animation: zfiAntennaGlow 1.4s ease-in-out infinite;
  }

  .zfi-robot-head {
    fill: rgba(255, 255, 255, 0.96);
    stroke: #055296;
    stroke-width: 2;
  }

  .zfi-robot-eye {
    fill: #055296;
    transform-origin: center;
    animation: zfiRobotBlink 4s infinite;
  }

  .zfi-robot-mouth {
    fill: none;
    stroke: #82B295;
    stroke-width: 2.5;
    stroke-linecap: round;
  }

  .zfi-chat-unread {
    position: absolute;
    top: -3px;
    right: -2px;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 22px;
    height: 22px;
    border: 2px solid #ffffff;
    border-radius: 50%;
    background-color: #845A39;
    color: #ffffff;
    font-size: 10px;
    font-weight: 700;
  }

  .zfi-chatbot.chat-open .zfi-chat-unread {
    display: none;
  }

  /* =========================================================
     WELCOME NOTIFICATION
  ========================================================== */

  .zfi-chat-notification {
    position: absolute;
    right: 84px;
    bottom: 8px;
    width: 205px;
    padding: 13px 34px 13px 16px;
    border: 1px solid rgba(5, 82, 150, 0.1);
    border-radius: 14px;
    background: rgba(255, 255, 255, 0.94);
    box-shadow: 0 15px 40px rgba(5, 82, 150, 0.18);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    animation: zfiNotificationEntrance 0.6s ease both;
  }

  .zfi-chat-notification::after {
    position: absolute;
    right: -7px;
    bottom: 20px;
    width: 14px;
    height: 14px;
    border-top: 1px solid rgba(5, 82, 150, 0.1);
    border-right: 1px solid rgba(5, 82, 150, 0.1);
    background-color: #ffffff;
    content: "";
    transform: rotate(45deg);
  }

  .zfi-chat-notification strong,
  .zfi-chat-notification span {
    display: block;
  }

  .zfi-chat-notification strong {
    color: #055296;
    font-size: 13px;
    font-weight: 700;
  }

  .zfi-chat-notification span {
    margin-top: 2px;
    color: #71808c;
    font-size: 11px;
  }

  .zfi-chat-notification button {
    position: absolute;
    top: 6px;
    right: 7px;
    border: 0;
    background: transparent;
    color: #82909b;
    font-size: 18px;
    cursor: pointer;
  }

  .zfi-chat-notification.is-hidden,
  .zfi-chatbot.chat-open .zfi-chat-notification {
    display: none;
  }

  /* =========================================================
     CHAT WINDOW
  ========================================================== */

  .zfi-chat-window {
    position: absolute;
    right: 0;
    bottom: 88px;
    display: flex;
    flex-direction: column;
    width: 390px;
    height: min(650px, calc(100vh - 130px));
    overflow: hidden;
    visibility: hidden;
    border: 1px solid rgba(255, 255, 255, 0.65);
    border-radius: 24px;
    background: rgba(248, 251, 253, 0.97);
    box-shadow:
      0 30px 90px rgba(3, 54, 95, 0.32),
      inset 0 1px 0 rgba(255, 255, 255, 0.8);
    opacity: 0;
    transform: translateY(25px) scale(0.94);
    transform-origin: right bottom;
    backdrop-filter: blur(22px);
    -webkit-backdrop-filter: blur(22px);
    transition:
      visibility 0.35s ease,
      opacity 0.35s ease,
      transform 0.35s ease;
  }

  .zfi-chatbot.chat-open .zfi-chat-window {
    visibility: visible;
    opacity: 1;
    transform: translateY(0) scale(1);
  }

  /* Chat header */

  .zfi-chat-header {
    display: flex;
    flex: 0 0 auto;
    align-items: center;
    justify-content: space-between;
    min-height: 78px;
    padding: 13px 16px;
    background:
      radial-gradient(
        circle at 85% 20%,
        rgba(130, 178, 149, 0.35),
        transparent 35%
      ),
      linear-gradient(135deg, #033f70, #055296);
  }

  .zfi-chat-agent {
    display: flex;
    align-items: center;
    gap: 11px;
  }

  .zfi-agent-avatar {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 51px;
    height: 51px;
    border: 1px solid rgba(255, 255, 255, 0.4);
    border-radius: 16px;
    background: rgba(255, 255, 255, 0.14);
  }

  .zfi-agent-avatar svg {
    width: 40px;
    height: 40px;
  }

  .zfi-agent-status {
    position: absolute;
    right: -2px;
    bottom: -2px;
    width: 13px;
    height: 13px;
    border: 2px solid #055296;
    border-radius: 50%;
    background-color: #82B295;
  }

  .zfi-agent-information h3 {
    margin: 0;
    color: #ffffff;
    font-size: 15px;
    font-weight: 600;
  }

  .zfi-agent-information p {
    display: flex;
    align-items: center;
    gap: 5px;
    margin: 3px 0 0;
    color: rgba(255, 255, 255, 0.72);
    font-size: 10px;
  }

  .zfi-agent-information p span {
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background-color: #82B295;
  }

  .zfi-chat-header-actions {
    display: flex;
    gap: 5px;
  }

  .zfi-chat-action {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 35px;
    height: 35px;
    padding: 0;
    border: 1px solid rgba(255, 255, 255, 0.22);
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.1);
    color: #ffffff;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }

  .zfi-chat-action:hover {
    background-color: rgba(255, 255, 255, 0.22);
  }

  .zfi-chat-action svg {
    width: 18px;
    height: 18px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
  }

  /* Welcome banner */

  .zfi-chat-welcome {
    position: relative;
    display: flex;
    flex: 0 0 auto;
    align-items: center;
    justify-content: space-between;
    min-height: 73px;
    padding: 13px 18px;
    overflow: hidden;
    background:
      linear-gradient(
        115deg,
        rgba(133, 167, 213, 0.24),
        rgba(130, 178, 149, 0.2)
      );
  }

  .zfi-chat-welcome span,
  .zfi-chat-welcome strong {
    position: relative;
    z-index: 2;
    display: block;
  }

  .zfi-chat-welcome span {
    color: #71808c;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 0.8px;
  }

  .zfi-chat-welcome strong {
    margin-top: 2px;
    color: #055296;
    font-size: 13px;
    font-weight: 600;
  }

  .zfi-chat-welcome svg {
    position: absolute;
    right: 4px;
    width: 80px;
    height: 55px;
    fill: rgba(5, 82, 150, 0.08);
  }

  /* =========================================================
     MESSAGES
  ========================================================== */

  .zfi-chat-messages {
    display: flex;
    flex: 1 1 auto;
    flex-direction: column;
    gap: 12px;
    min-height: 90px;
    padding: 17px;
    overflow-x: hidden;
    overflow-y: auto;
    scroll-behavior: smooth;
  }

  .zfi-message {
    display: flex;
    align-items: flex-end;
    gap: 8px;
    max-width: 88%;
    animation: zfiMessageEntrance 0.3s ease both;
  }

  .zfi-message.zfi-user-message {
    align-self: flex-end;
    justify-content: flex-end;
  }

  .zfi-message.zfi-bot-message {
    align-self: flex-start;
  }

  .zfi-message-avatar {
    display: flex;
    flex: 0 0 28px;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    border-radius: 9px;
    background-color: #055296;
    color: #ffffff;
    font-size: 12px;
    font-weight: 700;
  }

  .zfi-message-content {
    padding: 11px 13px;
    border-radius: 16px;
    font-size: 12px;
    line-height: 1.65;
  }

  .zfi-bot-message .zfi-message-content {
    border: 1px solid rgba(5, 82, 150, 0.09);
    border-bottom-left-radius: 4px;
    background-color: #ffffff;
    box-shadow: 0 7px 20px rgba(5, 82, 150, 0.08);
    color: #425564;
  }

  .zfi-user-message .zfi-message-content {
    border-bottom-right-radius: 4px;
    background: linear-gradient(135deg, #055296, #0a6aaf);
    color: #ffffff;
  }

  .zfi-message-content a {
    color: #055296;
    font-weight: 600;
    text-decoration: underline;
  }

  /* Typing indicator */

  .zfi-typing {
    display: flex;
    gap: 4px;
    padding: 13px 15px;
  }

  .zfi-typing span {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background-color: #85A7D5;
    animation: zfiTyping 1.2s infinite;
  }

  .zfi-typing span:nth-child(2) {
    animation-delay: 0.15s;
  }

  .zfi-typing span:nth-child(3) {
    animation-delay: 0.3s;
  }

  /* =========================================================
     SUGGESTED QUESTIONS
  ========================================================== */

  .zfi-question-area {
    flex: 0 0 auto;
    max-height: 220px;
    padding: 10px 14px 13px;
    overflow-y: auto;
    border-top: 1px solid rgba(5, 82, 150, 0.08);
    background: rgba(255, 255, 255, 0.62);
  }

  .zfi-question-area.is-hidden {
    display: none;
  }

  .zfi-question-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 8px;
  }

  .zfi-question-heading span {
    color: #71808c;
    font-size: 9px;
    font-weight: 600;
    letter-spacing: 0.8px;
    text-transform: uppercase;
  }

  .zfi-question-heading button {
    border: 0;
    background: transparent;
    color: #055296;
    font-size: 9px;
    cursor: pointer;
  }

  .zfi-question-list {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 7px;
  }

  .zfi-question {
    display: grid;
    grid-template-columns: 25px 1fr 10px;
    align-items: center;
    gap: 7px;
    min-height: 48px;
    padding: 7px;
    border: 1px solid rgba(5, 82, 150, 0.09);
    border-radius: 11px;
    background-color: rgba(255, 255, 255, 0.9);
    color: #425564;
    text-align: left;
    cursor: pointer;
    transition:
      border-color 0.3s ease,
      box-shadow 0.3s ease,
      transform 0.3s ease;
  }

  .zfi-question:hover {
    border-color: #82B295;
    box-shadow: 0 7px 18px rgba(5, 82, 150, 0.1);
    transform: translateY(-2px);
  }

  .zfi-question > span:nth-child(2) {
    font-family: "Poppins", sans-serif;
    font-size: 9px;
    font-weight: 500;
    line-height: 1.35;
  }

  .zfi-question-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 25px;
    height: 25px;
    border-radius: 8px;
    background-color: rgba(130, 178, 149, 0.2);
    color: #055296;
  }

  .zfi-question-icon svg {
    width: 15px;
    height: 15px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.6;
    stroke-linecap: round;
    stroke-linejoin: round;
  }

  .zfi-question-arrow {
    color: #82B295;
    font-size: 17px;
  }

  /* =========================================================
     INPUT
  ========================================================== */

  .zfi-chat-footer {
    flex: 0 0 auto;
    padding: 11px 13px 9px;
    border-top: 1px solid rgba(5, 82, 150, 0.08);
    background-color: rgba(255, 255, 255, 0.94);
  }

  .zfi-chat-form {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 5px 5px 5px 14px;
    border: 1px solid rgba(5, 82, 150, 0.14);
    border-radius: 15px;
    background-color: #f7fafc;
    transition:
      border-color 0.3s ease,
      box-shadow 0.3s ease;
  }

  .zfi-chat-form:focus-within {
    border-color: #82B295;
    box-shadow: 0 0 0 3px rgba(130, 178, 149, 0.14);
  }

  .zfi-chat-form input {
    flex: 1;
    min-width: 0;
    height: 35px;
    border: 0;
    outline: 0;
    background: transparent;
    color: #263c4c;
    font-family: "Poppins", sans-serif;
    font-size: 11px;
  }

  .zfi-chat-form input::placeholder {
    color: #98a4ad;
  }

  .zfi-send-message {
    display: flex;
    flex: 0 0 37px;
    align-items: center;
    justify-content: center;
    width: 37px;
    height: 37px;
    padding: 0;
    border: 0;
    border-radius: 11px;
    background: linear-gradient(135deg, #055296, #0a6aaf);
    color: #ffffff;
    cursor: pointer;
    transition:
      background 0.3s ease,
      transform 0.3s ease;
  }

  .zfi-send-message:hover {
    background: linear-gradient(135deg, #82B295, #6da988);
    transform: scale(1.04);
  }

  .zfi-send-message svg {
    width: 18px;
    height: 18px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
  }

  .zfi-chat-disclaimer {
    margin: 6px 0 0;
    color: #9aa5ad;
    font-size: 8px;
    text-align: center;
  }

  /* =========================================================
     ANIMATIONS
  ========================================================== */

  @keyframes zfiChatPulse {
    0% {
      opacity: 0.8;
      transform: scale(0.9);
    }

    70%,
    100% {
      opacity: 0;
      transform: scale(1.25);
    }
  }

  @keyframes zfiRobotFloat {
    0%,
    100% {
      transform: translateY(0);
    }

    50% {
      transform: translateY(-4px);
    }
  }

  @keyframes zfiRobotBlink {
    0%,
    44%,
    48%,
    100% {
      transform: scaleY(1);
    }

    46% {
      transform: scaleY(0.15);
    }
  }

  @keyframes zfiAntennaGlow {
    0%,
    100% {
      filter: drop-shadow(0 0 1px #82B295);
    }

    50% {
      filter: drop-shadow(0 0 6px #82B295);
    }
  }

  @keyframes zfiTyping {
    0%,
    60%,
    100% {
      opacity: 0.4;
      transform: translateY(0);
    }

    30% {
      opacity: 1;
      transform: translateY(-4px);
    }
  }

  @keyframes zfiMessageEntrance {
    from {
      opacity: 0;
      transform: translateY(8px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @keyframes zfiNotificationEntrance {
    from {
      opacity: 0;
      transform: translateX(15px);
    }

    to {
      opacity: 1;
      transform: translateX(0);
    }
  }

  /* =========================================================
     RESPONSIVE
  ========================================================== */

  @media (max-width: 575px) {
    .zfi-chatbot {
      right: 14px;
      bottom: 14px;
      left: 14px;
    }

    .zfi-chat-launcher {
      width: 62px;
      height: 62px;
    }

    .zfi-launcher-robot svg {
      width: 44px;
      height: 44px;
    }

    .zfi-chat-window {
      position: fixed;
      top: 12px;
      right: 12px;
      bottom: 86px;
      left: 12px;
      width: auto;
      height: auto;
      max-height: none;
      border-radius: 20px;
    }

    .zfi-chat-notification {
      right: 75px;
      bottom: 5px;
      width: 180px;
    }

    .zfi-question-list {
      grid-template-columns: 1fr;
    }

    .zfi-question-area {
      max-height: 180px;
    }
  }

  @media (max-width: 360px) {
    .zfi-chat-window {
      top: 7px;
      right: 7px;
      bottom: 80px;
      left: 7px;
    }

    .zfi-chat-welcome {
      display: none;
    }

    .zfi-chat-notification {
      display: none;
    }
  }

  @media (prefers-reduced-motion: reduce) {
    .zfi-chatbot *,
    .zfi-chatbot *::before,
    .zfi-chatbot *::after {
      animation: none !important;
      scroll-behavior: auto !important;
      transition-duration: 0.01ms !important;
    }
  }
</style>


<script>
  document.addEventListener("DOMContentLoaded", function () {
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

    /*
     * Prototype questions and answers.
     * You can edit or add more entries here.
     */
    const chatbotAnswers = {
      "what programs does zfi offer?":
        "ZFI offers a Graduate Certificate, Master of Arts, Professional Doctorate in Humanitarian Leadership, and Fellowship opportunities. You can explore the Programs section for complete details.",

      "how can i apply for admission?":
        "Visit the Admissions page, select your preferred program, review its requirements, and complete the online application. The admissions team can assist you if you need further guidance.",

      "what is the zfi fellowship?":
        "The ZFI Fellowship supports dedicated professionals working in Muslim charitable organizations. It provides specialized education and professional development opportunities to strengthen their humanitarian impact.",

      "how can i contact zfi?":
        "You can contact ZFI by phone at +1 (317) 223-8973 or email info@zfiinstitute.com. The team will be happy to assist you.",

      "what is zfi?":
        "Zakat Foundation Institute provides solution-oriented education and professional development for leaders serving humanitarian, philanthropic, and social-good organizations.",

      "where is zfi located?":
        "ZFI is located at 2498 Perry Crossing Way, Suite 240, Plainfield, Indiana 46168, United States.",

      "does zfi offer online programs?":
        "Program delivery may vary by course. Please review the selected program page or contact the admissions team to confirm its current learning format.",

      "what countries do zfi students come from?":
        "ZFI has a diverse global community representing more than 20 countries, with enrolled students and alumni working across humanitarian and philanthropic sectors."
    };

    const fallbackAnswer =
      "Thank you for your question. This prototype currently answers common questions about ZFI programs, admissions, fellowships, location, and contact information. For additional assistance, email info@zfiinstitute.com or call +1 (317) 223-8973.";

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
        "Assalamu Alaikum! I’m the ZFI virtual assistant. I can help you learn about our programs, admissions, fellowships, and contact information."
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

    function normalizeQuestion(question) {
      return question
        .toLowerCase()
        .trim()
        .replace(/\s+/g, " ");
    }

    function findAnswer(question) {
      const normalizedQuestion = normalizeQuestion(question);

      if (chatbotAnswers[normalizedQuestion]) {
        return chatbotAnswers[normalizedQuestion];
      }

      const keywords = [
        {
          words: ["program", "course", "degree"],
          answer: chatbotAnswers["what programs does zfi offer?"]
        },
        {
          words: ["apply", "application", "admission"],
          answer: chatbotAnswers["how can i apply for admission?"]
        },
        {
          words: ["fellowship", "fellow"],
          answer: chatbotAnswers["what is the zfi fellowship?"]
        },
        {
          words: ["contact", "phone", "email"],
          answer: chatbotAnswers["how can i contact zfi?"]
        },
        {
          words: ["location", "located", "address"],
          answer: chatbotAnswers["where is zfi located?"]
        },
        {
          words: ["online", "remote", "virtual"],
          answer: chatbotAnswers["does zfi offer online programs?"]
        },
        {
          words: ["country", "countries", "global"],
          answer:
            chatbotAnswers[
              "what countries do zfi students come from?"
            ]
        }
      ];

      for (const group of keywords) {
        if (
          group.words.some(function (word) {
            return normalizedQuestion.includes(word);
          })
        ) {
          return group.answer;
        }
      }

      return fallbackAnswer;
    }

    function answerQuestion(question) {
      if (!question || responseInProgress) return;

      responseInProgress = true;
      addUserMessage(question);
      chatInput.value = "";

      const typingIndicator = showTypingIndicator();
      const answer = findAnswer(question);

      window.setTimeout(function () {
        typingIndicator.remove();
        addBotMessage(answer);
        responseInProgress = false;
        chatInput.focus();
      }, 850);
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
  });
</script>

<!-- =========================================================
     ZFI FLOATING CHATBOT END
========================================================== -->