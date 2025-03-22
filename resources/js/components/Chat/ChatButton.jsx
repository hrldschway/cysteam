// resources/js/components/Chat/ChatButton.jsx
import React from 'react';
import { useChat } from '../../context/ChatContext';

const ChatButton = () => {
    const { toggleChat, unreadCount } = useChat();

    return (
        <button 
            onClick={toggleChat} 
            className="btn btn-primary rounded-circle position-fixed"
            style={{
                bottom: '20px',
                right: '20px',
                width: '50px', 
                height: '50px',
                display: 'flex',
                alignItems: 'center',
                justifyContent: 'center',
                zIndex: 1050,
                boxShadow: '0 2px 10px rgba(0,0,0,0.2)'
            }}
        >
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
            </svg>
            
            {unreadCount > 0 && (
                <span className="position-absolute bg-danger text-white rounded-circle d-flex align-items-center justify-content-center"
                    style={{
                        top: '-5px',
                        right: '-5px',
                        fontSize: '12px',
                        minWidth: '18px',
                        height: '18px',
                        padding: '0 4px'
                    }}
                >
                    {unreadCount > 9 ? '9+' : unreadCount}
                </span>
            )}
        </button>
    );
};

export default ChatButton;