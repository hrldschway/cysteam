// resources/js/chat.js
import React from 'react';
import { createRoot } from 'react-dom/client';
import ChatWidget from './components/Chat/ChatWidget';
import { ChatProvider } from './context/ChatContext';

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