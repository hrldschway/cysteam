import React, { useEffect } from 'react';
import { useChat } from '../../context/ChatContext';

const ChatToggleButton = () => {
  const { toggleChat, unreadCount, conversations } = useChat();
  
  // Force recalculation when conversations change
  useEffect(() => {
    // This will ensure the badge updates when conversations change
    console.log("Conversations changed, unread count:", unreadCount);
  }, [conversations, unreadCount]);
  
  console.log("Rendering toggle button, unreadCount:", unreadCount);

  return (
    <button 
      onClick={() => {
        console.log("Button clicked!");
        toggleChat();
      }} 
      style={{
        position: 'fixed',
        bottom: '20px',
        right: '20px',
        width: '50px',
        height: '50px',
        backgroundColor: '#3699FF',
        color: 'white',
        borderRadius: '50%',
        display: 'flex',
        alignItems: 'center',
        justifyContent: 'center',
        fontSize: '16px',
        border: 'none',
        boxShadow: '0 4px 6px rgba(0,0,0,0.1)',
        zIndex: 9999,
        cursor: 'pointer'
      }}
    >
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
      </svg>
      
      {unreadCount > 0 && (
        <span style={{
          position: 'absolute',
          top: '-5px',
          right: '-5px',
          backgroundColor: '#F64E60',
          color: 'white',
          fontSize: '12px',
          minWidth: '18px',
          height: '18px',
          borderRadius: '50%',
          display: 'flex',
          alignItems: 'center',
          justifyContent: 'center',
          padding: '0 4px'
        }}>
          {unreadCount > 9 ? '9+' : unreadCount}
        </span>
      )}
    </button>
  );
};

export default ChatToggleButton;