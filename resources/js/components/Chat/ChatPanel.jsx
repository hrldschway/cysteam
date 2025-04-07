// resources/js/components/Chat/ChatPanel.jsx
import React from 'react';
import { useChat } from '../../context/ChatContext';
import UsersList from './UsersList';
import Conversation from './Conversation';

const ChatPanel = () => {
    const { activeConversation, toggleChat } = useChat();

    return (
        <div className="card position-fixed"
            style={{
                bottom: '80px',
                right: '20px',
                width: '320px',
                height: '450px',
                boxShadow: '0 5px 20px rgba(0,0,0,0.15)',
                zIndex: 1049,
                overflow: 'hidden'
            }}
        >
            <div className="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 className="mb-0">
                    {activeConversation ? 'Conversation' : 'Messages'}
                </h5>
                <button 
                    onClick={toggleChat}
                    className="btn btn-sm text-white p-0 border-0"
                >
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            
            <div className="card-body p-0 d-flex flex-column" style={{ height: 'calc(100% - 56px)' }}>
                {activeConversation ? <Conversation /> : <UsersList />}
            </div>
        </div>
    );
};

export default ChatPanel;