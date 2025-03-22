// resources/js/chat.js
import React from 'react';
import { createRoot } from 'react-dom/client';
import axios from 'axios';
import ChatWidget from './components/Chat/ChatWidget';
import { ChatProvider } from './context/ChatContext';

// Configure axios defaults
axios.defaults.withCredentials = true;
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Add CSRF token if available
const token = document.head.querySelector('meta[name="csrf-token"]');
if (token) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
}

document.addEventListener('DOMContentLoaded', () => {
    // Create a div for our chat widget if it doesn't exist
    let chatContainer = document.getElementById('react-chat-widget');
    if (!chatContainer) {
        chatContainer = document.createElement('div');
        chatContainer.id = 'react-chat-widget';
        document.body.appendChild(chatContainer);
    }
    
    const root = createRoot(chatContainer);
    root.render(
        <ChatProvider>
            <ChatWidget />
        </ChatProvider>
    );
});