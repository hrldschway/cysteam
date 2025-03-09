import React from 'react';
import { createRoot } from 'react-dom/client';
import { ChatProvider } from '../context/ChatContext';
import ChatContainer from './Chat/ChatContainer';

const ChatApp = () => {
  return (
    <ChatProvider>
      <ChatContainer />
    </ChatProvider>
  );
};

// Mount the app
if (document.getElementById('chat-app')) {
  const root = createRoot(document.getElementById('chat-app'));
  root.render(<ChatApp />);
}

export default ChatApp;