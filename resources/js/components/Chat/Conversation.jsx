// resources/js/components/Chat/Conversation.jsx
import React, { useState, useEffect, useRef } from 'react';
import { useChat } from '../../context/ChatContext';
import Message from './Message';


const Conversation = () => {
    const { 
        activeConversation, 
        messages, 
        sendMessage, 
        users, 
        closeConversation,
        fetchMessages, 
        currentUser,
        loading,
        conversations
    } = useChat();
    
    const [messageText, setMessageText] = useState('');
    const messagesEndRef = useRef(null);
    
    const conversation = conversations.find(c => c.id === activeConversation);
    const conversationMessages = activeConversation ? (messages[activeConversation] || []) : [];
    
    // Debug the conversation participants and IDs
    useEffect(() => {
        if (conversation && conversation.participants) {
            console.log('Conversation participants:', conversation.participants);
            console.log('Current user:', currentUser);
        }
    }, [conversation, currentUser]);
    
    // Improved other participant finding logic
    const otherParticipant = conversation && !conversation.is_group && conversation.participants
        ? conversation.participants.find(p => {
            const currentUserIds = [
                String(currentUser?.id),
                String(currentUser?.globalId)
            ].filter(Boolean);
            
            const participantIds = [
                String(p.id),
                String(p.globalId)
            ].filter(Boolean);
            
            // Check if any of the participant's IDs match any of the current user's IDs
            return !currentUserIds.some(id => participantIds.includes(id));
        })
        : null;

    // More robust display name formatting
    const getDisplayName = () => {
        if (!conversation) return 'Loading...';
        
        if (conversation.is_group) {
            return conversation.name || 'Group Chat';
        }
        
        if (!otherParticipant) {
            return 'Unknown User';
        }
        
        // Include business code for external users
        if (otherParticipant.globalId && otherParticipant.globalId.includes('-')) {
            const businessCode = otherParticipant.globalId.split('-')[0];
            if (businessCode !== process.env.MIX_BUSINESS_CODE) {
                return `${otherParticipant.name || 'User'} (${businessCode})`;
            }
        }
        
        return otherParticipant.name || 'Unknown User';
    };

    const displayName = getDisplayName();

    useEffect(() => {
        if (activeConversation) {
            fetchMessages(activeConversation);
        }
    }, [activeConversation]);

    useEffect(() => {
        scrollToBottom();
    }, [conversationMessages]);

    const scrollToBottom = () => {
        messagesEndRef.current?.scrollIntoView({ behavior: 'smooth' });
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        if (messageText.trim() && activeConversation) {
            sendMessage(activeConversation, messageText);
            setMessageText('');
        }
    };

    return (
        <>
            <div className="border-bottom p-2 d-flex align-items-center justify-content-between">
                <div className="d-flex align-items-center">
                    <button 
                        onClick={closeConversation}
                        className="btn btn-sm btn-light me-2"
                    >
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                            <path d="M19 12H5M12 19l-7-7 7-7"/>
                        </svg>
                    </button>
                    <div className="d-flex align-items-center">
                        <div className="position-relative me-2">
                            <div className="rounded-circle bg-primary text-white d-flex justify-content-center align-items-center mr-2"
                                style={{ width: '32px', height: '32px' }}
                            >
                                {displayName.charAt(0).toUpperCase()}
                            </div>
                        </div>
                        <div>
                            <h6 className="mb-0">{displayName}</h6>
                        </div>
                    </div>
                </div>
            </div>

            <div className="flex-grow-1 p-3 overflow-auto bg-light" style={{ height: 'calc(100% - 110px)' }}>
                {loading ? (
                    <div className="text-center my-4">
                        <div className="spinner-border text-primary" role="status">
                            <span className="visually-hidden"> </span>
                        </div>
                    </div>
                ) : conversationMessages.length === 0 ? (
                    <div className="text-center my-4 text-muted">
                        <p>No messages yet. Start the conversation!</p>
                    </div>
                ) : (
                    conversationMessages.map(msg => {
                        // Debug each message's user ID comparison
                        const isCurrentUser = msg.user_id === currentUser?.globalId;
                        console.log(`Message from ${msg.user_id}, current user ${currentUser?.globalId}, isMe: ${isCurrentUser}`);
                        
                        return (
                            <Message 
                                key={msg.id}
                                text={msg.content}
                                timestamp={msg.created_at}
                                isMe={isCurrentUser}
                            />
                        );
                    })
                )}
                <div ref={messagesEndRef} />
            </div>

            <div className="border-top p-2 mt-auto">
                <form onSubmit={handleSubmit} className="d-flex">
                    <input
                        type="text"
                        className="form-control me-2"
                        placeholder="Type a message..."
                        value={messageText}
                        onChange={(e) => setMessageText(e.target.value)}
                    />
                    <button 
                        type="submit" 
                        className="btn btn-primary" 
                        disabled={!messageText.trim()}
                    >
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                            <line x1="22" y1="2" x2="11" y2="13"></line>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                        </svg>
                    </button>
                </form>
            </div>
        </>
    );
};

export default Conversation;