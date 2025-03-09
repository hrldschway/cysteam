import React from 'react';
import { useChat } from '../../context/ChatContext';
import ChatToggleButton from './ChatToggleButton';
import ChatList from './ChatList';
import Conversation from './Conversation';

const ChatContainer = () => {
  const { chatOpen, toggleChat, activeConversation, closeConversation } = useChat();
  
  if (!chatOpen) {
    return <ChatToggleButton />;
  }
  
  return (
    <div className="chat-box" style={{
      position: 'fixed',
      bottom: '70px',
      right: '20px',
      width: '320px',
      height: '480px',
      backgroundColor: 'white',
      borderRadius: '8px',
      boxShadow: '0 5px 20px rgba(0,0,0,0.15)',
      display: 'flex',
      flexDirection: 'column',
      overflow: 'hidden',
      zIndex: 9999
    }}>
      {activeConversation ? (
        <Conversation 
          onBack={closeConversation}
          onClose={toggleChat}
        />
      ) : (
        <>
          <div style={{
            backgroundColor: '#3699FF',
            color: 'white',
            padding: '12px 16px',
            display: 'flex',
            justifyContent: 'space-between',
            alignItems: 'center'
          }}>
            <h3 style={{ margin: 0, fontSize: '16px' }}>Messages</h3>
            <button 
              onClick={toggleChat}
              style={{
                background: 'transparent',
                border: 'none',
                color: 'white',
                cursor: 'pointer',
                fontSize: '16px'
              }}
            >
              ✕
            </button>
          </div>
          
          <ChatList />
        </>
      )}
    </div>
  );
};

export default ChatContainer;