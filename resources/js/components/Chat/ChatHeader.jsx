import React from 'react';
import { useChat } from '../../context/ChatContext';

const ChatHeader = ({ conversation, onClose, onMinimize }) => {
  const { currentUser } = useChat(); // Changed from user to currentUser
  
  // Make sure we're handling the conversation object consistently
  const conv = conversation?.conversation || conversation || {}; // Handle different formats
  
  // Determine conversation name/title
  let name = conv.name;
  if (!name && !conv.is_group) {
    // Find the other participant (not the current user)
    const otherParticipant = (conv.participants || []).find(p => p.id !== currentUser?.uuid);
    name = otherParticipant?.name || 'Unknown';
  }

  return (
    <div style={{
      backgroundColor: '#3699FF',
      padding: '12px 16px',
      color: 'white',
      display: 'flex',
      alignItems: 'center',
      borderBottom: '1px solid #3187e2'
    }}>
      <button
        onClick={onClose}
        style={{
          backgroundColor: 'transparent',
          border: 'none',
          color: 'white',
          cursor: 'pointer',
          marginRight: '8px',
          padding: '0'
        }}
      >
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
          <path fillRule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clipRule="evenodd" />
        </svg>
      </button>
      
      <div style={{ display: 'flex', alignItems: 'center', flex: 1 }}>
        <div style={{ flexShrink: 0, marginRight: '8px' }}>
          {conv.is_group ? (
            <div style={{
              width: '32px',
              height: '32px',
              borderRadius: '50%',
              display: 'flex',
              alignItems: 'center',
              justifyContent: 'center',
              backgroundColor: 'white',
              color: '#3699FF'
            }}>
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z" />
              </svg>
            </div>
          ) : (
            <div style={{
              width: '32px',
              height: '32px',
              borderRadius: '50%',
              display: 'flex',
              alignItems: 'center',
              justifyContent: 'center',
              backgroundColor: 'white',
              color: '#3699FF',
              fontSize: '14px'
            }}>
              {name && name.substring(0, 1).toUpperCase()}
            </div>
          )}
        </div>
        
        <div style={{ minWidth: 0 }}>
          <h4 style={{ 
            fontWeight: 500, 
            margin: 0,
            whiteSpace: 'nowrap',
            overflow: 'hidden',
            textOverflow: 'ellipsis'
          }}>
            {name || 'Conversation'}
          </h4>
          {conv.is_group && (
            <div style={{ 
              fontSize: '12px',
              color: '#cce3ff'
            }}>
              {(conv.participants || []).length} members
            </div>
          )}
        </div>
      </div>
      
      <button
        onClick={onMinimize}
        style={{
          backgroundColor: 'transparent',
          border: 'none',
          color: 'white',
          cursor: 'pointer',
          padding: '0'
        }}
      >
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
          <path fillRule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clipRule="evenodd" />
        </svg>
      </button>
    </div>
  );
};

export default ChatHeader;