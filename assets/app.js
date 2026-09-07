import './stimulus_bootstrap.js';
/*
 * Welcome to your app's main JavaScript file!
 *
 * This file will be included onto the page via the importmap() Twig function,
 * which should already be in your base.html.twig.
 */
import './styles/app.css';

console.log('This log comes from assets/app.js - welcome to AssetMapper! 🎉');

document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('chatbot-toggle');
    const closeBtn = document.getElementById('chatbot-close');
    const chatWindow = document.getElementById('chatbot-window');
    const messagesDiv = document.getElementById('chatbot-messages');
    const optionsDiv = document.getElementById('chatbot-options');

    let isInitialized = false;

    toggleBtn.addEventListener('click', () => {
        chatWindow.classList.remove('d-none');
        toggleBtn.classList.add('d-none');
        if (!isInitialized) {
            initChat();
            isInitialized = true;
        }
        scrollToBottom();
    });

    closeBtn.addEventListener('click', () => {
        chatWindow.classList.add('d-none');
        toggleBtn.classList.remove('d-none');
    });

    const currentLocale = (document.documentElement.lang || 'fr').substring(0, 2);
    function initChat() {
        fetch('/api/chatbot', {
            method: 'POST',
            body: JSON.stringify({
                locale: currentLocale
            })
        })
            .then(r => r.json())
            .then(data => {
                appendMessage(data.intro, 'bot');
                if (data.buttons) {
                    renderMenu(data.buttons);
                }
            });
    }

    function renderMenu(buttons) {
        optionsDiv.innerHTML = '';

        buttons.forEach(btn => {
            const buttonEl = document.createElement('button');
            buttonEl.className = 'btn btn-outline-primary btn-sm rounded-pill text-nowrap px-3';
            buttonEl.textContent = btn.label;

            buttonEl.onclick = () => handleChoice(btn.code, btn.label);

            optionsDiv.appendChild(buttonEl);
        });
    }

    function handleChoice(code, label) {
        appendMessage(label, 'user');

        const allBtns = optionsDiv.querySelectorAll('button');
        allBtns.forEach(b => b.disabled = true);

        fetch('/api/chatbot', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                choice: code,
                locale: currentLocale
            })
        })
            .then(r => r.json())
            .then(data => {
                appendMessage(data.response, 'bot');
                allBtns.forEach(b => b.disabled = false);
            })
            .catch(err => {
                console.error(err);
                allBtns.forEach(b => b.disabled = false);
            });
    }

    function appendMessage(text, sender) {
        const div = document.createElement('div');
        const isUser = sender === 'user';
        div.className = `d-flex justify-content-${isUser ? 'end' : 'start'} mb-3`;
        div.innerHTML = `
                <div class="${isUser ? 'bg-primary text-white' : 'bg-white border text-dark'} p-3 rounded-3 shadow-sm" style="max-width: 85%; font-size: 0.9rem;">
                    ${text}
                </div>
            `;
        messagesDiv.appendChild(div);
        scrollToBottom();
    }

    function scrollToBottom() {
        messagesDiv.scrollTop = messagesDiv.scrollHeight;
    }
});
