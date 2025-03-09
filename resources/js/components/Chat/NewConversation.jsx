import React, { useState, useEffect } from 'react';

const NewConversation = ({ supabase, user, onClose, onConversationCreated }) => {
    const [users, setUsers] = useState([]);
    const [loading, setLoading] = useState(true);
    const [selectedUsers, setSelectedUsers] = useState([]);
    const [isGroup, setIsGroup] = useState(false);
    const [groupName, setGroupName] = useState('');
    const [creating, setCreating] = useState(false);

    useEffect(() => {
        fetchUsers();
    }, []);

    const fetchUsers = async () => {
        try {
            const { data, error } = await supabase
                .from('chat_users')
                .select('id, name, email, avatar_url')
                .neq('id', user.id);
                
            if (error) throw error;
            
            setUsers(data || []);
            setLoading(false);
        } catch (error) {
            console.error('Error fetching users:', error);
            setLoading(false);
        }
    };

    const toggleUserSelection = (userId) => {
        setSelectedUsers(currentSelected => 
            currentSelected.includes(userId)
                ? currentSelected.filter(id => id !== userId)
                : [...currentSelected, userId]
        );
    };

    const handleCreateConversation = async () => {
        if (selectedUsers.length === 0) return;
        if (isGroup && !groupName.trim()) return;
        
        setCreating(true);
        
        try {
            // Create conversation
            const { data: conversation, error } = await supabase.from('conversations').insert({
                name: isGroup ? groupName : null,
                is_group: isGroup,
                created_by: user.id
            }).select().single();
            
            if (error) throw error;
            
            // Add participants
            const participants = [
                { conversation_id: conversation.id, user_id: user.id },
                ...selectedUsers.map(userId => ({ 
                    conversation_id: conversation.id,
                    user_id: userId
                }))
            ];
            
            const { error: participantsError } = await supabase
                .from('conversation_participants')
                .insert(participants);
                
            if (participantsError) throw participantsError;
            
            onConversationCreated();
        } catch (error) {
            console.error('Error creating conversation:', error);
            alert('Failed to create conversation. Please try again.');
        } finally {
            setCreating(false);
        }
    };

    if (loading) {
        return (
            <div className="new-conversation-loading">
                <div className="loading-spinner"></div>
                <p>Loading users...</p>
            </div>
        );
    }

    return (
        <div className="new-conversation">
            <div className="new-conversation-header">
                <h3>New Conversation</h3>
                <button onClick={onClose} className="close-button">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" className="w-5 h-5">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            
            <div className="conversation-type">
                <label className="group-checkbox">
                    <input 
                        type="checkbox" 
                        checked={isGroup} 
                        onChange={() => setIsGroup(!isGroup)} 
                    />
                    <span>Create group chat</span>
                </label>
                
                {isGroup && (
                    <div className="group-name-input">
                        <input 
                            type="text"
                            value={groupName}
                            onChange={(e) => setGroupName(e.target.value)}
                            placeholder="Group name"
                            className="input"
                        />
                    </div>
                )}
            </div>
            
            <div className="users-list">
                <h4>Select users:</h4>
                {users.map((chatUser) => (
                    <div 
                        key={chatUser.id} 
                        className={`user-item ${selectedUsers.includes(chatUser.id) ? 'selected' : ''}`}
                        onClick={() => toggleUserSelection(chatUser.id)}
                    >
                        <div className="user-avatar">
                            {chatUser.name?.charAt(0) || 'U'}
                        </div>
                        <div className="user-info">
                            <div className="user-name">{chatUser.name}</div>
                            <div className="user-email">{chatUser.email}</div>
                        </div>
                        <div className="user-select">
                            <input 
                                type="checkbox"
                                checked={selectedUsers.includes(chatUser.id)}
                                onChange={() => {}} // Handled by parent div click
                                onClick={(e) => e.stopPropagation()}
                            />
                        </div>
                    </div>
                ))}
            </div>
            
            <div className="action-buttons">
                <button 
                    onClick={onClose}
                    className="cancel-button"
                    disabled={creating}
                >
                    Cancel
                </button>
                <button 
                    onClick={handleCreateConversation}
                    className="create-button"
                    disabled={selectedUsers.length === 0 || (isGroup && !groupName.trim()) || creating}
                >
                    {creating ? 'Creating...' : 'Create'}
                </button>
            </div>
        </div>
    );
};

export default NewConversation;