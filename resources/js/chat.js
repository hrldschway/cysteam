import React from 'react';
import { createRoot } from 'react-dom/client';
import { ChatProvider } from './context/ChatContext';
import ChatContainer from './components/Chat/ChatContainer';

document.addEventListener('DOMContentLoaded', () => {
    console.log("DOM loaded, looking for chat container");
    const chatContainer = document.getElementById('chat-widget-container');
    console.log("Found container:", chatContainer);
    
    if (chatContainer) {
        try {
            console.log("Attempting to render chat component");
            const root = createRoot(chatContainer);
            root.render(
                <ChatProvider>
                    <ChatContainer />
                </ChatProvider>
            );
            console.log("Chat component rendered");
        } catch (error) {
            console.error("Error rendering React component:", error);
        }
    } else {
        console.error("Chat container element not found!");
    }
});