<!-- =========================================================
     ZFI FLOATING CHATBOT START
========================================================== -->

<div class="zfi-chatbot" id="zfi-chatbot" data-endpoint="{{ route('chatbot.answer') }}">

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
          maxlength="1000"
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
        Website assistant · Answers include source links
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







<!-- =========================================================
     ZFI FLOATING CHATBOT END
========================================================== -->