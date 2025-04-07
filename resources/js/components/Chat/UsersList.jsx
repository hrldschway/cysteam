import React, { useState, useEffect } from 'react';
import { useChat } from '../../context/ChatContext';

const UsersList = () => {
    const { users, conversations, startConversation, loading, currentUser } = useChat();
    const [showContent, setShowContent] = useState(false);
    const [activeTab, setActiveTab] = useState('conversations');

    // Add smooth transition when content loads
    useEffect(() => {
        if (!loading) {
            // Small delay before showing content for smooth transition
            const timer = setTimeout(() => setShowContent(true), 300);
            return () => clearTimeout(timer);
        } else {
            setShowContent(false);
        }
    }, [loading]);

    // Set default tab based on conversations existence
    useEffect(() => {
        if (showContent && conversations) {
            if (conversations.length === 0) {
                setActiveTab('new');
            } else {
                setActiveTab('conversations');
            }
        }
    }, [showContent, conversations]);

    // Skeleton loader for conversations
    const ConversationSkeleton = () => (
        <div className="list-group-item border-bottom">
            <div className="d-flex align-items-center">
                <div className="skeleton-circle me-2"></div>
                <div className="flex-grow-1">
                    <div className="skeleton-text w-75 mb-1"></div>
                    <div className="skeleton-text w-50"></div>
                </div>
            </div>
        </div>
    );

    // Tab Navigation Component
    const TabNavigation = () => (
        <div className="nav nav-tabs">
            <button 
                className={`nav-link ${activeTab === 'conversations' ? 'active' : ''}`}
                onClick={() => setActiveTab('conversations')}
            >
                Conversations
                {conversations?.length > 0 && (
                    <span className="ms-2 badge bg-light text-dark">{conversations.length}</span>
                )}
            </button>
            <button 
                className={`nav-link ${activeTab === 'new' ? 'active' : ''}`}
                onClick={() => setActiveTab('new')}
            >
                Colleagues
                {users?.length > 0 && (
                    <span className="ms-2 badge bg-light text-dark">{users.length}</span>
                )}
            </button>
        </div>
    );

    if (loading || !showContent) {
        return (
            <div className="h-100 d-flex flex-column">
                <style jsx>{`
                    .skeleton-circle {
                        width: 40px;
                        height: 40px;
                        border-radius: 50%;
                        background: linear-gradient(110deg, #ececec 8%, #f5f5f5 18%, #ececec 33%);
                        background-size: 200% 100%;
                        animation: 1.5s shine linear infinite;
                    }
                    .skeleton-text {
                        height: 16px;
                        border-radius: 4px;
                        background: linear-gradient(110deg, #ececec 8%, #f5f5f5 18%, #ececec 33%);
                        background-size: 200% 100%;
                        animation: 1.5s shine linear infinite;
                    }
                    .w-75 { width: 75%; }
                    .w-50 { width: 50%; }
                    @keyframes shine {
                        to {
                            background-position-x: -200%;
                        }
                    }
                    .fade-in {
                        animation: fadeIn 0.5s ease-in-out;
                    }
                    @keyframes fadeIn {
                        from { opacity: 0; }
                        to { opacity: 1; }
                    }
                `}</style>
                
                {/* Skeleton for tabs */}
                <div className="nav nav-tabs mb-0">
                    <div className="nav-link skeleton-text" style={{ width: '120px', height: '40px' }}></div>
                    <div className="nav-link skeleton-text" style={{ width: '120px', height: '40px', marginLeft: '5px' }}></div>
                </div>
                
                <div className="tab-content flex-grow-1">
                    <div className="list-group list-group-flush overflow-auto h-100">
                        <ConversationSkeleton />
                        <ConversationSkeleton />
                        <ConversationSkeleton />
                        <ConversationSkeleton />
                    </div>
                </div>
            </div>
        );
    }

    return (
        <div className="h-100 d-flex flex-column fade-in">
            <style jsx>{`
                .fade-in {
                    animation: fadeIn 0.5s ease-in-out;
                }
                @keyframes fadeIn {
                    from { opacity: 0; }
                    to { opacity: 1; }
                }
                .nav-tabs .nav-link {
                    color: #6c757d;
                    border: none;
                    padding: 0.75rem 1rem;
                    transition: all 0.2s;
                    border-bottom: 2px solid transparent;
                }
                .nav-tabs .nav-link.active {
                    color: #4e73df;
                    border-bottom: 2px solid #4e73df;
                    background: transparent;
                }
                .nav-tabs {
                    border-bottom: 1px solid #dee2e6;
                }
                .tab-content {
                    overflow: auto;
                }
                .badge {
                    font-size: 0.75rem;
                }
            `}</style>
            
            <TabNavigation />
            
            <div className="tab-content flex-grow-1">
                {activeTab === 'conversations' && (
                    <div className="list-group list-group-flush overflow-auto h-100">
                        {conversations.length > 0 ? (
                            conversations.map(conv => {
                                // Better participant lookup
                                const otherParticipant = !conv.is_group && conv.participants
                                    ? conv.participants.find(p => {
                                        // Check all possible ID combinations
                                        const isSameUser = 
                                            String(p.id) === String(currentUser?.id) || 
                                            (p.globalId && currentUser?.globalId && 
                                            String(p.globalId) === String(currentUser?.globalId));
                                        
                                        return !isSameUser; // Return the participant that's NOT the current user
                                    })
                                    : null;
                                    
                                // Format display name with business code if needed
                                const displayName = conv.is_group 
                                    ? conv.name 
                                    : otherParticipant?.name || 
                                      (otherParticipant?.globalId 
                                        ? `User from ${otherParticipant.globalId.split('-')[0]}` 
                                        : 'Unknown User');
                                    
                                // Make sure we're using IDs that work
                                const userId = otherParticipant?.globalId || otherParticipant?.id;
                                
                                return (
                                    <button
                                        key={conv.id}
                                        className="list-group-item list-group-item-action border-bottom d-flex align-items-center"
                                        onClick={() => {
                                            if (userId) {
                                                startConversation(userId);
                                            } else {
                                                console.error("Cannot start conversation with undefined user:", otherParticipant);
                                                // Fallback - use conversation ID directly
                                                setActiveConversation(conv.id);
                                                fetchMessages(conv.id);
                                            }
                                        }}
                                    >
                                        <div className="position-relative me-2">
                                            {conv.is_group ? (
                                                <div className="rounded-circle bg-light d-flex justify-content-center align-items-center"
                                                    style={{ width: '40px', height: '40px' }}
                                                >
                                                    <i className="bi bi-people-fill"></i>
                                                </div>
                                            ) : (
                                                <div className="rounded-circle bg-primary text-white d-flex justify-content-center align-items-center mr-2"
                                                    style={{ width: '40px', height: '40px' }}
                                                >
                                                    {displayName.charAt(0).toUpperCase()}
                                                </div>
                                            )}
                                        </div>
                                        <div className="flex-grow-1">
                                            <div className="d-flex justify-content-between align-items-center w-100">
                                                <h6 className="mb-0">{displayName}</h6>
                                                {conv.unread_count > 0 && (
                                                    <span className="badge bg-primary rounded-pill">
                                                        {conv.unread_count}
                                                    </span>
                                                )}
                                            </div>
                                            <small className="text-muted">
                                                {conv.last_message ? conv.last_message.content.substring(0, 30) + (conv.last_message.content.length > 30 ? '...' : '') : 'No messages yet'}
                                            </small>
                                        </div>
                                    </button>
                                );
                            })
                        ) : (
                            <div className="p-4 text-center text-muted d-flex flex-column align-items-center">
                                <div className="mb-3">
                                    <i className="bi bi-chat-dots text-secondary" style={{ fontSize: '2rem' }}></i>
                                </div>
                                <p>No conversations yet</p>
                                <button 
                                    className="btn btn-sm btn-outline-primary" 
                                    onClick={() => setActiveTab('new')}
                                >
                                    Start a conversation
                                </button>
                            </div>
                        )}
                    </div>
                )}
                
                {activeTab === 'new' && (
                    <div className="list-group list-group-flush overflow-auto h-100">
                        {users.length > 0 ? (
                            users.map(user => (
                                <button 
                                    key={user.id}
                                    className="list-group-item list-group-item-action d-flex align-items-center border-bottom"
                                    onClick={() => startConversation(user.id)}
                                >
                                    <div className="rounded-circle bg-primary text-white d-flex justify-content-center align-items-center me-2"
                                        style={{ width: '40px', height: '40px' }}
                                    >
                                        {user.name.charAt(0).toUpperCase()}
                                    </div>
                                    <div>
                                        <h6 className="mb-0">{user.name}</h6>
                                    </div>
                                </button>
                            ))
                        ) : (
                            <div className="p-4 text-center text-muted d-flex flex-column align-items-center">
                                <div className="mb-3">
                                    <i className="bi bi-people text-secondary" style={{ fontSize: '2rem' }}></i>
                                </div>
                                <p>No users available</p>
                            </div>
                        )}
                    </div>
                )}
            </div>
        </div>
    );
};

export default UsersList;