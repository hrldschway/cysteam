import React, { useEffect, useRef, useState } from 'react';
import { useChat } from '../../context/ChatContext';
import ChatHeader from './ChatHeader';

const Conversation = ({ onBack, onClose }) => {
  const { 
    activeConversation, 
    messages, 
    fetchMessages, 
    loading, 
    currentUser, 
    sendMessage, 
    markConversationAsRead 
  } = useChat();
  const messagesEndRef = useRef(null);
  const [messageText, setMessageText] = useState('');
  
  const conversationId = activeConversation?.id;
  const conversationMessages = conversationId ? (messages[conversationId] || []) : [];
  const conversationName = activeConversation?.name || 'Conversation';

  useEffect(() => {
    let unsubscribe;
    
    if (conversationId) {
      // Fetch messages will also set up the subscription
      fetchMessages(conversationId);
    }
    
    // Clean up subscription when conversation changes or component unmounts
    return () => {
      if (unsubscribe) unsubscribe();
    };
  }, [conversationId]);

  useEffect(() => {
    scrollToBottom();
  }, [conversationMessages]);

  useEffect(() => {
    if (conversationId && !loading) {
      markConversationAsRead(conversationId);
    }
  }, [conversationId, loading]);

  // Ensure message read status is updated when viewing
  useEffect(() => {
    if (conversationId && !loading) {
      console.log('User is viewing conversation, marking as read:', conversationId);
      // Only mark as read when user explicitly views the conversation
      markConversationAsRead(conversationId);
    }
    
    // Only run this when the conversation ID changes (i.e., user selects a conversation)
    // NOT when new messages arrive
  }, [conversationId, loading]);

  const scrollToBottom = () => {
    messagesEndRef.current?.scrollIntoView({ behavior: 'smooth' });
  };
  
  const handleSendMessage = async (e) => {
    e.preventDefault();
    
    if (!messageText.trim() || !conversationId) return;
    
    try {
      await sendMessage(conversationId, messageText);
      setMessageText('');
    } catch (error) {
      console.error('Error sending message:', error);
    }
  };

  return (
    <div style={{
      display: 'flex',
      flexDirection: 'column',
      height: '100%',
      width: '100%'
    }}>
      {/* Use the ChatHeader component here */}
      <ChatHeader 
        conversation={activeConversation}
        onClose={onBack}
        onMinimize={onClose}
      />
      
      {/* Messages section */}
      <div style={{
        flex: 1,
        overflow: 'auto',
        padding: '16px',
        display: 'flex',
        flexDirection: 'column',
        backgroundColor: '#F3F6F9'
      }}>
        {loading ? (
          <div style={{
            display: 'flex',
            flexDirection: 'column',
            alignItems: 'center',
            justifyContent: 'center',
            height: '100%'
          }}>
            <div style={{
              width: '30px',
              height: '30px',
              border: '3px solid #e6e6e6',
              borderTop: '3px solid #3699FF',
              borderRadius: '50%',
              animation: 'spin 1s linear infinite',
              marginBottom: '10px'
            }}></div>
            <style>{`
              @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
              }
            `}</style>
            <p style={{ color: '#7E8299', margin: '0' }}>Loading messages...</p>
          </div>
        ) : (
          <>
            {conversationMessages.length === 0 ? (
              <div style={{
                display: 'flex',
                alignItems: 'center',
                justifyContent: 'center',
                height: '100%',
                color: '#7E8299',
                fontStyle: 'italic'
              }}>
                No messages yet. Start the conversation!
              </div>
            ) : (
              conversationMessages.map((message) => (
                <Message 
                  key={message.id} 
                  message={message} 
                  isOwn={message.user_id === currentUser?.uuid} 
                />
              ))
            )}
            <div ref={messagesEndRef} />
          </>
        )}
      </div>
      
      {/* Message input */}
      <div style={{
        borderTop: '1px solid #E4E6EF',
        padding: '10px',
        backgroundColor: 'white'
      }}>
        <form 
          onSubmit={handleSendMessage}
          style={{
            display: 'flex',
            alignItems: 'center'
          }}
        >
          <input
            type="text"
            value={messageText}
            onChange={(e) => setMessageText(e.target.value)}
            placeholder="Type a message..."
            style={{
              flex: 1,
              border: '1px solid #E4E6EF',
              borderRadius: '20px',
              padding: '10px 15px',
              fontSize: '14px',
              outline: 'none',
              marginRight: '8px'
            }}
          />
          <button
            type="submit"
            disabled={!messageText.trim()}
            style={{
              backgroundColor: '#3699FF',
              color: 'white',
              border: 'none',
              borderRadius: '50%',
              width: '36px',
              height: '36px',
              display: 'flex',
              alignItems: 'center',
              justifyContent: 'center',
              cursor: messageText.trim() ? 'pointer' : 'default',
              opacity: messageText.trim() ? 1 : 0.7
            }}
          >
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
              <line x1="22" y1="2" x2="11" y2="13"></line>
              <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
            </svg>
          </button>
        </form>
      </div>
    </div>
  );
};

const Message = ({ message, isOwn }) => {
  const timestamp = new Date(message.created_at).toLocaleTimeString([], { 
    hour: '2-digit', 
    minute: '2-digit' 
  });

  return (
    <div style={{
      display: 'flex',
      flexDirection: 'column',
      alignItems: isOwn ? 'flex-end' : 'flex-start',
      marginBottom: '12px',
      maxWidth: '80%',
      alignSelf: isOwn ? 'flex-end' : 'flex-start'
    }}>
      <div style={{
        backgroundColor: isOwn ? '#3699FF' : 'white',
        color: isOwn ? 'white' : '#3F4254',
        borderRadius: '18px',
        padding: '10px 16px',
        maxWidth: '100%',
        wordBreak: 'break-word',
        boxShadow: '0 1px 2px rgba(0,0,0,0.1)'
      }}>
        {message.content}
      </div>
      <div style={{
        fontSize: '11px',
        color: '#B5B5C3',
        marginTop: '4px',
        marginLeft: isOwn ? '0' : '5px',
        marginRight: isOwn ? '5px' : '0'
      }}>
        {timestamp}
      </div>
    </div>
  );
};

export default Conversation;